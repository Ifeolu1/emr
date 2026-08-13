<?php
include('session_check.php');
include('db_conn.php');
$uin = isset($_GET['uin']) ? mysqli_real_escape_string($conn, $_GET['uin']) : '';

// Fetch patient basic info
$patient_sql    = "SELECT fullname FROM patientemr WHERE uin = '$uin' LIMIT 1";
$patient_result = mysqli_query($conn, $patient_sql);
$patient        = mysqli_fetch_assoc($patient_result);

// Fetch lab results for this patient
$lab_sql    = "SELECT id, uin, fullname, lab_name, result_type, `date`, expected_date, 
            completed_date, staff_name, staff_role, status, result_notes, result_file 
            FROM labemr WHERE uin = '$uin' ORDER BY date DESC";
$lab_result = mysqli_query($conn, $lab_sql);
$total_labs = mysqli_num_rows($lab_result);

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
    <title>Patient Details - Lab Results</title>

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

    <style>
        .nav-item a:hover {
            background: #eef2ff !important;
            border-color: #7c93f9 !important;
            color: #4a6cf7 !important;
            text-decoration: none;
        }

        /* Active tab — softer blue */

        .nav-item a.active,
        .nav-item a[href*="<?php echo basename($_SERVER['PHP_SELF']); ?>"] {
            background: #7c93f9 !important;
            border-color: #7c93f9 !important;
            color: #fff !important;
        }

        .badge-soft-success {
    background-color: #d1fae5;
    color: #065f46;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
}

.badge-soft-info {
    background-color: #dbeafe;
    color: #1e40af;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
}

.badge-soft-warning {
    background-color: #fef3c7;
    color: #92400e;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
}

.badge-soft-secondary {
    background-color: #f3f4f6;
    color: #374151;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
}
    </style>

</head>

<body class="app sidebar-mini ltr light-mode">

    <?php include('menu.php'); ?>

    <!--app-content open-->
    <div class="main-content app-content mt-0">
        <div class="side-app">

            <!-- CONTAINER -->
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Patient Details - Lab Results</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Patient Details</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="vap.php" style="color:#077CC0">Go Back</a></li>
                        </ol>
                    </div>

                </div>
                <!-- PAGE-HEADER END -->

                <!-- Patient Banner -->
                <?php if ($patient): ?>
                    <div class="alert alert-light border d-flex align-items-center gap-3 mb-4 py-2">
                        <span class="avatar avatar-sm bg-primary rounded-circle text-white fw-bold">
                            <?php echo strtoupper(substr($patient['fullname'], 0, 1)); ?>
                        </span>
                        <div>
                            <h6 class="mb-0 fw-semibold"><?php echo htmlspecialchars($patient['fullname']); ?></h6>
                            <small class="text-muted">UIN: <?php echo htmlspecialchars($uin); ?></small>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- tabs start -->
                <ul class="nav mb-4 d-flex align-items-center flex-wrap gap-2" style="border-bottom: 2px solid #e9ecef; padding-bottom: 16px;">
                    <li class="nav-item">
                        <a href="patprofiledetail.php?uin=<?php echo $uin; ?>"
                            class="nav-link fw-semibold active"
                            style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
                            Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="pat-detail-app.php?uin=<?php echo $uin; ?>"
                            class="nav-link fw-semibold active"
                            style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
                            Appointments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="pat-detail-vitalsigns.php?uin=<?php echo $uin; ?>"
                            class="nav-link fw-semibold active"
                            style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
                            Vitals
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="patient-details-visit-history.php?uin=<?php echo $uin; ?>"
                            class="nav-link fw-semibold active"
                            style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
                            Visit History
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="patient-details-lab-results.php?uin=<?php echo $uin; ?>"
                            class="nav-link fw-semibold active"
                            style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
                            Lab Results
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="patient-details-prescription.php?uin=<?php echo $uin; ?>"
                            class="nav-link fw-semibold active"
                            style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
                            Prescription
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="patient-details-medical-history.php?uin=<?php echo $uin; ?>"
                            class="nav-link fw-semibold active"
                            style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
                            Medical History
                        </a>
                    </li>
                </ul>
                <!-- tabs end -->

                <!-- ROW -->

                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Total Lab Results</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                                <th>Id</th>
                                                <th>Test Name</th>
                                                <th>Requested Date</th>
                                                <th>Expected Date</th>
                                                <th>Referred By</th>
                                                <th>Department</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($total_labs > 0) {
                                                $count = 1;
                                                // Reset pointer
                                                mysqli_data_seek($lab_result, 0);
                                                while ($row = mysqli_fetch_assoc($lab_result)) {

                                                    // Map DB status to display
                                                    if ($row['status'] == 'Completed') {
                                                        $badge = '<span class="badge badge-soft-success">Received</span>';
                                                    } elseif ($row['status'] == 'In Progress') {
                                                        $badge = '<span class="badge badge-soft-info">In Progress</span>';
                                                    } elseif ($row['status'] == 'Pending') {
                                                        $badge = '<span class="badge badge-soft-warning">Pending</span>';
                                                    } else {
                                                        $badge = '<span class="badge badge-soft-secondary">' . htmlspecialchars($row['status']) . '</span>';
                                                    }

                                                    $expected = (!empty($row['expected_date']) && $row['expected_date'] != '0000-00-00')
                                                        ? date('d M Y', strtotime($row['expected_date']))
                                                        : '<span class="text-muted">Instant</span>';
                                            ?>
                                                    <tr>
                                                        <td><?php echo $count++; ?></td>
                                                        <td><h6 class="fs-14 mb-0 fw-medium"><?php echo htmlspecialchars($row['lab_name']); ?></h6>
                                        <small class="text-muted"><?php echo htmlspecialchars($row['result_type']); ?></small></td>
                                                        <td><?php echo (!empty($row['date']) && $row['date'] != '0000-00-00') ? date('jS M Y', strtotime($row['date'])) : '—'; ?></td>
                                                        <td><?php echo (!empty($row['expected_date']) && $row['expected_date'] != '0000-00-00') ? date('jS M Y', strtotime($row['expected_date'])) : '—'; ?></td>
                                                        <td><?php echo htmlspecialchars($row['staff_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['staff_role']); ?></td>
                                                        <td style="white-space: normal; min-width: 130px;">
    <?php echo $badge; ?>
    <?php if(!empty($row['completed_date']) && $row['completed_date'] != '0000-00-00'): ?>
        <br><small class="text-muted"><?php echo date('d M Y', strtotime($row['completed_date'])); ?></small>
    <?php endif; ?>
</td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-2"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <?php if($row['status'] == 'Completed'): ?>
                                                                    <a class="dropdown-item view-lab-result"
    data-id="<?php echo $row['id']; ?>"
                data-name="<?php echo htmlspecialchars($row['fullname']); ?>"
                data-test="<?php echo htmlspecialchars($row['lab_name']); ?>"
                data-doctor="<?php echo htmlspecialchars($row['staff_name']); ?>"
                data-department="<?php echo htmlspecialchars($row['staff_role']); ?>"
                data-date="<?php echo date('d M Y', strtotime($row['date'])); ?>"
                data-completed="<?php echo (!empty($row['completed_date']) && $row['completed_date'] != '0000-00-00') ? date('d M Y', strtotime($row['completed_date'])) : 'N/A'; ?>"
                data-note="<?php echo htmlspecialchars($row['result_notes']); ?>"
                data-file="<?php echo htmlspecialchars($row['result_file']); ?>"
                data-uin="<?php echo htmlspecialchars($row['uin']); ?>">

                                                                        <i class="fa fa-eye me-2"></i> View Result
                                                                    </a>
                                                                    <?php else: ?>
                                                                        <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center text-muted" disabled>
                                                    <i class="ti ti-clock me-1"></i>Result Pending
                                                </a>
                                                                         <?php endif; ?>
                                                          <a class="dropdown-item text-danger" href="delete-lab.php?id=<?php echo $row['id']; ?>"
                                                                        onclick="return confirm('Are you sure you want to DELETE this lab record?')">
                                                                        <i class="fa fa-trash me-2"></i> Delete
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            } else {
                                    echo '<tr><td colspan="8" class="text-center text-muted py-4">No lab results found for this patient</td></tr>';
                                }
                                            ?>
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
    <div id="view_result_modal" class="modal fade">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header justify-content-between">
                    <h5 class="modal-title fw-bold">Lab Result Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x-filled"></i>
                    </button>
                </div>
                <div class="modal-body">

                    <!-- Header Info -->
<div class="row g-3 mb-4 pb-3 border-bottom">
    <div class="col-sm-6">
        <div class="d-flex align-items-center gap-2">
            <span class="avatar avatar-sm bg-primary rounded-circle text-white fw-bold" id="modal_doctor_avatar"></span>
            <div>
                <h6 class="mb-0 fw-semibold" id="modal_doctor"></h6>
                <small class="text-muted" id="modal_department"></small>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="bg-light rounded p-3">
            <p class="mb-1 d-flex justify-content-between">
                <span class="text-muted">Test</span>
                <span class="fw-medium" id="modal_test"></span>
            </p>
            <p class="mb-1 d-flex justify-content-between">
                <span class="text-muted">Requested</span>
                <span id="modal_requested_date"></span>
            </p>
            <p class="mb-0 d-flex justify-content-between">
                <span class="text-muted">Completed</span>
                <span class="text-success fw-medium" id="modal_completed_date"></span>
            </p>
        </div>
    </div>
</div>

                    <!-- Patient Info -->
                    <h6 class="mb-2">Patient Details</h6>
                    <div class="mb-4 bg-light rounded p-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <h6 class="fs-14 fw-medium mb-0" id="modal_patient_name"></h6>
                        <small class="text-muted" id="modal_uin"></small>
                    </div>

                    <!-- Result Notes -->
                    <div id="modal_note_section" class="mb-4" style="display:none;">
                        <h6 class="mb-2">Result Notes</h6>
                        <div class="bg-light rounded p-3">
                            <p class="mb-0" id="modal_note"></p>
                        </div>
                    </div>

                    <!-- Result File -->
<div id="modal_file_section" class="mb-3" style="display:none;">
    <h6 class="mb-2">Result Document</h6>
    
    <!-- Image Preview (shown if file is an image) -->
    <div id="modal_image_preview" class="mb-3 text-center" style="display:none;">
        <img id="modal_preview_img" src="" alt="Lab Result" 
             class="img-fluid rounded border" 
             style="max-height: 400px; cursor: pointer;"
             onclick="window.open(this.src, '_blank')">
        <small class="text-muted d-block mt-1">Click image to open full size</small>
    </div>

    <!-- File download row -->
    <div class="d-flex align-items-center gap-3 p-3 border rounded bg-light">
        <i id="modal_file_icon" class="ti ti-file-description fs-24 text-primary"></i>
        <div class="flex-grow-1">
            <p class="mb-1 fw-medium" id="modal_filename"></p>
            <small class="text-muted">Click to open the uploaded result file</small>
        </div>
        <a href="#" id="modal_file_link" target="_blank" class="btn btn-primary btn-sm">
            <i class="ti ti-external-link me-1"></i>Open File
        </a>
    </div>
</div>

                    <!-- No file message -->
                    <div id="modal_no_file" class="text-center text-muted py-3" style="display:none;">
                        <i class="ti ti-file-off fs-24 mb-2 d-block"></i>
                        No result file uploaded yet.
                    </div>

                </div>
                <div class="modal-footer">
                    <span class="badge badge-soft-success me-auto">
                        <i class="ti ti-check me-1"></i>Received
                    </span>
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal">Close</button>
                </div>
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
$(document).ready(function(){

    $(document).on('click', '.view-lab-result', function(e){
        e.preventDefault();

        var name      = $(this).data('name');
        var test      = $(this).data('test');
        var doctor    = $(this).data('doctor');
        var dept      = $(this).data('department');
        var date      = $(this).data('date');
        var completed = $(this).data('completed');
        var note      = $(this).data('note');
        var file      = $(this).data('file');
        var uin       = $(this).data('uin');

        // Populate fields
        $('#modal_patient_name').text(name);
        $('#modal_uin').text('UIN: ' + uin);
        $('#modal_test').text(test);
        $('#modal_doctor').text(doctor);
        $('#modal_department').text(dept);
        $('#modal_requested_date').text(date);
        $('#modal_completed_date').text(completed);
        $('#modal_doctor_avatar').text(doctor.charAt(0).toUpperCase());

        // Notes
        if(note && note.trim() !== ''){
            $('#modal_note').text(note);
            $('#modal_note_section').show();
        } else {
            $('#modal_note_section').hide();
        }

        // File
        if(file && file.trim() !== ''){
            var fileUrl = file;
            var ext = file.split('.').pop().toLowerCase();
            var imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];

            $('#modal_file_link').attr('href', fileUrl);
            $('#modal_filename').text(file.split('/').pop());

            if(imageExts.includes(ext)){
                $('#modal_preview_img').attr('src', fileUrl);
                $('#modal_image_preview').show();
                $('#modal_file_icon').removeClass().addClass('ti ti-photo fs-24 text-success');
            } else {
                $('#modal_image_preview').hide();
                $('#modal_file_icon').removeClass().addClass('ti ti-file-description fs-24 text-primary');
            }

            $('#modal_file_section').show();
            $('#modal_no_file').hide();
        } else {
            $('#modal_file_section').hide();
            $('#modal_no_file').show();
        }

        $('#view_result_modal').modal('show');
    });

});

 $('#modal_doctor_avatar').text(doctor.charAt(0).toUpperCase());

</script>  
</body>

</html>