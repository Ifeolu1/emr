<?php
include('staffsession_check.php');
include('db_conn.php');

error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

$uin            = mysqli_real_escape_string($conn, $_POST['uin'] ?? '');
$fullname       = mysqli_real_escape_string($conn, $_POST['fullname'] ?? '');
$visit_date     = mysqli_real_escape_string($conn, $_POST['visit_date'] ?? '');
$discount       = floatval($_POST['discount'] ?? 0);
$payment_method = mysqli_real_escape_string($conn, $_POST['payment_method'] ?? '');
$amount_paid    = floatval($_POST['amount_paid'] ?? 0);

if (!$uin || !$visit_date || !$payment_method) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
    exit;
}

// Prevent duplicate bill
$exists = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT id FROM bills WHERE uin='$uin' AND visit_date='$visit_date' LIMIT 1"
));
if ($exists) {
    echo json_encode(['success' => false, 'message' => 'Bill already exists for this visit.']);
    exit;
}

$items    = []; // all line items
$subtotal = 0;

// ── Lab items ─────────────────────────────────────────
$lab_descs      = $_POST['lab_desc']      ?? [];
$lab_prices     = $_POST['lab_price']     ?? [];
$lab_includes   = $_POST['lab_include']   ?? [];
$lab_source_ids = $_POST['lab_source_id'] ?? [];

foreach ($lab_includes as $i) {
    $price = floatval($lab_prices[$i] ?? 0);
    if ($price <= 0) continue;
    $desc = mysqli_real_escape_string($conn, $lab_descs[$i]);
    $sid  = intval($lab_source_ids[$i]);
    $subtotal += $price;
    $items[] = "('LAB_PLACEHOLDER','Lab','$desc',1,$price,$price,'labemr',$sid)";
}

// ── Pharmacy items ────────────────────────────────────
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
    $desc = mysqli_real_escape_string($conn, $ph_descs[$i]);
    $sid  = intval($ph_source_ids[$i]);
    $subtotal += $total_price;
    $items[] = "('LAB_PLACEHOLDER','Pharmacy','$desc',$qty,$price,$total_price,'pharmemr',$sid)";
}

// ── Manual items ──────────────────────────────────────
$manual_cats   = $_POST['manual_cat']   ?? [];
$manual_descs  = $_POST['manual_desc']  ?? [];
$manual_qtys   = $_POST['manual_qty']   ?? [];
$manual_prices = $_POST['manual_price'] ?? [];

foreach ($manual_cats as $i => $cat) {
    $price = floatval($manual_prices[$i] ?? 0);
    $qty   = max(1, intval($manual_qtys[$i] ?? 1));
    if ($price <= 0) continue;
    $total_price = $price * $qty;
    $cat  = mysqli_real_escape_string($conn, $cat);
    $desc = mysqli_real_escape_string($conn, $manual_descs[$i] ?? '');
    $subtotal += $total_price;
    $items[] = "('LAB_PLACEHOLDER','$cat','$desc',$qty,$price,$total_price,NULL,NULL)";
}

if (empty($items)) {
    echo json_encode(['success' => false, 'message' => 'No items added to bill.']);
    exit;
}

$total   = max(0, $subtotal - $discount);
$balance = max(0, $total - $amount_paid);
$status  = $balance <= 0 ? 'paid' : ($amount_paid > 0 ? 'part-paid' : 'unpaid');
$receipt = 'RCP-' . date('Ymd') . '-' . strtoupper(substr($uin, -4)) . rand(10,99);
$billed_by = mysqli_real_escape_string($conn, $_SESSION['staff_name'] ?? 'Cashier');
$paid_date = $status === 'paid' ? "NOW()" : "NULL";

// Insert master bill
mysqli_query($conn, "
    INSERT INTO bills
        (receipt_number, uin, fullname, visit_date, subtotal, discount, total,
         payment_status, payment_method, amount_paid, balance, billed_by, paid_date)
    VALUES
        ('$receipt','$uin','$fullname','$visit_date',$subtotal,$discount,$total,
         '$status','$payment_method',$amount_paid,$balance,'$billed_by',$paid_date)
");

$bill_id = mysqli_insert_id($conn);

if (!$bill_id) {
    echo json_encode(['success' => false, 'message' => 'Failed to create bill: ' . mysqli_error($conn)]);
    exit;
}

// Insert line items
$items_sql = str_replace('LAB_PLACEHOLDER', $bill_id,
    "INSERT INTO bill_items (bill_id,category,description,quantity,unit_price,total_price,source_table,source_id) VALUES " .
    implode(',', $items)
);
mysqli_query($conn, $items_sql);

echo json_encode(['success' => true, 'bill_id' => $bill_id, 'receipt' => $receipt]);
mysqli_close($conn);
exit;