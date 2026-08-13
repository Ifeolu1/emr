<?php
ob_start(); // start output buffering FIRST
include('session_check.php');
include('db_conn.php');

$id = isset($_GET['uin']) ? $_GET['uin'] : '';

if(empty($id)){
    header('Location: vap.php');
    exit;
}

$sql = "SELECT * FROM patientemr WHERE uin='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);

if(!$row){
    header('Location: vap.php');
    exit;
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
    <title>Patient Details Visit History</title>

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
                    <h1 class="page-title">Patient Details Visit History</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Patient Details</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="vap.php" style="color:#077CC0">Go Back</a></li>
                        </ol>
                    </div>

                </div>
                <!-- PAGE-HEADER END -->

                <!-- tabs start -->
<ul class="nav mb-4 d-flex align-items-center flex-wrap gap-2" style="border-bottom: 2px solid #e9ecef; padding-bottom: 16px;">
    <li class="nav-item">
        <a href="patprofiledetail.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Profile
        </a>
    </li>
    <li class="nav-item">
        <a href="pat-detail-app.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Appointments
        </a>
    </li>
    <li class="nav-item">
        <a href="pat-detail-vitalsigns.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Vitals
        </a>
    </li>
    <li class="nav-item">
        <a href="patient-details-visit-history.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Visit History
        </a>
    </li>
    <li class="nav-item">
        <a href="patient-details-lab-results.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Lab Results
        </a>
    </li>
    <li class="nav-item">
        <a href="patient-details-prescription.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Prescription
        </a>
    </li>
    <li class="nav-item">
        <a href="patient-details-medical-history.php?uin=<?php echo $row['uin'];?>" 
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
                                <h3 class="card-title">Patient Details Visit History</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">VISIT ID</th>
                                                <th class="border-bottom-0">PATIENT NAME</th>
                                                <th class="border-bottom-0">DEPARTMENT</th>
                                                <th class="border-bottom-0">DOCTOR NAME</th>
                                                <th class="border-bottom-0">VISIT DATE</th>
                                                <th class="border-bottom-0">STATUS</th>
                                                <th class="border-bottom-0">ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                            $sort  = isset($_GET['sort']) && $_GET['sort'] == 'asc' ? 'ASC' : 'DESC';
                            $v_sql = "SELECT * FROM visitemr WHERE uin='$id' ORDER BY id $sort";
                            $v_res = mysqli_query($conn, $v_sql);

                            if(mysqli_num_rows($v_res) > 0){
                                $count = 1;
                                while($vr = mysqli_fetch_array($v_res)){

                                    // Get doctor details
                                    $dr_sql = "SELECT * FROM staffemr WHERE fullname='" . mysqli_real_escape_string($conn, $vr['doctor']) . "'";
                                    $dr_res = mysqli_query($conn, $dr_sql);
                                    $dr     = mysqli_fetch_array($dr_res);

                                    // Get prescription for this visit
                                    $pr_sql = "SELECT * FROM prescriptionemr WHERE visit_id='" . mysqli_real_escape_string($conn, $vr['id']) . "' ORDER BY id DESC";
                                    $pr_res = mysqli_query($conn, $pr_sql);
                                    $pr     = mysqli_fetch_array($pr_res); 

                                    $status = $vr['status'];
                                    if($status == 'Completed')      $bc = 'bg-success';
elseif($status == 'Inprogress') $bc = 'bg-info';
else                             $bc = 'bg-warning';
                            ?>
                                                    <tr>
                                                        <td><?php echo $count++; ?></td>
                                                        <td><span><?php echo htmlspecialchars($vr['visit_id']); ?></span></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="patprofiledetail.php?uin=<?php echo $vr['uin']; ?>" class="avatar avatar-xs me-2">
                                                        <img src="passport/<?php echo $row ? htmlspecialchars($row['passport']) : ''; ?>"
    alt="patient" class="rounded" style="width:32px;height:32px;object-fit:cover;border-radius:50%;">
                                                    </a>
                                                    <h6 class="fs-14 mb-0 fw-medium">
                                                        <a href="patprofiledetail.php?uin=<?php echo $vr['uin']; ?>"><?php echo htmlspecialchars($vr['fullname']); ?></a>
                                                    </h6>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($vr['department']); ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if($dr){ ?>
                                                    <a href="vas.php?uin=<?php echo $dr['uin']; ?>" class="avatar avatar-xs me-2">
                                                        <img src="passport/<?php echo $dr ? htmlspecialchars($dr['passport']) : ''; ?>"
                                                            alt="doctor" class="rounded" style="width:32px;height:32px;object-fit:cover;border-radius:50%;">
                                                    </a>
                                                    <?php } ?>
                                                    <h6 class="fs-14 mb-0 fw-medium"><?php echo htmlspecialchars($vr['doctor']); ?></h6>
                                                </div>
                                            </td>
                                            <td><?php echo date('jS-M-Y', strtotime($vr['date'])); ?></td>
                                            <td><span class="badge <?php echo $bc; ?>"><?php echo $status; ?></span></td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-2"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <a href="javascript:void(0);"
                                               class="dropdown-item d-flex align-items-center view-visit-btn"
                                               data-bs-toggle="modal"
                                               data-bs-target="#view_modal"
                                               data-visit-id="<?php echo $vr['id']; ?>"
                                               data-visit-ref="<?php echo $vr['visit_id']; ?>"
                                               data-fullname="<?php echo htmlspecialchars($vr['fullname']); ?>"
                                               data-doctor="<?php echo $vr['doctor']; ?>"
                                               data-department="<?php echo $vr['department']; ?>"
                                               data-date="<?php echo date('jS M, Y', strtotime($vr['date'])); ?>"
                                               data-reason="<?php echo $vr['reason']; ?>"
                                               data-status="<?php echo $status; ?>">
                                               <i class="ti ti-eye me-1"></i>View Past History
                                            </a>
                                           <a href="#" class="dropdown-item edit-visit-btn"
            data-bs-toggle="modal"
            data-bs-target="#edit_visit"
            data-visit-id="<?php echo $vr['id']; ?>"
            data-fullname="<?php echo htmlspecialchars($vr['fullname']); ?>"
            data-doctor="<?php echo htmlspecialchars($vr['doctor']); ?>"
            data-department="<?php echo htmlspecialchars($vr['department']); ?>"
            data-date="<?php echo $vr['date']; ?>"
            data-reason="<?php echo htmlspecialchars($vr['reason']); ?>">
            <i class="fa fa-edit me-1"></i> Edit
        </a>                                                         <a href="pat-delete-visit.php?id=<?php echo $vr['id']; ?>&uin=<?php echo $vr['uin']; ?>"
    class="dropdown-item"
    onclick="return confirm('Are you sure to DELETE this Visit?')">
    <i class="fa fa-trash me-1"></i> Delete
</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            } else {
                                echo '<tr><td colspan="7" class="text-center text-muted py-3">No visit history found for this patient.</td></tr>';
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

    <!-- View Modal -->
<div id="view_modal" class="modal fade">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header justify-content-between">
                <h5 class="modal-title text-truncate">Visit History Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <!-- Visit Summary -->
                <div class="bg-light rounded p-3 mb-4">
                    <div class="row row-gap-2">
                        <div class="col-sm-4">
                            <h6 class="fs-14 fw-semibold mb-1">Visit ID</h6>
                            <p class="fs-13 mb-0" id="vm_visit_ref"></p>
                        </div>
                        <div class="col-sm-4">
                            <h6 class="fs-14 fw-semibold mb-1">Patient</h6>
                            <p class="fs-13 mb-0" id="vm_fullname"></p>
                        </div>
                        <div class="col-sm-4">
                            <h6 class="fs-14 fw-semibold mb-1">Doctor</h6>
                            <p class="fs-13 mb-0" id="vm_doctor"></p>
                        </div>
                        <div class="col-sm-4">
                            <h6 class="fs-14 fw-semibold mb-1">Department</h6>
                            <p class="fs-13 mb-0" id="vm_department"></p>
                        </div>
                        <div class="col-sm-4">
                            <h6 class="fs-14 fw-semibold mb-1">Visit Date</h6>
                            <p class="fs-13 mb-0" id="vm_date"></p>
                        </div>
                        <div class="col-sm-4">
                            <h6 class="fs-14 fw-semibold mb-1">Status</h6>
                            <span class="badge" id="vm_status"></span>
                        </div>
                    </div>
                </div>

                <h6 class="fw-semibold mb-2">Reason for Visit</h6>
                <p class="mb-4" id="vm_reason"></p>

                <!-- Prescriptions from this visit -->
                <h6 class="fw-semibold mb-3">Prescription & Consultation</h6>
                <div id="vm_prescriptions">
                    <p class="text-muted">Loading...</p>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

   <!-- ===================== EDIT VISIT MODAL ===================== -->
<div id="edit_visit" class="modal fade">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="text-dark modal-title fw-bold">Edit Visit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="patient-details-visit-history.php" method="post">
                <input type="hidden" name="visit_db_id" id="edit_visit_id">
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Patient Name</label>
                                <input type="text" class="form-control" id="edit_fullname" readonly>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Select Department</label>
                                <!-- FIX 5: Query corrected — was selecting 'specializa' but echoing 'role'. Now uses `role` consistently -->
                                <select class="form-control" name="department" id="edit_department">
                                    <option value="">Select</option>
                                    <?php
                                    $dept_sql2    = "SELECT DISTINCT `role` FROM staffemr ORDER BY `role` ASC";
                                    $dept_result2 = mysqli_query($conn, $dept_sql2);
                                    while($d2 = mysqli_fetch_assoc($dept_result2)){
                                        echo '<option value="' . htmlspecialchars($d2['role']) . '">' . htmlspecialchars($d2['role']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Select Doctor</label>
                                <select class="form-control" name="doctor" id="edit_doctor">
                                    <option value="">Select Department First</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Date of Visit</label>
                                <input type="date" class="form-control" name="date" id="edit_date">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Reason</label>
                                <input class="form-control" type="text" name="reason" id="edit_reason">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex align-items-center gap-1">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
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
// LOAD DOCTORS BY DEPARTMENT (Add Visit modal)
$('#add_department').on('change', function () {
    const department = $(this).val();
    const doctorDropdown = $('#add_doctor');
    doctorDropdown.html('<option disabled selected value="">Select Doctor</option>');
    if (department) {
        $.ajax({
            url: 'get_doctors_by_dept.php',
            type: 'POST',
            data: { department: department },
            success: function (response) {
                doctorDropdown.html(response);
            },
            error: function () {
                alert('Failed to load doctors. Please try again.');
            }
        });
    }
});

// LOAD DOCTORS BY DEPARTMENT (Edit Visit modal)
$('#edit_department').on('change', function () {
    const department = $(this).val();
    const doctorDropdown = $('#edit_doctor');
    const currentDoctor = $('#edit_doctor').data('current');

    doctorDropdown.html('<option value="">Loading...</option>');

    if (department) {
        $.ajax({
            url: 'get_doctors_by_dept.php',
            type: 'POST',
            data: { department: department },
            success: function (response) {
                doctorDropdown.html(response);
                // Only set the current doctor if this was triggered by the edit button (not manual change)
                if (currentDoctor) {
                    doctorDropdown.val(currentDoctor);
                    $('#edit_doctor').data('current', ''); // clear after use
                }
            },
            error: function () {
                alert('Failed to load doctors.');
            }
        });
    } else {
        doctorDropdown.html('<option value="">Select Department First</option>');
    }
});

// POPULATE EDIT MODAL
$(document).on('click', '.edit-visit-btn', function(e){
    var dept     = $(this).data('department');
    var doctor   = $(this).data('doctor');
    var visitId  = $(this).data('visit-id');
    var fullname = $(this).data('fullname');
    var date     = $(this).data('date');
    var reason   = $(this).data('reason');

    $('#edit_visit_id').val(visitId);
    $('#edit_fullname').val(fullname);
    $('#edit_date').val(date);
    $('#edit_reason').val(reason);

    // Store current doctor so the change listener can select it after loading
    $('#edit_doctor').data('current', doctor);

    // Trigger department change — this loads doctors AND selects the right one
    $('#edit_department').val(dept).trigger('change');
});

// POPULATE VIEW MODAL
$(document).on('click', '.view-visit-btn', function() {
    var status = $(this).data('status');

    $('#vm_visit_ref').text($(this).data('visit-ref'));
    $('#vm_fullname').text($(this).data('fullname'));
    $('#vm_doctor').text($(this).data('doctor'));
    $('#vm_department').text($(this).data('department'));
    $('#vm_date').text($(this).data('date'));
    $('#vm_reason').text($(this).data('reason'));

    var badgeClass = status == 'Completed' ? 'bg-success' : (status == 'Inprogress' ? 'bg-info' : 'bg-warning');
    $('#vm_status').text(status).removeClass().addClass('badge ' + badgeClass);

    var visitId = $(this).data('visit-id');
    $('#vm_prescriptions').html('<p class="text-muted">Loading...</p>');
    $.ajax({
        url: 'get_visit_prescriptions.php',
        type: 'POST',
        data: { visit_id: visitId },
        success: function(response) {
            $('#vm_prescriptions').html(response);
        },
        error: function() {
            $('#vm_prescriptions').html('<p class="text-danger">Failed to load prescriptions.</p>');
        }
    });
});

// Set footer year
document.getElementById('year').textContent = new Date().getFullYear();
    </script>

</body>

</html>