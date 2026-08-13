<?php
include('staffsession_check.php');
include('db_conn.php');

error_reporting(E_ALL);          // ← turn ON during debugging; set back to 0 in production
ini_set('display_errors', 1);
header('Content-Type: application/json');

// ── Collect core fields ───────────────────────────────────────────────────
$uin            = trim($_POST['uin'] ?? '');
$fullname       = trim($_POST['fullname'] ?? '');
$visit_date     = trim($_POST['visit_date'] ?? '');
$discount       = floatval($_POST['discount'] ?? 0);
$payment_method = trim($_POST['payment_method'] ?? '');
$amount_paid    = floatval($_POST['amount_paid'] ?? 0);
$billed_by      = $_SESSION['staff_name'] ?? 'Cashier';

// ── Validate required fields ──────────────────────────────────────────────
if (!$uin || !$visit_date || !$payment_method) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
    exit;
}

// ── Prevent duplicate bills for the same visit ────────────────────────────
$stmt = mysqli_prepare($conn, "SELECT id FROM bills WHERE uin = ? AND visit_date = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'ss', $uin, $visit_date);
mysqli_stmt_execute($stmt);
$exists = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if ($exists) {
    echo json_encode(['success' => false, 'message' => 'Bill already exists for this visit.']);
    exit;
}

// ── Build line items ──────────────────────────────────────────────────────
// Each entry: ['category', 'description', 'qty', 'unit_price', 'total_price', 'source_table', 'source_id']
$items    = [];
$subtotal = 0;

// ── 1. Lab items ────────────────────────────────────────────────────────
$lab_descs      = $_POST['lab_desc']      ?? [];
$lab_prices     = $_POST['lab_price']     ?? [];
$lab_includes   = $_POST['lab_include']   ?? [];
$lab_source_ids = $_POST['lab_source_id'] ?? [];

foreach ($lab_includes as $i) {
    $price = floatval($lab_prices[$i] ?? 0);
    if ($price <= 0) continue;

    $desc = trim($lab_descs[$i] ?? '');
    $sid  = intval($lab_source_ids[$i] ?? 0);

    $subtotal += $price;
    $items[] = [
        'category'     => 'Lab',
        'description'  => $desc,
        'qty'          => 1,
        'unit_price'   => $price,
        'total_price'  => $price,
        'source_table' => 'labemr',
        'source_id'    => $sid,
    ];
}

// ── 2. Pharmacy items ───────────────────────────────────────────────────
$ph_descs      = $_POST['pharm_desc']      ?? [];
$ph_prices     = $_POST['pharm_price']     ?? [];
$ph_qtys       = $_POST['pharm_qty']       ?? [];
$ph_includes   = $_POST['pharm_include']   ?? [];
$ph_source_ids = $_POST['pharm_source_id'] ?? [];

foreach ($ph_includes as $i) {
    $price = floatval($ph_prices[$i] ?? 0);
    $qty   = max(1, intval($ph_qtys[$i] ?? 1));
    if ($price <= 0) continue;

    $total_price = $price * $qty;
    $desc        = trim($ph_descs[$i] ?? '');
    $sid         = intval($ph_source_ids[$i] ?? 0);

    $subtotal += $total_price;
    $items[] = [
        'category'     => 'Pharmacy',
        'description'  => $desc,
        'qty'          => $qty,
        'unit_price'   => $price,
        'total_price'  => $total_price,
        'source_table' => 'pharmemr',
        'source_id'    => $sid,
    ];
}

// ── 3. Manual items ──────────────────────────────────────────────────────
$manual_cats   = $_POST['manual_cat']   ?? [];
$manual_descs  = $_POST['manual_desc']  ?? [];
$manual_qtys   = $_POST['manual_qty']   ?? [];
$manual_prices = $_POST['manual_price'] ?? [];

foreach ($manual_cats as $i => $cat) {
    $price = floatval($manual_prices[$i] ?? 0);
    $qty   = max(1, intval($manual_qtys[$i] ?? 1));
    if ($price <= 0) continue;

    $total_price = $price * $qty;
    $desc        = trim($manual_descs[$i] ?? '');

    $subtotal += $total_price;
    $items[] = [
        'category'     => $cat,
        'description'  => $desc,
        'qty'          => $qty,
        'unit_price'   => $price,
        'total_price'  => $total_price,
        'source_table' => null,
        'source_id'    => null,
    ];
}

if (empty($items)) {
    echo json_encode(['success' => false, 'message' => 'No items added to bill.']);
    exit;
}

// ── Totals ────────────────────────────────────────────────────────────────
$total      = max(0, $subtotal - $discount);
$balance    = max(0, $total - $amount_paid);
$status     = $balance <= 0 ? 'paid' : ($amount_paid > 0 ? 'part-paid' : 'unpaid');
$receipt    = 'RCP-' . date('Ymd') . '-' . strtoupper(substr($uin, -4)) . rand(10, 99);
$paid_date  = $status === 'paid' ? date('Y-m-d H:i:s') : null;

// ── Begin transaction ─────────────────────────────────────────────────────
mysqli_autocommit($conn, false);
mysqli_query($conn, "START TRANSACTION");

try {

    // 1. Insert master bill
    $stmt = mysqli_prepare($conn,
        "INSERT INTO bills
            (receipt_number, uin, fullname, visit_date, subtotal, discount, total,
             payment_status, payment_method, amount_paid, balance, billed_by, paid_date)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // Column order:        receipt  uin  fullname  visit_date  subtotal  discount  total  payment_status  payment_method  amount_paid  balance  billed_by  paid_date
    // Correct type string:   s       s      s           s          d         d        d          s               s              d           d         s          s
    mysqli_stmt_bind_param(
        $stmt,
        'ssssdddssddss',
        $receipt, $uin, $fullname, $visit_date, $subtotal, $discount, $total,
        $status, $payment_method, $amount_paid, $balance, $billed_by, $paid_date
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Failed to create bill: ' . mysqli_error($conn));
    }

    $bill_id = mysqli_insert_id($conn);
    if (!$bill_id) {
        throw new Exception('Failed to create bill: ' . mysqli_error($conn));
    }

    // 2. Insert line items
    $stmt_item = mysqli_prepare($conn,
        "INSERT INTO bill_items
            (bill_id, category, description, quantity, unit_price, total_price, source_table, source_id)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($items as $item) {
        mysqli_stmt_bind_param(
            $stmt_item,
            'issiddsi',
            $bill_id, $item['category'], $item['description'], $item['qty'],
            $item['unit_price'], $item['total_price'], $item['source_table'], $item['source_id']
        );
        if (!mysqli_stmt_execute($stmt_item)) {
            throw new Exception('Failed to save bill item: ' . mysqli_error($conn));
        }
    }

    // 3. Commit
    mysqli_commit($conn);

    echo json_encode(['success' => true, 'bill_id' => $bill_id, 'receipt' => $receipt]);

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

mysqli_close($conn);
exit;