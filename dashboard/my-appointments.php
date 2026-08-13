<?php
include('staffsession_check.php');
include('db_conn.php');
$doc_name = mysqli_real_escape_string($conn, $session_fullname);
$result   = mysqli_query($conn, "SELECT * FROM appemr WHERE sed='$doc_name' ORDER BY id DESC");
$total    = mysqli_num_rows($result);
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
    <title>My Appointments</title>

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
    include("docmenu.php");
    ?>

    <!--app-content open-->
    <div class="main-content app-content mt-0">
        <div class="side-app">

            <!-- CONTAINER -->
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">My Appointments</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">My Appointments</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="docdash.php" style="color:#077CC0">Go Back</a></li>
                        </ol>
                    </div>

                </div>
                <!-- PAGE-HEADER END -->
                <!-- ROW -->

                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">My Appointments <span class="badge bg-danger ms-2"><?php echo $total; ?></span></h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">Patient Name</th>
                                                <th class="border-bottom-0">Gender</th>
                                                <th class="border-bottom-0">Mode</th>
                                                <th class="border-bottom-0">Date</th>
                                                <th class="border-bottom-0">Reason</th>
                                                <th class="border-bottom-0">Status</th>
                                                <th class="border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
            if($total > 0):
                $i = 1;
                mysqli_data_seek($result, 0);
                while($ap = mysqli_fetch_assoc($result)):
                    // Get doctor details
                    $doctor_name = $ap['sed'];
                    $doc_sql = "SELECT * FROM staffemr WHERE fullname='" . mysqli_real_escape_string($conn, $doctor_name) . "'";
                    $doc_result = mysqli_query($conn, $doc_sql);
                    $doc_row = mysqli_fetch_array($doc_result);

                    $pp = mysqli_fetch_assoc(mysqli_query($conn,
                            "SELECT * FROM patientemr WHERE uin='" . mysqli_real_escape_string($conn, $ap['uin']) . "'"));

                    $as = $ap['status']; // raw status, e.g. 'Upcoming', 'Completed', 'Cancelled'
                    $ab = $as=='Completed' ? 'bg-success' : ($as=='Cancelled' ? 'bg-danger' : 'bg-warning');

                    // Safe fallbacks when patient record is missing
                    $patient_img   = ($pp && !empty($pp['passport'])) ? 'passport/' . $pp['passport'] : '';
                    $patient_gender = $pp ? $pp['gender'] : 'N/A';
                    $patient_uin_link = $pp ? $pp['uin'] : $ap['uin'];
            ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?php if(!empty($patient_img)): ?>
                            <img src="<?php echo htmlspecialchars($patient_img); ?>"
                                 class="rounded" width="32" height="32" style="object-fit:cover;">
                            <?php else: ?>
                            <span class="avatar avatar-xs bg-primary rounded text-white fw-bold">
                                <?php echo strtoupper(substr($ap['fullname'],0,1)); ?>
                            </span>
                            <?php endif; ?>
                            <div>
                                <h6 class="fs-14 mb-0 fw-medium"><?php echo htmlspecialchars($ap['fullname']); ?></h6>
                                <small class="text-muted"><?php echo htmlspecialchars($ap['uin']); ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($patient_gender); ?></td>
                    <td><?php echo htmlspecialchars($ap['pmoc']); ?></td>
                    <td><?php echo date('jS M Y', strtotime($ap['appdate'])); ?></td>
                    <td><?php echo htmlspecialchars($ap['reason']); ?></td>
                    <td><span class="badge <?php echo $ab; ?>"><?php echo htmlspecialchars($as); ?></span></td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fe fe-calendar me-2"></i> Action
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="patient-details.php?uin=<?php echo htmlspecialchars($ap['uin']); ?>">
                                    <i class="fa fa-user me-1"></i> Patient
                                </a>

                                <?php if($as == 'Upcoming'): ?>
                                <a href="appointment-consultation.php?id=<?php echo $ap['id']; ?>&uin=<?php echo htmlspecialchars($ap['uin']); ?>"
                                   class="dropdown-item d-flex align-items-center">
                                   <i class="fe fe-activity me-1"></i>Start Consultation
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php
                endwhile;
            else:
            ?>
            <tr><td colspan="8" class="text-center text-muted py-4">No appointments found</td></tr>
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

    
    <!-- Start view Modal -->
<div id="view_modal" class="modal fade">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header justify-content-between">
                <h5 class="modal-title text-truncate">Appointment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <!-- Patient Info -->
                <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <img id="view_patient_img" src="" class="rounded" alt="patient" style="width:50px;height:50px;object-fit:cover;">
                        </div>
                        <div>
                            <h6 class="fw-semibold fs-14 mb-1" id="view_fullname"></h6>
                            <p class="fs-13 mb-0 text-muted" id="view_uin"></p>
                        </div>
                    </div>
                    <span class="badge" id="view_status_badge"></span>
                </div>

                <!-- Doctor Info -->
                <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                    <div class="avatar me-3">
                        <img id="view_doctor_img" src="" class="rounded" alt="doctor" style="width:50px;height:50px;object-fit:cover;">
                    </div>
                    <div>
                        <p class="fs-12 mb-0 text-muted">Consulting Doctor</p>
                        <h6 class="fw-semibold fs-14 mb-0" id="view_doctor_name"></h6>
                        <p class="fs-13 mb-0 text-muted" id="view_doctor_specialization"></p>
                    </div>
                </div>

                <!-- Appointment Details -->
                <div class="row row-gap-3 mb-3">
                    <div class="col-sm-6">
                        <h6 class="fs-14 fw-semibold mb-1">Appointment Date</h6>
                        <p class="fs-13 mb-0 text-dark" id="view_date"></p>
                    </div>
                    <div class="col-sm-6">
                        <h6 class="fs-14 fw-semibold mb-1">Consultation Mode</h6>
                        <p class="fs-13 mb-0 text-dark" id="view_mode"></p>
                    </div>
                </div>

                <!-- Reason -->
                <div class="mb-3">
                    <h6 class="fs-14 fw-semibold mb-1">Reason</h6>
                    <p class="fs-13 mb-0 text-dark" id="view_reason"></p>
                </div>

                <!-- Notes -->
                <div class="p-3 bg-light rounded">
                    <h6 class="fs-14 fw-semibold mb-1">Notes</h6>
                    <p class="fs-13 mb-0" id="view_note"></p>
                </div>

            </div>
            <div class="modal-footer d-flex align-items-center gap-1">
                <button type="button" class="btn btn-white" data-bs-dismiss="modal">Close</button>
                <!-- Only shows when Upcoming -->
                <a href="#" id="view_consult_btn" class="btn btn-primary" style="display:none;">Start Consultation</a>
            </div>
        </div>
    </div>
</div>
<!-- End view Modal -->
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
    // Show Start Consultation only if Upcoming
    if(status == 'Upcoming'){
        $('#view_consult_btn').show().attr('href', 'appointment-consultation.php?id=' + appt_id + '&uin=' + uin);
    } else {
        $('#view_consult_btn').hide();
    }
</script>
    
</body>

</html>