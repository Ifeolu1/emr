<?php
include('staffsession_check.php');
include('db_conn.php');

$id   = intval($_GET['id'] ?? 0);
$bill = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bills WHERE id=$id"));
if (!$bill) { echo "Bill not found."; exit; }

$items_res = mysqli_query($conn, "SELECT * FROM bill_items WHERE bill_id=$id ORDER BY category, id");
$items_by_cat = [];
while ($r = mysqli_fetch_assoc($items_res)) {
    $items_by_cat[$r['category']][] = $r;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bill Receipt — <?php echo htmlspecialchars($bill['receipt_number']); ?></title>
    <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">

    <!-- html2pdf for client-side PDF download -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .card { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-light">
<div class="container py-4" style="max-width:750px">

    <div class="no-print mb-3 d-flex gap-2">
        <button onclick="downloadPDF()" class="btn btn-primary" id="downloadBtn">
            <i class="ti ti-download me-1"></i> Download Receipt
        </button>
        <button onclick="window.print()" class="btn btn-outline-primary">
            <i class="ti ti-printer me-1"></i> Print
        </button>
        <a href="create_bill.php" class="btn btn-outline-secondary">
            <i class="ti ti-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm" id="receipt">
        <div class="card-body p-4">

            <!-- Header -->
            <div class="text-center mb-4">
                <h4 class="fw-bold mb-0">IFE EMR — Hospital Bill</h4>
                <small class="text-muted">Receipt No: <strong><?php echo htmlspecialchars($bill['receipt_number']); ?></strong></small>
            </div>

            <hr>

            <!-- Patient Info -->
            <div class="row mb-3">
                <div class="col-6">
                    <small class="text-muted d-block">Patient</small>
                    <strong><?php echo htmlspecialchars($bill['fullname']); ?></strong><br>
                    <small class="text-muted"><?php echo htmlspecialchars($bill['uin']); ?></small>
                </div>
                <div class="col-6 text-end">
                    <small class="text-muted d-block">Visit Date</small>
                    <strong><?php echo date('jS M Y', strtotime($bill['visit_date'])); ?></strong><br>
                    <small class="text-muted">Billed by: <?php echo htmlspecialchars($bill['billed_by']); ?></small>
                </div>
            </div>

            <hr>

            <!-- Line Items by Category -->
            <?php if (!empty($items_by_cat)): foreach($items_by_cat as $cat => $cat_items): ?>
            <h6 class="fw-bold text-uppercase text-muted mb-2 mt-3"><?php echo htmlspecialchars($cat); ?></h6>
            <table class="table table-sm table-bordered mb-3">
                <thead class="table-light">
                    <tr>
                        <th>Description</th>
                        <th class="text-center" width="70">Qty</th>
                        <th class="text-end" width="130">Unit Price</th>
                        <th class="text-end" width="130">Total</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($cat_items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['description']); ?></td>
                    <td class="text-center"><?php echo $item['quantity']; ?></td>
                    <td class="text-end">₦<?php echo number_format($item['unit_price'], 2); ?></td>
                    <td class="text-end fw-semibold">₦<?php echo number_format($item['total_price'],2); ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endforeach; else: ?>
            <p class="text-muted text-center">No items recorded for this bill.</p>
            <?php endif; ?>

            <!-- Totals -->
            <table class="table table-sm ms-auto" style="max-width:280px">
                <tr>
                    <td class="text-muted">Subtotal</td>
                    <td class="text-end fw-semibold" id="t_subtotal">₦<?php echo number_format($bill['subtotal'],2); ?></td>
                </tr>
                <?php if($bill['discount'] > 0): ?>
                <tr>
                    <td class="text-muted">Discount</td>
                    <td class="text-end text-danger" id="t_discount">— ₦<?php echo number_format($bill['discount'],2); ?></td>
                </tr>
                <?php endif; ?>
                <tr class="table-light">
                    <td class="fw-bold">Total</td>
                    <td class="text-end fw-bold text-primary" id="t_total">₦<?php echo number_format($bill['total'],2); ?></td>
                </tr>
                <tr>
                    <td class="text-muted">Amount Paid</td>
                    <td class="text-end text-success fw-semibold">₦<?php echo number_format($bill['amount_paid'],2); ?></td>
                </tr>
                <tr>
                    <td class="text-muted">Balance</td>
                    <td class="text-end <?php echo $bill['balance']>0?'text-danger':'text-success'; ?> fw-semibold" id="t_balance">
                        ₦<?php echo number_format($bill['balance'],2); ?>
                    </td>
                </tr>
            </table>

            <hr>

            <!-- Payment Info -->
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted">Payment Method:</span>
                    <strong class="ms-1"><?php echo htmlspecialchars($bill['payment_method']); ?></strong>
                </div>
                <div>
                    <?php
                    $badge = match($bill['payment_status']) {
                        'paid'      => 'bg-success',
                        'part-paid' => 'bg-warning text-dark',
                        default     => 'bg-danger'
                    };
                    ?>
                    <span class="badge <?php echo $badge; ?> fs-14 px-3 py-2">
                        <?php echo strtoupper($bill['payment_status']); ?>
                    </span>
                </div>
            </div>

            <div class="text-center mt-4 text-muted">
                <small>Thank you for choosing IFE EMR. Get well soon! 🙏</small>
            </div>

        </div>
    </div>
</div>

<script>
function downloadPDF(){
    const el = document.getElementById('receipt');
    const opt = {
        margin: 0.3,
        filename: 'Receipt-<?php echo htmlspecialchars($bill['receipt_number']); ?>.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(el).save();
}
</script>
</body>
</html>