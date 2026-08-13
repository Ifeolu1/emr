<?php
include('staffsession_check.php');
include('db_conn.php');

$search   = isset($_GET['q']) ? trim($_GET['q']) : '';
$patients = null;
$lab_rows = null;
$found_patient = null;
$patient_count = 0;
$lab_count = 0;

if($search !== ''){
    // Find patient first
    $stmt = mysqli_prepare($conn,
        "SELECT * FROM patientemr
         WHERE fullname LIKE CONCAT('%', ?, '%')
            OR uin LIKE CONCAT('%', ?, '%')
            OR phone LIKE CONCAT('%', ?, '%')
         ORDER BY id DESC LIMIT 10");
    mysqli_stmt_bind_param($stmt, 'sss', $search, $search, $search);
    mysqli_stmt_execute($stmt);
    $patients = mysqli_stmt_get_result($stmt);
    $patient_count = mysqli_num_rows($patients);
}

// If a specific UIN is selected, show their full lab history
$view_uin = isset($_GET['uin']) ? trim($_GET['uin']) : '';
if($view_uin !== ''){
    $stmt = mysqli_prepare($conn, "SELECT * FROM patientemr WHERE uin = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $view_uin);
    mysqli_stmt_execute($stmt);
    $found_patient = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    $stmt2 = mysqli_prepare($conn, "SELECT * FROM labemr WHERE uin = ? ORDER BY date DESC");
    mysqli_stmt_bind_param($stmt2, 's', $view_uin);
    mysqli_stmt_execute($stmt2);
    $lab_rows = mysqli_stmt_get_result($stmt2);
    $lab_count = mysqli_num_rows($lab_rows);
}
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
    <title>Search Patient Lab History</title>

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
    include("recepmenu.php");
    ?>

    <!--app-content open-->
    <div class="main-content app-content mt-0">
        <div class="side-app">

            <!-- CONTAINER -->
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Search Patient</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Search Patient</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="recepdash.php" style="color:#077CC0">Home</a></li>
                        </ol>
                    </div>
            </div>
                </div>
                <!-- PAGE-HEADER END -->

                <!-- Search Form -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="q" class="form-control"
                               placeholder="Search by patient name, UIN, or phone..."
                               value="<?php echo htmlspecialchars($search); ?>" autofocus>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="ti ti-search me-1"></i>Search
                        </button>
                        <?php if($search || $view_uin): ?>
                        <a href="search-patient-lab.php" class="btn btn-outline-secondary">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
                <!-- ROW -->
<?php if($patients !== null && $patient_count > 0 && !$view_uin): ?>
                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Search Results <span class="badge bg-danger ms-2"><?php echo $patient_count; ?></span></h3>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                                <th class="border-bottom-0">Patient</th>
                                                <th class="border-bottom-0">Gender</th>
                                                <th class="border-bottom-0">Age</th>
                                                <th class="border-bottom-0">Blood Group</th>
                                                <th class="border-bottom-0">Type</th>
                                                <th class="border-bottom-0">Phone</th>
                                                <th class="border-bottom-0">Registered</th>
                                                <th class="border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                  <tbody>
    <?php if($patient_count > 0): ?>
    <?php while($p = mysqli_fetch_assoc($patients)): ?>
        <tr>

            <!-- Patient -->
            <td style="min-width:180px">
                <div class="d-flex align-items-center gap-2">
                                        <?php if(!empty($p['passport'])): ?>
                                        <img src="passport/<?php echo htmlspecialchars($p['passport']); ?>"
                                             class="rounded-circle" width="36" height="36" style="object-fit:cover;">
                                        <?php else: ?>
                                        <span class="avatar avatar-sm bg-primary rounded-circle text-white fw-bold">
                                            <?php echo htmlspecialchars(strtoupper(substr($p['fullname'],0,1))); ?>
                                        </span>
                                        <?php endif; ?>
                                        <div>
                                            <h6 class="fs-14 mb-0 fw-medium"><?php echo htmlspecialchars($p['fullname']); ?></h6>
                                            <small class="text-muted"><?php echo htmlspecialchars($p['uin']); ?></small>
                                        </div>
                                    </div>
            </td>

            <td><?php echo htmlspecialchars($p['gender']); ?></td>
            <td><?php echo htmlspecialchars($p['age']); ?> yrs</td>
            <td><strong><?php echo htmlspecialchars($p['bg']); ?></strong></td>
            <td><span class="badge bg-info"><?php echo $p['type']; ?></span></td>
                                <td><?php echo $p['phone']; ?></td>
                                <td><?php echo date('jS M Y', strtotime($p['date'])); ?></td>
            <!-- Action -->
            <td>
                <a href="repatient-details.php?uin=<?php echo $p['uin']; ?>"
                                       class="btn btn-sm btn-primary" title="View Profile">
                                        <i class="ti ti-eye me-1"></i>Profile
                                        </a>
                <a href="rebook-visit.php?uin=<?php echo $p['uin']; ?>&name=<?php echo urlencode($p['fullname']); ?>"
                                       class="btn btn-sm btn-primary" title="Book Visit">
                                        <i class="ti ti-e-passport"></i>Visit
                                        </a>
                <a href="rebook-appointment.php?uin=<?php echo $p['uin']; ?>&name=<?php echo urlencode($p['fullname']); ?>"
                                       class="btn btn-sm btn-primary" title="Book Appointment">
                                        <i class="ti ti-eye me-1"></i>Appointment
                                        </a>
            </td>
        </tr>
         <?php endwhile; ?>
    <?php else: ?>
         <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No patient found matching "<strong><?php echo htmlspecialchars($search); ?></strong>"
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

         
        </div>
                <!-- End Row -->

            </div>
            <!-- CONTAINER CLOSED -->
<?php else: ?>
            <div class="text-center py-5">
                <i class="ti ti-search fs-48 text-muted"></i>
                <p class="text-muted mt-2">Enter a patient name, UIN, or phone number to search</p>
            </div>
            <?php endif; ?>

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
$('#complete_lab_form').on('submit', function(e){
    e.preventDefault();

    var formData = new FormData(this);
    var $submitBtn = $(this).find('button[type="submit"]');
    var originalText = $submitBtn.html();

    $submitBtn.prop('disabled', true).html('<i class="ti ti-loader me-1"></i>Submitting...');

    $.ajax({
        url: 'complete_lab.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function(response){
            if(response.success){
                $('#complete_lab_modal').modal('hide');
                location.reload();
            } else {
                alert(response.message || 'Something went wrong.');
                $submitBtn.prop('disabled', false).html(originalText);
            }
        },
        error: function(xhr){
            alert('Request failed. Please try again.');
            $submitBtn.prop('disabled', false).html(originalText);
        }
    });
});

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
        $('#vr_file_link').attr('href', 'uploads/lab_results/' + d.file);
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
</script>
    
</body>

</html>