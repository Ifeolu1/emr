<?php
include('session_check.php');
include('db_conn.php');
$uin = isset($_GET['uin']) ? mysqli_real_escape_string($conn, $_GET['uin']) : '';

// Fetch patient basic info
$patient_result = mysqli_query($conn, "SELECT * FROM patientemr WHERE uin = '$uin' LIMIT 1");
$patient        = mysqli_fetch_assoc($patient_result);

// Fetch all prescriptions for this patient, newest first
$rx_result = mysqli_query($conn, "SELECT * FROM prescriptionemr WHERE uin = '$uin' ORDER BY date DESC");
$rx_count  = mysqli_num_rows($rx_result);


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
    <title>Patient Prescription</title>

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
                    <h1 class="page-title">Patient Prescription</h1>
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
                                <h3 class="card-title">Total Prescriptions</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                    <th>ID</th>
                                    <th>Date</th>
                                    <th>Drug Name</th>
                                    <th>Dosage</th>
                                    <th>Duration</th>
                                    <th>Frequency</th>
                                    <th>Timing</th>
                                    <th>Prescribed By</th>
                                    <th>Complaint</th>
                                    <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                             <?php
                            if($rx_count > 0):
                                $i = 1;
                                while($row = mysqli_fetch_assoc($rx_result)):
                                    $drug = !empty($row['med_name']) && strtolower($row['med_name']) != 'no'
                                            ? $row['med_name'] : '<span class="text-muted fst-italic">N/A</span>';
                            ?>
                                                    <tr>
                                                        <td><?php echo $i++; ?></td>
                                                        <td><?php echo date('jS M Y', strtotime($row['date'])); ?></td>
                                    <td>
                                        <h6 class="fs-14 mb-0 fw-medium">
                                            <?php echo !empty($row['med_name']) && strtolower($row['med_name']) != 'no'
                                                ? htmlspecialchars($row['med_name'])
                                                : '<span class="text-muted fst-italic">N/A</span>'; ?>
                                        </h6>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['dosage']); ?> tab(s)</td>
                                    <td><?php echo htmlspecialchars($row['duration']); ?> day(s)</td>
                                    <td>
                                        <span class="badge badge-soft-info"><?php echo htmlspecialchars($row['frequency']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['timing']); ?></td>
                                    <td>
                                        <h6 class="fs-14 mb-0 fw-medium"><?php echo htmlspecialchars($row['doctor']); ?></h6>
                                        <small class="text-muted"><?php echo htmlspecialchars($row['department']); ?></small>
                                    </td>
                                    <td>
                                        <?php echo !empty($row['complaint'])
                                            ? htmlspecialchars($row['complaint'])
                                            : '<span class="text-muted fst-italic">—</span>'; ?>
                                    </td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-2"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
    <a class="dropdown-item d-flex align-items-center view-rx-btn"
                                                   data-id="<?php echo $row['id']; ?>"
                                                   data-date="<?php echo date('jS M Y', strtotime($row['date'])); ?>"
                                                   data-drug="<?php echo htmlspecialchars($row['med_name']); ?>"
                                                   data-dosage="<?php echo htmlspecialchars($row['dosage']); ?>"
                                                   data-duration="<?php echo htmlspecialchars($row['duration']); ?>"
                                                   data-frequency="<?php echo htmlspecialchars($row['frequency']); ?>"
                                                   data-timing="<?php echo htmlspecialchars($row['timing']); ?>"
                                                   data-empty_stomach="<?php echo htmlspecialchars($row['empty_stomach']); ?>"
                                                   data-instruction="<?php echo htmlspecialchars($row['instruction']); ?>"
                                                   data-doctor="<?php echo htmlspecialchars($row['doctor']); ?>"
                                                   data-department="<?php echo htmlspecialchars($row['department']); ?>"
                                                   data-complaint="<?php echo htmlspecialchars($row['complaint']); ?>"
                                                   data-assessment="<?php echo htmlspecialchars($row['assessment']); ?>"
                                                   data-advice="<?php echo htmlspecialchars($row['advice']); ?>"
                                                   data-followup="<?php echo htmlspecialchars($row['follow_up']); ?>"
                                                   data-visitid="<?php echo htmlspecialchars($row['visit_id']); ?>">
     <i class="fa fa-eye me-2"></i> View Details
               </a>
                                                                 <a class="dropdown-item text-danger" href="delete-pres.php?id=<?php echo $row['id']; ?>"
                                                                        onclick="return confirm('Are you sure you want to DELETE this prescription record?')">
                                                                        <i class="fa fa-trash me-2"></i> Delete
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                            <?php
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-4">
                                        No prescriptions found for this patient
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

     <!-- View Prescription Modal -->
<div id="view_modal" class="modal fade">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header justify-content-between">
                <h5 class="modal-title fw-bold">Prescription Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x-filled"></i>
                </button>
            </div>
            <div class="modal-body">

                <!-- Header row: hospital + doctor -->
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
                    <div>
                        <h6 class="mb-1 fw-bold">IFE Medical Center</h6>
                        <p class="mb-0 fs-13 text-muted" id="rx_doctor"></p>
                        <p class="mb-0 fs-13 text-muted" id="rx_department"></p>
                    </div>
                    <div class="text-lg-end">
                        <p class="mb-1 fs-13"><span class="text-dark fw-medium">Visit ID: </span><span id="rx_visitid"></span></p>
                        <p class="mb-1 fs-13"><span class="text-dark fw-medium">Date: </span><span id="rx_date"></span></p>
                        <p class="mb-0 fs-13"><span class="text-dark fw-medium">Follow-up: </span><span id="rx_followup"></span></p>
                    </div>
                </div>

                <!-- Patient strip -->
                <?php if($patient): ?>
                <div class="bg-light rounded p-2 d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                    <h6 class="fs-14 fw-semibold mb-0"><?php echo htmlspecialchars($patient['fullname']); ?></h6>
                    <div class="d-flex align-items-center gap-3 fs-13">
                        <span>Age: <?php echo $patient['age']; ?></span>
                        <span><?php echo $patient['gender']; ?></span>
                        <span>Blood: <?php echo $patient['bg']; ?></span>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Complaint & Assessment -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <p class="mb-1 text-muted fs-12 fw-semibold text-uppercase">Complaint</p>
                        <div class="bg-light rounded p-2">
                            <p class="mb-0 fs-14" id="rx_complaint"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted fs-12 fw-semibold text-uppercase">Assessment</p>
                        <div class="bg-light rounded p-2">
                            <p class="mb-0 fs-14" id="rx_assessment"></p>
                        </div>
                    </div>
                </div>

                <!-- Drug Details -->
                <h6 class="fw-semibold mb-3">Prescription</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-sm mb-0 border rounded">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-white">Drug Name</th>
                                <th class="text-white">Dosage</th>
                                <th class="text-white">Duration</th>
                                <th class="text-white">Frequency</th>
                                <th class="text-white">Timing</th>
                                <th class="text-white">Empty Stomach</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-medium" id="rx_drug"></td>
                                <td id="rx_dosage"></td>
                                <td id="rx_duration"></td>
                                <td id="rx_frequency"></td>
                                <td id="rx_timing"></td>
                                <td id="rx_empty_stomach"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Advice & Instructions -->
                <div class="row g-3">
                    <div class="col-md-6" id="rx_advice_section">
                        <p class="mb-1 text-muted fs-12 fw-semibold text-uppercase">Advice</p>
                        <div class="bg-light rounded p-2">
                            <p class="mb-0 fs-14" id="rx_advice"></p>
                        </div>
                    </div>
                    <div class="col-md-6" id="rx_instruction_section">
                        <p class="mb-1 text-muted fs-12 fw-semibold text-uppercase">Instructions</p>
                        <div class="bg-light rounded p-2">
                            <p class="mb-0 fs-14" id="rx_instruction"></p>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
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
// View prescription details
$(document).on('click', '.view-rx-btn', function(){
    var d = $(this).data();

    $('#rx_date').text(d.date);
    $('#rx_visitid').text(d.visitid);
    $('#rx_doctor').text(d.doctor);
    $('#rx_department').text(d.department);
    $('#rx_followup').text(d.followup || 'N/A');
    $('#rx_complaint').text(d.complaint || 'Not specified');
    $('#rx_assessment').text(d.assessment || 'N/A');
    $('#rx_drug').text(d.drug || 'N/A');
    $('#rx_dosage').text(d.dosage ? d.dosage + ' tab(s)' : 'N/A');
    $('#rx_duration').text(d.duration ? d.duration + ' day(s)' : 'N/A');
    $('#rx_frequency').text(d.frequency || 'N/A');
    $('#rx_timing').text(d.timing || 'N/A');
    $('#rx_empty_stomach').text(d.empty_stomach || 'N/A');

    // Advice
    if(d.advice && d.advice.trim() !== ''){
        $('#rx_advice').text(d.advice);
        $('#rx_advice_section').show();
    } else {
        $('#rx_advice_section').hide();
    }

    // Instructions
    if(d.instruction && d.instruction.trim() !== ''){
        $('#rx_instruction').text(d.instruction);
        $('#rx_instruction_section').show();
    } else {
        $('#rx_instruction_section').hide();
    }

    $('#view_modal').modal('show');
});
</script>  
</body>

</html>