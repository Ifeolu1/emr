<?php
include('staffsession_check.php');
include('db_conn.php');

error_reporting(0);
ini_set('display_errors', 0);

// Search patient
$search  = isset($_GET['q']) ? mysqli_real_escape_string($conn, trim($_GET['q'])) : '';
$patient = null;
$visit   = null;
$lab_items  = [];
$pharm_items = [];
$existing_bill = null;

if ($search) {
    $patient = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM patientemr WHERE uin = '$search' OR fullname LIKE '%$search%' LIMIT 1"
    ));

    if ($patient) {
        $uin = $patient['uin'];

        // Latest visit
        $visit = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT * FROM visitemr WHERE uin='$uin' ORDER BY id DESC LIMIT 1"
        ));

        if ($visit) {
            $vdate = $visit['date']; // adjust column name if different

            // Check if bill already exists for this visit
            $existing_bill = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT * FROM bills WHERE uin='$uin' AND visit_date='$vdate' LIMIT 1"
            ));

            // Auto-pull lab items + suggested price from catalogue
$lab_res = mysqli_query($conn,
    "SELECT l.*, sc.default_price AS catalogue_price
     FROM labemr l
     LEFT JOIN service_catalogue sc 
        ON sc.category = 'Lab' AND sc.service_name = l.lab_name
     WHERE l.uin='$uin' AND DATE(l.date)='$vdate' AND l.status='completed'"
);
while ($r = mysqli_fetch_assoc($lab_res)) $lab_items[] = $r;

            // Auto-pull pharmacy items
            $pharm_res = mysqli_query($conn,
                "SELECT * FROM pharmemr WHERE uin='$uin' AND DATE(date)='$vdate'"
            );
            while ($r = mysqli_fetch_assoc($pharm_res)) $pharm_items[] = $r;
        }
    }
}

// Catalogue for manual items
$catalogue = [];
$cat_res = mysqli_query($conn, "SELECT * FROM service_catalogue ORDER BY category, service_name");
while ($r = mysqli_fetch_assoc($cat_res)) $catalogue[] = $r;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Bill</title>
    <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">
</head>
<body class="app sidebar-mini ltr light-mode">
<?php include("recepmenu.php"); ?>

<div class="main-content app-content mt-0">
<div class="side-app">
<div class="main-container container-fluid">

    <div class="page-header">
        <h1 class="page-title">Create Bill</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="labdash.php" style="color:#077CC0">Home</a></li>
            <li class="breadcrumb-item active">Billing</li>
        </ol>
    </div>

    <!-- Search -->                         
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="q" class="form-control"
                    placeholder="Search by UIN or patient name..."
                    value="<?php echo htmlspecialchars($search); ?>">
                <button class="btn btn-primary px-4">
                    <i class="ti ti-search me-1"></i> Search
                </button>
            </form>
        </div>
    </div>

    <?php if ($search && !$patient): ?>
    <div class="alert alert-warning">No patient found for "<?php echo htmlspecialchars($search); ?>"</div>
    <?php endif; ?>

    <?php if ($patient && $visit): ?>

    <?php if ($existing_bill): ?>
    <div class="alert alert-info d-flex align-items-center gap-2">
        <i class="ti ti-info-circle fs-20"></i>
        A bill already exists for this visit —
        <a href="view_bill.php?id=<?php echo $existing_bill['id']; ?>" class="fw-bold ms-1">View Bill #<?php echo $existing_bill['receipt_number']; ?></a>
    </div>
    <?php else: ?>

    <form id="bill_form">
        <input type="hidden" name="uin" value="<?php echo $patient['uin']; ?>">
        <input type="hidden" name="fullname" value="<?php echo htmlspecialchars($patient['fullname']); ?>">
        <input type="hidden" name="visit_date" value="<?php echo $visit['date']; ?>">

        <div class="row">
            <!-- LEFT: Bill Items -->
            <div class="col-lg-8">

                <!-- Patient Info -->
                <div class="card mb-3">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="avatar avatar-lg bg-primary rounded-circle text-white fw-bold fs-20">
                                <?php echo strtoupper(substr($patient['fullname'],0,1)); ?>
                            </span>
                            <div>
                                <h5 class="mb-0 fw-bold"><?php echo htmlspecialchars($patient['fullname']); ?></h5>
                                <small class="text-muted"><?php echo $patient['uin']; ?> &bull; Visit: <?php echo date('jS M Y', strtotime($visit['date'])); ?></small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Auto-pulled Lab Items -->
                <?php if (!empty($lab_items)): ?>
<div class="card mb-3">
    <div class="card-header bg-info text-white py-2">
        <h6 class="mb-0"><i class="ti ti-flask me-2"></i>Lab Tests (auto-detected)</h6>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th>Test Name</th>
                    <th width="140">Price (₦)</th>
                    <th width="50">Include</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($lab_items as $i => $lab): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($lab['lab_name']); ?></strong>
                        <input type="hidden" name="lab_source_id[]" value="<?php echo $lab['id']; ?>">
                        <input type="hidden" name="lab_desc[]" value="<?php echo htmlspecialchars($lab['lab_name']); ?>">
                    </td>
                    <td>
                        <input type="number" name="lab_price[]" class="form-control form-control-sm lab-price"
                            step="0.01" min="0" placeholder="0.00"
                            value="<?php echo !empty($lab['catalogue_price']) ? number_format($lab['catalogue_price'], 2, '.', '') : ''; ?>"
                            required>
                    </td>
                    <td class="text-center">
                        <input type="checkbox" name="lab_include[]" value="<?php echo $i; ?>" checked
                            class="form-check-input item-check">
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

                <!-- Auto-pulled Pharmacy Items -->
                <?php if (!empty($pharm_items)): ?>
                <div class="card mb-3">
                    <div class="card-header bg-success text-white py-2">
                        <h6 class="mb-0"><i class="ti ti-pill me-2"></i>Pharmacy / Drugs (auto-detected)</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr><th>Drug/Item</th><th width="80">Qty</th><th width="140">Unit Price (₦)</th><th width="50">✓</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach($pharm_items as $i => $ph): ?>
                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($ph['drug_name'] ?? $ph['item_name'] ?? 'Drug'); ?>
                                        <input type="hidden" name="pharm_source_id[]" value="<?php echo $ph['id']; ?>">
                                        <input type="hidden" name="pharm_desc[]" value="<?php echo htmlspecialchars($ph['drug_name'] ?? $ph['item_name'] ?? 'Drug'); ?>">
                                    </td>
                                    <td>
                                        <input type="number" name="pharm_qty[]" class="form-control form-control-sm pharm-qty"
                                            min="1" value="<?php echo $ph['quantity'] ?? 1; ?>">
                                    </td>
                                    <td>
                                        <input type="number" name="pharm_price[]" class="form-control form-control-sm pharm-price"
                                            step="0.01" min="0" placeholder="0.00" required>
                                    </td>
                                    <td>
                                        <input type="checkbox" name="pharm_include[]" value="<?php echo $i; ?>" checked
                                            class="form-check-input item-check">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Manual Items (Consultation, Procedure, Ward etc) -->
                <div class="card mb-3">
                    <div class="card-header py-2">
                        <h6 class="mb-0"><i class="ti ti-plus me-2"></i>Add Consultation / Procedure / Ward</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm" id="manual_items_table">
                            <thead class="table-light">
                                <tr>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th width="70">Qty</th>
                                    <th width="140">Unit Price (₦)</th>
                                    <th width="40"></th>
                                </tr>
                            </thead>
                            <tbody id="manual_items_body">
                                <!-- rows added by JS -->
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="add_manual_row">
                            <i class="ti ti-plus me-1"></i> Add Item
                        </button>
                    </div>
                </div>

            </div>

            <!-- RIGHT: Summary -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top:80px">
                    <div class="card-header">
                        <h6 class="mb-0 fw-bold"><i class="ti ti-receipt me-2"></i>Bill Summary</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <strong id="summary_subtotal">₦0.00</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Discount (₦)</span>
                            <input type="number" name="discount" id="discount_input"
                                class="form-control form-control-sm text-end"
                                style="width:120px" min="0" value="0" step="0.01">
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold fs-16">Total</span>
                            <strong class="fs-16 text-primary" id="summary_total">₦0.00</strong>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Payment Method <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-control" required>
                                <option value="">-- Select --</option>
                                <option value="Cash">Cash</option>
                                <option value="Card">Card</option>
                                <option value="Transfer">Bank Transfer</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Amount Paid (₦) <span class="text-danger">*</span></label>
                            <input type="number" name="amount_paid" id="amount_paid_input"
                                class="form-control" step="0.01" min="0" required placeholder="0.00">
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Balance</span>
                            <strong id="summary_balance" class="text-danger">₦0.00</strong>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="ti ti-check me-1"></i> Generate & Save Bill
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <?php endif; // existing bill check ?>
    <?php endif; // patient found ?>

</div></div></div>

<footer class="footer">
    <div class="container">
        <div class="col-md-12 text-center">
            Copyright © <span id="year"></span> <a href="#">IFE EMR</a>. Designed with
            <span class="fa fa-heart text-danger"></span> by <a href="#">Ifeoluwa</a>
        </div>
    </div>
</footer>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/popper.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/plugins/sidemenu/sidemenu.js"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/switcher/js/switcher.js"></script>

<script>
// Catalogue for manual rows
const catalogue = <?php echo json_encode($catalogue); ?>;

// Build category options
function categoryOptions(selected=''){
    const cats = ['Consultation','Procedure','Ward','Lab','Pharmacy'];
    return cats.map(c =>
        `<option value="${c}" ${c===selected?'selected':''}>${c}</option>`
    ).join('');
}

// Build catalogue datalist per category
function catalogueOptions(category){
    return catalogue
        .filter(c => c.category === category)
        .map(c => `<option data-price="${c.default_price}" value="${c.service_name}">`)
        .join('');
}

let rowIndex = 0;
function addManualRow(cat='Consultation', desc='', qty=1, price=''){
    const idx = rowIndex++;
    const listId = 'cat_list_' + idx;
    const row = `
    <tr id="manual_row_${idx}">
        <td>
            <select class="form-control form-control-sm manual-cat" data-idx="${idx}" name="manual_cat[]">
                ${categoryOptions(cat)}
            </select>
        </td>
        <td>
            <input type="text" class="form-control form-control-sm manual-desc" name="manual_desc[]"
                list="${listId}" value="${desc}" placeholder="e.g. General Consultation" required>
            <datalist id="${listId}">
                ${catalogueOptions(cat)}
            </datalist>
        </td>
        <td>
            <input type="number" class="form-control form-control-sm manual-qty" name="manual_qty[]"
                min="1" value="${qty}">
        </td>
        <td>
            <input type="number" class="form-control form-control-sm manual-price" name="manual_price[]"
                step="0.01" min="0" value="${price}" placeholder="0.00" required>
        </td>
        <td>
            <button type="button" class="btn btn-sm btn-danger remove-row" data-idx="${idx}">
                <i class="ti ti-x"></i>
            </button>
        </td>
    </tr>`;
    $('#manual_items_body').append(row);
    recalculate();
}

// Default: one consultation row
addManualRow();

$('#add_manual_row').on('click', function(){ addManualRow(); });

// Remove row
$(document).on('click', '.remove-row', function(){
    $('#manual_row_' + $(this).data('idx')).remove();
    recalculate();
});

// Auto-fill price from catalogue when description is picked
$(document).on('change', '.manual-desc', function(){
    const val  = $(this).val();
    const list = $(this).attr('list');
    const opt  = $(`#${list} option[value="${val}"]`);
    if(opt.length){
        $(this).closest('tr').find('.manual-price').val(opt.data('price'));
    }
    recalculate();
});

// Update datalist when category changes
$(document).on('change', '.manual-cat', function(){
    const idx = $(this).data('idx');
    const cat = $(this).val();
    $(`#cat_list_${idx}`).html(catalogueOptions(cat));
    recalculate();
});

// Recalculate totals
function recalculate(){
    let subtotal = 0;

    // Lab
    $('.lab-price').each(function(i){
        const cb = $(`input[name="lab_include[]"][value="${i}"]`);
        if(cb.is(':checked')) subtotal += parseFloat($(this).val()||0);
    });

    // Pharmacy
    $('.pharm-price').each(function(i){
        const cb = $(`input[name="pharm_include[]"][value="${i}"]`);
        const qty = parseFloat($(`.pharm-qty`).eq(i).val()||1);
        if(cb.is(':checked')) subtotal += parseFloat($(this).val()||0) * qty;
    });

    // Manual
    $('.manual-price').each(function(){
        const qty = parseFloat($(this).closest('tr').find('.manual-qty').val()||1);
        subtotal += parseFloat($(this).val()||0) * qty;
    });

    const discount   = parseFloat($('#discount_input').val()||0);
    const total      = Math.max(0, subtotal - discount);
    const amountPaid = parseFloat($('#amount_paid_input').val()||0);
    const balance    = Math.max(0, total - amountPaid);

    $('#summary_subtotal').text('₦' + subtotal.toFixed(2));
    $('#summary_total').text('₦' + total.toFixed(2));
    $('#summary_balance').text('₦' + balance.toFixed(2));
}

$(document).on('input change', '.lab-price,.pharm-price,.pharm-qty,.manual-price,.manual-qty,.item-check,#discount_input,#amount_paid_input', recalculate);

// Submit bill
$('#bill_form').on('submit', function(e){
    e.preventDefault();
    var $btn = $(this).find('[type="submit"]');
    $btn.prop('disabled', true).html('<i class="ti ti-loader me-1"></i> Saving...');

    $.ajax({
        url: 'save_bill.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(res){
            if(res.success){
                window.location.href = 'view_bill.php?id=' + res.bill_id;
            } else {
                alert('Error: ' + res.message);
                $btn.prop('disabled', false).html('<i class="ti ti-check me-1"></i> Generate & Save Bill');
            }
        },
        error: function(xhr){
            alert('Server error: ' + xhr.responseText);
            $btn.prop('disabled', false).html('<i class="ti ti-check me-1"></i> Generate & Save Bill');
        }
    });
});
</script>
</body>
</html>