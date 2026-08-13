<?php
include('session_check.php');
include('db_conn.php');
$uin = isset($_GET['uin']) ? mysqli_real_escape_string($conn, $_GET['uin']) : '';

// Fetch patient basic info
$patient_result = mysqli_query($conn, "SELECT * FROM patientemr WHERE uin = '$uin' LIMIT 1");
$patient        = mysqli_fetch_assoc($patient_result);

// Fetch distinct visits grouped by visit_id (one row per visit, latest per group)
// We grab all columns we need; complaint/assessment/instruction are same per visit_id
$sql = "SELECT visit_id, `date`, doctor, department, complaint, assessment, advice, instruction, follow_up
        FROM prescriptionemr
        WHERE uin = '$uin'
        GROUP BY visit_id
        ORDER BY date DESC";
$result = mysqli_query($conn, $sql);
$count  = mysqli_num_rows($result);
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
    <title>Patient Medical History</title>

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
                    <h1 class="page-title">Patient Medical History</h1>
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
                                <h3 class="card-title">Medical History</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                    <th>ID</th>
                                    <th>Illness Name (Complaint)</th>
                                    <th>Doctor</th>
                                    <th>Department</th>
                                    <th>Follow-up Date</th>
                                    <th>Illness Date</th>
                                    <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                             <?php
                            if($count > 0):
                                $i = 1;
                                while($row = mysqli_fetch_assoc($result)):
                                    $complaint   = !empty($row['complaint']) ? $row['complaint'] : '<span class="text-muted fst-italic">Not specified</span>';
                                    $assessment  = htmlspecialchars($row['assessment']);
                                    $instruction = htmlspecialchars($row['instruction']);
                                    $advice      = htmlspecialchars($row['advice']);
                                    $follow_up   = !empty($row['follow_up']) ? date('jS M Y', strtotime($row['follow_up'])) : 'N/A';
                                    $ill_date    = date('jS M Y', strtotime($row['date']));
                                    // How long ago
                                    $now  = new DateTime();
$then = new DateTime($row['date']);
$diff = $now->diff($then);
if($diff->y > 0)      $ago = $diff->y . 'yr' . ($diff->y > 1 ? 's' : '') . ' ago';
elseif($diff->m > 0)  $ago = $diff->m . 'mo ago';
else                  $ago = $diff->d . 'd ago';                 $ago = $diff->d . 'd ago';
                            ?>
                                                    <tr>
                                                        <td><?php echo $i++; ?></td>
                                                        <td>
                                        <?php if(!empty($row['complaint'])): ?>
                                            <h6 class="fs-14 mb-0 fw-medium"><?php echo htmlspecialchars($row['complaint']); ?></h6>
                                        <?php else: ?>
                                            <span class="text-muted fst-italic fs-13">Not specified</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['doctor']); ?></td>
                                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                                    <td><?php echo $follow_up; ?></td>
                                    <td>
                                        <?php echo $ill_date; ?>
                                        <br><small class="text-muted"><?php echo $ago; ?></small>
                                    </td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-2"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
    <a  class="dropdown-item d-flex align-items-center view-history-btn"
                                                   data-complaint="<?php echo htmlspecialchars($row['complaint']); ?>"
                                                   data-date="<?php echo $ill_date; ?>"
                                                   data-ago="<?php echo $ago; ?>"
                                                   data-doctor="<?php echo htmlspecialchars($row['doctor']); ?>"
                                                   data-department="<?php echo htmlspecialchars($row['department']); ?>"
                                                   data-assessment="<?php echo htmlspecialchars($row['assessment']); ?>"
                                                   data-advice="<?php echo htmlspecialchars($row['advice']); ?>"
                                                   data-instruction="<?php echo htmlspecialchars($row['instruction']); ?>"
                                                   data-followup="<?php echo $follow_up; ?>">

     <i class="fa fa-eye me-2"></i> View Details
               </a>
                                                                 <a class="dropdown-item text-danger" href="delete-meh.php?visit_id=<?php echo htmlspecialchars($row['visit_id']); ?>"
                                                                        onclick="return confirm('Are you sure you want to DELETE this medical history record?')">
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
                                    <td colspan="7" class="text-center text-muted py-4">No medical history found for this patient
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

     <!-- View Details Modal -->
<div id="view_modal" class="modal fade">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header justify-content-between">
                <h5 class="modal-title text-truncate">Medical History Details</h5>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x-filled"></i>
                </button>
            </div>
            <div class="modal-body">

                <!-- Illness Header -->
                <div class="d-flex align-items-center mb-4">
                    <div class="avatar flex-shrink-0 bg-primary rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-history fs-16 text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="fw-semibold fs-14 mb-1" id="modal_complaint">—</h6>
                        <p class="fs-13 text-muted mb-0" id="modal_date_ago"></p>
                    </div>
                </div>

                <!-- Doctor & Dept -->
                <div class="row mb-3">
                    <div class="col-6">
                        <p class="mb-1 text-muted fs-12">Doctor</p>
                        <h6 class="fs-14 mb-0 fw-medium" id="modal_doctor"></h6>
                    </div>
                    <div class="col-6">
                        <p class="mb-1 text-muted fs-12">Department</p>
                        <h6 class="fs-14 mb-0 fw-medium" id="modal_department"></h6>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-6">
                        <p class="mb-1 text-muted fs-12">Visit Date</p>
                        <h6 class="fs-14 mb-0 fw-medium" id="modal_date"></h6>
                    </div>
                    <div class="col-6">
                        <p class="mb-1 text-muted fs-12">Follow-up Date</p>
                        <h6 class="fs-14 mb-0 fw-medium" id="modal_followup"></h6>
                    </div>
                </div>

                <!-- Assessment -->
                <div class="mb-3">
                    <h6 class="fw-semibold mb-2">Assessment</h6>
                    <div class="bg-light rounded p-3">
                        <p class="mb-0 text-dark" id="modal_assessment"></p>
                    </div>
                </div>

                <!-- Advice -->
                <div class="mb-3" id="modal_advice_section">
                    <h6 class="fw-semibold mb-2">Advice</h6>
                    <div class="bg-light rounded p-3">
                        <p class="mb-0 text-dark" id="modal_advice"></p>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="mb-0" id="modal_instruction_section">
                    <h6 class="fw-semibold mb-2">Instructions</h6>
                    <div class="bg-light rounded p-3">
                        <p class="mb-0 text-dark" id="modal_instruction"></p>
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
// View details
$(document).on('click', '.view-history-btn', function(){
    var complaint   = $(this).data('complaint');
    var date        = $(this).data('date');
    var ago         = $(this).data('ago');
    var doctor      = $(this).data('doctor');
    var department  = $(this).data('department');
    var assessment  = $(this).data('assessment');
    var advice      = $(this).data('advice');
    var instruction = $(this).data('instruction');
    var followup    = $(this).data('followup');

    $('#modal_complaint').text(complaint || 'Not specified');
    $('#modal_date_ago').text(date + ' (' + ago + ')');
    $('#modal_date').text(date);
    $('#modal_followup').text(followup);
    $('#modal_doctor').text(doctor);
    $('#modal_department').text(department);
    $('#modal_assessment').text(assessment || 'N/A');

    if(advice && advice.trim() !== ''){
        $('#modal_advice').text(advice);
        $('#modal_advice_section').show();
    } else {
        $('#modal_advice_section').hide();
    }

    if(instruction && instruction.trim() !== ''){
        $('#modal_instruction').text(instruction);
        $('#modal_instruction_section').show();
    } else {
        $('#modal_instruction_section').hide();
    }

    $('#view_modal').modal('show');
});

</script>  
</body>

</html>