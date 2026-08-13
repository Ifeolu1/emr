<?php
include('staffsession_check.php');
include('db_conn.php');
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, trim($_GET['q'])) : '';
$date_from  = isset($_GET['from']) ? mysqli_real_escape_string($conn, $_GET['from'])       : '';
$date_to    = isset($_GET['to'])   ? mysqli_real_escape_string($conn, $_GET['to'])         : '';

$where = "WHERE l.status = 'completed'";
if($search) $where .= " AND (l.fullname LIKE '%$search%'
                          OR l.lab_name LIKE '%$search%'
                          OR l.uin LIKE '%$search%'
                          OR l.doctor LIKE '%$search%')";
                          if($date_from) $where .= " AND l.completed_date >= '$date_from'";
if($date_to)   $where .= " AND l.completed_date <= '$date_to'";

$result = mysqli_query($conn,
    "SELECT l.*, p.passport FROM labemr l
     LEFT JOIN patientemr p ON p.uin = l.uin
     $where ORDER BY l.completed_date DESC, l.id ASC");
$total = mysqli_num_rows($result);

// Today's completed count
$today = date('Y-m-d');
$today_done = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM labemr WHERE status='completed' AND completed_date='$today'"));
?>

<!doctype html>
<html lang="en" dir="ltr">

<head>

    <!-- META DATA -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Sash – Bootstrap 5  Admin & Dashboard Template">
    <meta name="author" content="Spruko Technologies Private Limited">
    <meta name="keywords" content="admin,admin dashboard,admin panel,admin template,bootstrap,clean,dashboard,flat,jquery,modern,responsive,premium admin templates,responsive admin,ui,ui kit.">

    <!-- FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">

    <!-- TITLE -->
    <title>Completed Lab Tests</title>

    <!-- BOOTSTRAP CSS -->
    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- STYLE CSS -->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- Plugins CSS -->
    <link href="assets/css/plugins.css" rel="stylesheet">

    <!--- FONT-ICONS CSS -->
    <link href="assets/css/icons.css" rel="stylesheet">

    <!-- INTERNAL Switcher css -->
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">

</head>

<body class="app sidebar-mini ltr light-mode">

    <?php
    include("labmenu.php");
    ?>

    <!--app-content open-->
    <div class="main-content app-content mt-0">
        <div class="side-app">

            <!-- CONTAINER -->
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Completed Lab Tests</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Completed Tests</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="labdash.php" style="color:#077CC0">Home</a></li>
                        </ol>
                    </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success fs-13 px-3 py-2">
                        <i class="ti ti-check me-1"></i>
                        <?php echo $today_done[0]; ?> completed today
</span>
                </div>
<!-- Search + Date Filter -->
            <form method="GET" class="mb-3">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="ti ti-search text-muted"></i>
                            </span>
                            <input type="text" name="q" class="form-control border-start-0"
                                   placeholder="Search patient, test, UIN, doctor..."
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fs-12 text-muted mb-1">From Date</label>
                        <input type="date" name="from" class="form-control"
                               value="<?php echo $date_from; ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fs-12 text-muted mb-1">To Date</label>
                        <input type="date" name="to" class="form-control"
                               value="<?php echo $date_to; ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-filter me-1"></i>Filter
                        </button>
                    </div>
                    <?php if($search || $date_from || $date_to): ?>
                    <div class="col-md-2">
                        <a href="completed-tests.php" class="btn btn-outline-secondary w-100">
                            <i class="ti ti-x me-1"></i>Clear
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </form>
                </div>
                <!-- PAGE-HEADER END -->
                <!-- ROW -->

                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Completed Lab Tests <span class="badge bg-success ms-2"><?php echo $total; ?></span></h3>
                            </div>

                             
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">Patient</th>
                                                <th class="border-bottom-0">Doctor</th>
                                                <th class="border-bottom-0">Department</th>
                                                <th class="border-bottom-0">Test Name</th>
                                                <th class="border-bottom-0">Requested</th>
                                                <th class="border-bottom-0">Completed On</th>
                                                <th class="border-bottom-0">Requested Date</th>
                                                <th class="border-bottom-0">Result File</th>
                                                <th class="border-bottom-0">Notes</th>
                                                <th class="border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                  <tbody>
    <?php if($total > 0): ?>
        <?php $c = 1; while($lr = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $c++; ?></td>

            <!-- Patient -->
            <td style="min-width:180px">
                <div class="d-flex align-items-center gap-2">
                    <?php if(!empty($lr['passport'])): ?>
                    <img src="passport/<?php echo $lr['passport']; ?>"
                         style="width:36px;height:36px;object-fit:cover;border-radius:50%;flex-shrink:0"
                         onerror="this.style.display='none'">
                    <?php else: ?>
                    <span class="avatar avatar-sm bg-warning rounded-circle text-white fw-bold" style="flex-shrink:0">
                        <?php echo strtoupper(substr($lr['fullname'],0,1)); ?>
                    </span>
                    <?php endif; ?>
                    <div style="min-width:0">
                        <h6 class="mb-0 fs-14 fw-medium text-truncate" style="max-width:140px"
                            title="<?php echo htmlspecialchars($lr['fullname']); ?>">
                            <?php echo htmlspecialchars($lr['fullname']); ?>
                        </h6>
                        <small class="text-muted"><?php echo $lr['uin']; ?></small>
                    </div>
                </div>
            </td>

            <td><?php echo htmlspecialchars($lr['staff_name']); ?></td>
            <td><?php echo htmlspecialchars($lr['staff_role']); ?></td>
            <td><strong><?php echo htmlspecialchars($lr['lab_name']); ?></strong></td>

            <!-- Result Type -->
            <td>
                <?php if($lr['result_type'] == 'Instant'): ?>
                <span class="badge bg-success">Instant</span>
                <?php else: ?>
                <span class="badge bg-info">Scheduled</span>
                <?php endif; ?>
            </td>

            <!-- Requested Date -->
            <td><?php echo date('jS M Y', strtotime($lr['date'])); ?></td>

            <!-- Completed On -->
            <td>
                <?php if(!empty($lr['completed_date']) && $lr['completed_date'] != '0000-00-00'): ?>
                <span class="text-success fw-medium">
                    <?php echo date('jS M Y', strtotime($lr['completed_date'])); ?>
                </span>
                <?php else: ?>
                <span class="text-muted">—</span>
                <?php endif; ?>
            </td>

            <!-- Result File -->
            <td>
                <?php if(!empty($lr['result_file'])): ?>
                <a href="<?php echo $lr['result_file']; ?>" target="_blank"
                   class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1">
                    <i class="ti ti-file-download"></i> View
                </a>
                <?php else: ?>
                <span class="text-muted fs-12">No file</span>
                <?php endif; ?>
            </td>

            <!-- Notes -->
            <td style="max-width:200px;">
                <?php if(!empty($lr['result_notes'])): ?>
                <p class="mb-0 fs-12 text-muted text-truncate"
                   title="<?php echo htmlspecialchars($lr['result_notes']); ?>">
                    <?php echo htmlspecialchars($lr['result_notes']); ?>
                </p>
                <?php else: ?>
                <span class="text-muted fs-12">—</span>
                <?php endif; ?>
            </td>

            <!-- Action -->
            <td>
                <div class="dropdown">
                    <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fe fe-calendar me-2"></i> Action
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item view-result-btn" href="#"
                            data-id="<?php echo $lr['id']; ?>"
                            data-name="<?php echo htmlspecialchars($lr['fullname']); ?>"
                            data-uin="<?php echo $lr['uin']; ?>"
                            data-test="<?php echo htmlspecialchars($lr['lab_name']); ?>"
                            data-doctor="<?php echo htmlspecialchars($lr['staff_name']); ?>"
                            data-department="<?php echo htmlspecialchars($lr['staff_role']); ?>"
                            data-requested="<?php echo date('jS M Y', strtotime($lr['date'])); ?>"
                            data-completed="<?php echo (!empty($lr['completed_date']) && $lr['completed_date'] != '0000-00-00') ? date('jS M Y', strtotime($lr['completed_date'])) : 'N/A'; ?>"
                            data-note="<?php echo htmlspecialchars($lr['result_notes']); ?>"
                            data-file="<?php echo $lr['result_file']; ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#view_result_modal">
                            <i class="ti ti-eye me-1"></i> Details
                        </a>
                    </div>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>

    <?php else: ?>
        <tr>
            <td colspan="11" class="text-center py-5">
                <span class="avatar avatar-xl bg-secondary rounded-circle mb-3 d-inline-flex align-items-center justify-content-center">
                    <i class="ti ti-test-pipe fs-32 text-white"></i>
                </span>
                <h5 class="fw-semibold">No Completed Tests</h5>
                <p class="text-muted mb-0">
                    <?php echo ($search || $date_from || $date_to)
                        ? 'No completed tests match your filters.'
                        : 'No lab tests have been completed yet.'; ?>
                </p>
                <?php if($search || $date_from || $date_to): ?>
                <a href="completed-tests.php" class="btn btn-outline-secondary mt-3">
                    <i class="ti ti-x me-1"></i> Clear Filters
                </a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endif; ?>
</tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Row -->
            </div>
            <!-- CONTAINER CLOSED -->

        </div>
    </div>
    <!--app-content closed-->
    </div>
    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center flex-row-reverse">
                <div class="col-md-12 col-sm-12 text-center">
                    Copyright © <span id="year"></span> <a href="javascript:void(0)">IFE EMR</a>. Designed with <span class="fa fa-heart text-danger"></span> by <a href="javascript:void(0)"> Ifeoluwa </a> All rights reserved.
                </div>
            </div>
        </div>
    </footer>
    <!-- FOOTER CLOSED -->
    </div>

<!-- View Result Modal -->
<div class="modal fade" id="view_result_modal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header justify-content-between">
                <h5 class="modal-title fw-bold">Lab Result Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Header -->
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
                    <div>
                        <h6 class="mb-1 fw-bold">FIA Medical Center</h6>
                        <p class="mb-0 fs-13 text-muted" id="vr_doctor"></p>
                        <p class="mb-0 fs-13 text-muted" id="vr_department"></p>
                    </div>
                    <div class="text-end">
                        <p class="mb-1 fs-13">
                            <span class="text-dark fw-medium">Requested: </span>
                            <span id="vr_requested"></span>
                        </p>
                        <p class="mb-0 fs-13">
                            <span class="text-dark fw-medium">Completed: </span>
                            <span id="vr_completed" class="text-success fw-semibold"></span>
                        </p>
                    </div>
                </div>

                <!-- Patient strip -->
                <div class="bg-light rounded p-3 d-flex align-items-center gap-3 mb-4">
                    <span class="avatar avatar-sm bg-success rounded-circle text-white fw-bold" id="vr_avatar"></span>
                    <div>
                        <h6 class="mb-0 fw-semibold" id="vr_name"></h6>
                        <small class="text-muted" id="vr_uin"></small>
                    </div>
                    <span class="badge badge-soft-success ms-auto">Completed</span>
                </div>

                <!-- Test info -->
                <div class="mb-3">
                    <h6 class="fw-semibold mb-2">Test Name</h6>
                    <div class="bg-light rounded p-3">
                        <p class="mb-0 fw-medium fs-15" id="vr_test"></p>
                    </div>
                </div>

                <!-- Result Notes -->
                <div class="mb-3" id="vr_note_section">
                    <h6 class="fw-semibold mb-2">Result Notes</h6>
                    <div class="bg-light rounded p-3">
                        <p class="mb-0 fs-14" id="vr_note"></p>
                    </div>
                </div>

                <!-- Result File -->
                <div id="vr_file_section">
                    <h6 class="fw-semibold mb-2">Result Document</h6>
                    <a id="vr_file_link" href="#" target="_blank"
                       class="btn btn-outline-success d-inline-flex align-items-center gap-2">
                        <i class="ti ti-file-download"></i>Download / View Result File
                    </a>
                </div>
                <div id="vr_no_file" class="text-muted fs-13" style="display:none;">
                    No result file was uploaded for this test.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

    <!-- Complete Lab Modal -->
<div class="modal fade" id="complete_lab_modal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-check-circle me-2 text-success"></i>Complete Lab Test
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="complete_lab_form" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="lab_id" id="complete_lab_id">

                    <!-- Summary strip -->
                    <div class="p-3 bg-light rounded mb-3 border">
                        <div class="row g-2">
                            <div class="col-sm-4">
                                <small class="text-muted d-block">Patient</small>
                                <p class="fw-semibold mb-0 fs-14" id="complete_lab_patient"></p>
                            </div>
                            <div class="col-sm-4">
                                <small class="text-muted d-block">UIN</small>
                                <p class="fw-semibold mb-0 fs-14" id="complete_lab_uin"></p>
                            </div>
                            <div class="col-sm-4">
                                <small class="text-muted d-block">Test</small>
                                <p class="fw-semibold mb-0 fs-14 text-primary" id="complete_lab_test"></p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Completion Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="completed_date" class="form-control" required
                               value="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Result Notes / Findings</label>
                        <textarea name="result_notes" class="form-control" rows="4"
                                  placeholder="Enter test findings, observations or notes..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Upload Result File
                            <span class="text-muted fs-12 fw-normal">(PDF, JPG, PNG — Max 5MB)</span>
                        </label>
                        <input type="file" name="result_file" class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Leave empty if no file to attach</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="ti ti-check me-1"></i>Submit & Mark Completed
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- BACK-TO-TOP -->
    <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

    <!-- JQUERY JS -->
    <script src="assets/js/jquery.min.js"></script>

    <!-- BOOTSTRAP JS -->
    <script src="assets/plugins/bootstrap/js/popper.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>

    <!-- INPUT MASK JS-->
    <script src="assets/plugins/input-mask/jquery.mask.min.js"></script>

    <!-- TypeHead js -->
    <script src="assets/plugins/bootstrap5-typehead/autocomplete.js"></script>
    <script src="assets/js/typehead.js"></script>

    <!-- INTERNAL SELECT2 JS -->
    <script src="assets/plugins/select2/select2.full.min.js"></script>

    <!-- DATA TABLE JS-->
    <script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatable/js/dataTables.bootstrap5.js"></script>
    <script src="assets/plugins/datatable/js/dataTables.buttons.min.js"></script>
    <script src="assets/plugins/datatable/js/buttons.bootstrap5.min.js"></script>
    <script src="assets/plugins/datatable/js/jszip.min.js"></script>
    <script src="assets/plugins/datatable/pdfmake/pdfmake.min.js"></script>
    <script src="assets/plugins/datatable/pdfmake/vfs_fonts.js"></script>
    <script src="assets/plugins/datatable/js/buttons.html5.min.js"></script>
    <script src="assets/plugins/datatable/js/buttons.print.min.js"></script>
    <script src="assets/plugins/datatable/js/buttons.colVis.min.js"></script>
    <script src="assets/plugins/datatable/dataTables.responsive.min.js"></script>
    <script src="assets/plugins/datatable/responsive.bootstrap5.min.js"></script>
    <script src="assets/js/table-data.js"></script>

    <!-- Perfect SCROLLBAR JS-->
    <script src="assets/plugins/p-scroll/perfect-scrollbar.js"></script>
    <script src="assets/plugins/p-scroll/pscroll.js"></script>
    <script src="assets/plugins/p-scroll/pscroll-1.js"></script>

    <!-- SIDE-MENU JS -->
    <script src="assets/plugins/sidemenu/sidemenu.js"></script>

    <!-- SIDEBAR JS -->
    <script src="assets/plugins/sidebar/sidebar.js"></script>

    <!-- Color Theme js -->
    <script src="assets/js/themeColors.js"></script>

    <!-- Sticky js -->
    <script src="assets/js/sticky.js"></script>

    <!-- CUSTOM JS -->
    <script src="assets/js/custom.js"></script>

    <!-- Custom-switcher -->
    <script src="assets/js/custom-swicher.js"></script>

    <!-- Switcher js -->
    <script src="assets/switcher/js/switcher.js"></script>

    <script>
// View result modal
$(document).on('click', '.view-result-btn', function(){
    var d = $(this).data();
    $('#vr_name').text(d.name);
    $('#vr_avatar').text(d.name.charAt(0).toUpperCase());
    $('#vr_uin').text('UIN: ' + d.uin);
    $('#vr_test').text(d.test);
    $('#vr_doctor').text(d.doctor);
    $('#vr_department').text(d.department);
    $('#vr_requested').text(d.requested);
    $('#vr_completed').text(d.completed);

    if(d.note && d.note.trim() !== ''){
        $('#vr_note').text(d.note);
        $('#vr_note_section').show();
    } else {
        $('#vr_note_section').hide();
    }

    if(d.file && d.file.trim() !== ''){
        $('#vr_file_link').attr('href', d.file);
        $('#vr_file_section').show();
        $('#vr_no_file').hide();
    } else {
        $('#vr_file_section').hide();
        $('#vr_no_file').show();
    }
});

// Open complete modal — populate all fields
$(document).on('click', '.open-complete-modal', function(){
    $('#complete_lab_id').val($(this).data('id'));
    $('#complete_lab_patient').text($(this).data('name'));
    $('#complete_lab_uin').text($(this).data('uin'));
    $('#complete_lab_test').text($(this).data('test'));
});

// Submit complete form
$(document).on('submit', '#complete_lab_form', function(e){
    e.preventDefault();
    var $btn = $(this).find('[type="submit"]');
    $btn.prop('disabled', true).html('<i class="ti ti-loader me-1"></i>Submitting...');
    $.ajax({
        url: 'complete_lab.php',
        type: 'POST',
        data: new FormData(this),
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response){
            $('#complete_lab_modal').modal('hide');
            if(response.success){
                alert('Lab test marked as completed successfully!');
                location.reload();
            } else {
                alert('Error: ' + response.message);
                $btn.prop('disabled', false).html('<i class="ti ti-check me-1"></i>Submit & Mark Completed');
            }
        },
        error: function(xhr){
            alert('Server error: ' + xhr.responseText);
            $btn.prop('disabled', false).html('<i class="ti ti-check me-1"></i>Submit & Mark Completed');
        }
    });
});

// Mark in progress
$(document).on('click', '.mark-inprogress', function(e){
    e.preventDefault();
    var id        = $(this).data('id');
    var $row      = $(this).closest('tr');
    var $startBtn = $(this);

    if(confirm('Mark this test as In Progress?')){
        $.ajax({
            url: 'update_lab_status.php',
            type: 'POST',
            data: { id: id, status: 'inprogress' },
            dataType: 'json',
            success: function(response){
                if(response.success && response.updated > 0){
                    // Replace Start with a static "In Progress" label
                    $startBtn.html('<i class="ti ti-loader-2 me-1"></i> In Progress')
                             .addClass('disabled pe-none text-muted')
                             .removeClass('mark-inprogress');

                    // Add badge on the row
                    $row.find('td:first').append(
                        ' <span class="badge bg-warning text-dark ms-1">In Progress</span>'
                    );
                } else {
                    alert(response.message || 'Already in progress.');
                }
            },
            error: function(xhr){
                alert('Server error: ' + xhr.responseText);
            }
        });
    }
});
</script>
    
</body>

</html>