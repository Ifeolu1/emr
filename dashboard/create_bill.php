<?php
include('staffsession_check.php');
include('db_conn.php');
date_default_timezone_set('Africa/Lagos');

// error_reporting(E_ALL); ini_set('display_errors', 1); // ← debugging only, keep OFF in production

// ── Small helper: null-safe escaping for output ────────────────────────────
function h($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$search        = isset($_GET['visit_id']) ? trim($_GET['visit_id']) : '';
$patient       = null;
$visit         = null;
$lab_items     = array();
$pharm_items   = array();
$existing_bill = null;

if ($search) {

    // ── 1. Find the visit by exact Visit ID ───────────────────────────────
    $stmt = mysqli_prepare($conn, "SELECT * FROM visitemr WHERE visit_id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $search);
    mysqli_stmt_execute($stmt);
    $visit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($visit) {
        $uin   = $visit['uin'];
        $vdate = $visit['date']; // adjust column name if different

        // ── 2. Patient ──────────────────────────────────────────────────
        $stmt = mysqli_prepare($conn, "SELECT * FROM patientemr WHERE uin = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $uin);
        mysqli_stmt_execute($stmt);
        $patient = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        // ── 3. Existing bill? ──────────────────────────────────────────
        $stmt = mysqli_prepare($conn, "SELECT * FROM bills WHERE uin = ? AND visit_date = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 'ss', $uin, $vdate);
        mysqli_stmt_execute($stmt);
        $existing_bill = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        // ── 4. Lab tests — matched directly by visit_id (reliable) ──────
        $stmt = mysqli_prepare($conn,
            "SELECT l.*, sc.default_price AS catalogue_price
             FROM labemr l
             LEFT JOIN service_catalogue sc
                ON sc.category = 'Lab' AND sc.service_name = l.lab_name
             WHERE l.visit_id = ?");
        mysqli_stmt_bind_param($stmt, 's', $search);
        mysqli_stmt_execute($stmt);
        $lab_res = mysqli_stmt_get_result($stmt);
        while ($r = mysqli_fetch_assoc($lab_res)) $lab_items[] = $r;

        // ── 5. Pharmacy items — pharmemr has NO visit_id column, so we ──
        //      fall back to uin + same calendar date as the visit.
        //      NOTE: if this patient has more than one visit on the same
        //      day, drugs from both visits will appear here. The "Include"
        //      checkbox lets the receptionist exclude anything that
        //      doesn't belong to this particular visit.
        $stmt = mysqli_prepare($conn, "SELECT * FROM pharmemr WHERE uin = ? AND DATE(date) = ?");
        mysqli_stmt_bind_param($stmt, 'ss', $uin, $vdate);
        mysqli_stmt_execute($stmt);
        $pharm_res = mysqli_stmt_get_result($stmt);
        while ($r = mysqli_fetch_assoc($pharm_res)) $pharm_items[] = $r;
    }
}

// ── Service catalogue (for manual item rows) ───────────────────────────────
$catalogue = array();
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
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">
                        Visit ID
                        <small class="text-muted fw-normal ms-1">(e.g. VS1327290526 — loads all services for that visit)</small>
                    </label>
                    <input type="text" name="visit_id" class="form-control form-control-lg"
                        placeholder="Enter Visit ID..."
                        value="<?php echo h($search); ?>" autofocus autocomplete="off">
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary btn-lg w-100">
                        <i class="ti ti-search me-1"></i> Load Visit
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($search && !$visit): ?>
    <div class="alert alert-warning">No visit found for ID: <strong><?php echo h($search); ?></strong></div>
    <?php endif; ?>

    <?php if ($visit && $patient): ?>

    <?php if ($existing_bill): ?>
    <div class="alert alert-info d-flex align-items-center gap-2">
        <i class="ti ti-info-circle fs-20"></i>
        A bill already exists for this visit —
        <a href="view_bill.php?id=<?php echo (int) $existing_bill['id']; ?>" class="fw-bold ms-1">View Bill #<?php echo h($existing_bill['receipt_number']); ?></a>
    </div>
    <?php else: ?>

    <form id="bill_form">
        <input type="hidden" name="uin" value="<?php echo h($patient['uin']); ?>">
        <input type="hidden" name="fullname" value="<?php echo h($patient['fullname']); ?>">
        <input type="hidden" name="visit_date" value="<?php echo h($visit['date']); ?>">
        <input type="hidden" name="visit_id_ref" value="<?php echo h($search); ?>">

        <div class="row">
            <!-- ── LEFT: Bill Items ──────────────────────────────────── -->
            <div class="col-lg-8">

                <!-- Patient Info -->
                <div class="card mb-3">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="avatar avatar-lg bg-primary rounded-circle text-white fw-bold fs-20">
                                <?php echo h(strtoupper(substr($patient['fullname'] ?? '', 0, 1))); ?>
                            </span>
                            <div>
                                <h5 class="mb-0 fw-bold"><?php echo h($patient['fullname']); ?></h5>
                                <small class="text-muted">
                                    <?php echo h($patient['uin']); ?> &bull;
                                    Visit <?php echo h($visit['visit_id']); ?> &bull;
                                    <?php echo date('jS M Y', strtotime($visit['date'])); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Auto-pulled Lab Items -->
                <?php if (!empty($lab_items)): ?>
                <div class="card mb-3">
                    <div class="card-header bg-info text-white py-2">
                        <h6 class="mb-0">
                            <i class="ti ti-flask me-2"></i>Lab Tests
                            <span class="badge bg-light text-dark ms-1"><?php echo count($lab_items); ?></span>
                        </h6>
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
                            <?php foreach ($lab_items as $i => $lab):
                                if (!empty($lab['catalogue_price'])) {
                                    $auto_price = $lab['catalogue_price'];
                                } else {
                                    $auto_price = '';
                                }
                            ?>
                                <tr>
                                    <td>
                                        <strong><?php echo h($lab['lab_name']); ?></strong>
                                        <input type="hidden" name="lab_source_id[]" value="<?php echo (int) $lab['id']; ?>">
                                        <input type="hidden" name="lab_desc[]" value="<?php echo h($lab['lab_name']); ?>">
                                    </td>
                                    <td>
                                        <input type="number" name="lab_price[]" class="form-control form-control-sm lab-price"
                                            step="0.01" min="0" placeholder="0.00"
                                            value="<?php echo $auto_price !== '' ? number_format($auto_price, 2, '.', '') : ''; ?>"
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
                <?php else: ?>
                <div class="alert alert-secondary d-flex align-items-center gap-2 mb-3">
                    <i class="ti ti-flask"></i> No lab tests found for this visit.
                </div>
                <?php endif; ?>

                <!-- Auto-pulled Pharmacy Items -->
                <?php if (!empty($pharm_items)): ?>
                <div class="card mb-3">
                    <div class="card-header bg-success text-white py-2 d-flex align-items-center justify-content-between">
                        <h6 class="mb-0">
                            <i class="ti ti-pill me-2"></i>Pharmacy / Drugs
                            <span class="badge bg-light text-dark ms-1"><?php echo count($pharm_items); ?></span>
                        </h6>
                        <small class="fs-11">
                            <i class="ti ti-alert-triangle"></i>
                            Matched by date, not visit — verify these belong to this visit
                        </small>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr><th>Drug/Item</th><th width="80">Qty</th><th width="140">Unit Price (₦)</th><th width="50">✓</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($pharm_items as $i => $ph):
                                $item_label = $ph['drug_name'] ?? $ph['item_name'] ?? 'Drug';
                            ?>
                                <tr>
                                    <td>
                                        <?php echo h($item_label); ?>
                                        <input type="hidden" name="pharm_source_id[]" value="<?php echo (int) $ph['id']; ?>">
                                        <input type="hidden" name="pharm_desc[]" value="<?php echo h($item_label); ?>">
                                    </td>
                                    <td>
                                        <input type="number" name="pharm_qty[]" class="form-control form-control-sm pharm-qty"
                                            min="1" value="<?php echo (int) ($ph['quantity'] ?? 1); ?>">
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
                <?php else: ?>
                <div class="alert alert-secondary d-flex align-items-center gap-2 mb-3">
                    <i class="ti ti-pill"></i> No medications found for this visit date.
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

            <!-- ── RIGHT: Summary ───────────────────────────────────── -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top:16px">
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
    <?php endif; // visit/patient found ?>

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
            <button type="button" class="btn btn-sm btn-danger remove-row" data-idx="${idx}"
                title="Remove item" style="min-width:32px; font-weight:bold;">
                &times;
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