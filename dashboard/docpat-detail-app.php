<?php
include('staffsession_check.php');
include('db_conn.php');
$id = isset($_GET['uin']) ? $_GET['uin'] : '';
$sql = "SELECT * FROM patientemr WHERE uin='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);  // saved as $patient so it never gets overwritten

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
    <title>View All Appointments</title>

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

    <?php include('docmenu.php'); ?>

    <!--app-content open-->
    <div class="main-content app-content mt-0">
        <div class="side-app">

            <!-- CONTAINER -->
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Patient Details Appointments</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Table</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="my-patients.php" style="color:#077CC0">Go Back</a></li>
                        </ol>
                    </div>

                </div>
                <!-- PAGE-HEADER END -->

                <!-- tabs start -->
<ul class="nav mb-4 d-flex align-items-center flex-wrap gap-2" style="border-bottom: 2px solid #e9ecef; padding-bottom: 16px;">
    <li class="nav-item">
        <a href="docpatprofiledetail.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Profile
        </a>
    </li>
    <li class="nav-item">
        <a href="docpat-detail-app.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Appointments
        </a>
    </li>
    <li class="nav-item">
        <a href="docpat-detail-vitalsigns.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Vitals
        </a>
    </li>
    <li class="nav-item">
        <a href="docpatient-details-visit-history.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Visit History
        </a>
    </li>
    <li class="nav-item">
        <a href="docpatient-details-lab-results.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Lab Results
        </a>
    </li>
    <li class="nav-item">
        <a href="docpatient-details-prescription.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Prescription
        </a>
    </li>
    <li class="nav-item">
        <a href="docpatient-details-medical-history.php?uin=<?php echo $row['uin'];?>" 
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
                                <h3 class="card-title">Total Appointments</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">Patient Id</th>
                                                <th class="border-bottom-0">Appointment Date</th>
                                                <th class="border-bottom-0">Fullname</th>
                                                <th class="border-bottom-0">Attending Doctor</th>
                                                <th class="border-bottom-0">Preferred Mode of Consultation</th>
                                                <th class="border-bottom-0">Status</th>
                                                <th class="border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           <?php
$app_sql = "SELECT * FROM appemr WHERE uin='$id' ORDER BY id DESC";
$app_result = mysqli_query($conn, $app_sql);

if(mysqli_num_rows($app_result) > 0){
    $count = 1;
    while($app_row = mysqli_fetch_array($app_result)){
        // Get doctor details
        $doctor_name = $app_row['sed'];
        $doc_sql = "SELECT * FROM staffemr WHERE fullname='$doctor_name'";
        $doc_result = mysqli_query($conn, $doc_sql);
        $doc_row = mysqli_fetch_array($doc_result);
         // Status badge
        $status = $app_row['status'];
        if($status == 'Completed'){
            $badge_class = 'bg-success';
        } else {
            $badge_class = 'bg-purple';
        }

                                            ?>

                                                    <tr>
                                                        <td><?php echo $count++; ?></td>
                                                        <td><?php echo $app_row['uin'] ?></td>
                                                        <td><?php echo !empty($app_row['appdate']) ? date('jS-M-Y', strtotime($app_row['appdate'])) : 'N/A'; ?></td>
<td><?php echo isset($app_row['fullname']) ? $app_row['fullname'] : 'N/A'; ?></td>
<td><?php echo isset($app_row['sed']) ? $app_row['sed'] : 'N/A'; ?></td>
<td><?php echo isset($app_row['pmoc']) ? $app_row['pmoc'] : 'N/A'; ?></td>
<td><span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span></td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-2"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <a href="<?php echo $row['uin'];?>" 
   class="dropdown-item d-flex align-items-center view-appointment"
   data-bs-toggle="modal" 
   data-bs-target="#view_modal"
   data-fullname="<?php echo $app_row['fullname']; ?>"
   data-doctor="<?php echo $app_row['sed']; ?>"
   data-date="<?php echo date('jS M, Y', strtotime($app_row['appdate'])); ?>"
   data-mode="<?php echo $app_row['pmoc']; ?>"
   data-reason="<?php echo $app_row['reason']; ?>"
   data-note="<?php echo $app_row['note']; ?>"
   data-status="<?php echo $app_row['status']; ?>"
   data-uin="<?php echo $app_row['uin']; ?>"
   data-appt-id="<?php echo $app_row['id']; ?>"
   data-patient-img="passport/<?php echo $row['passport']; ?>"
   data-doctor-img="passport/<?php echo $doc_row ? $doc_row['passport'] : ''; ?>"
   data-doctor-spec="<?php echo $doc_row ? $doc_row['role'] : ''; ?>">
   <i class="ti ti-eye me-1"></i>View Details
</a>

<?php if($status == 'Upcoming'){ ?>
<a href="appointment-consultation.php?id=<?php echo $app_row['id']; ?>&uin=<?php echo $id; ?>"
       class="dropdown-item d-flex align-items-center">
       <i class="ti ti-stethoscope me-1"></i>Start Consultation
    </a>
       <?php } ?>
                                                                    <a class="dropdown-item" href="#" data-bs-target="#editappointment"
                                                                        data-bs-toggle="modal"
                                                                        data-id="<?php echo $app_row['id']; ?>"
                                                                        data-uin="<?php echo $app_row['uin']; ?>"
                                                                        data-fullname="<?php echo $app_row['fullname']; ?>"

                                                                        data-appdate="<?php echo isset($app_row['appdate']) ? $app_row['appdate'] : ''; ?>"
                                                                        data-sed="<?php echo isset($app_row['sed']) ? $app_row['sed'] : ''; ?>"
data-pmoc="<?php echo isset($app_row['pmoc']) ? $app_row['pmoc'] : ''; ?>"
data-reason="<?php echo isset($app_row['reason']) ? $app_row['reason'] : ''; ?>"
data-note="<?php echo isset($app_row['note']) ? htmlspecialchars($app_row['note']) : ''; ?>">
                                                                        <i class="fa fa-edit me-2"></i> Edit Appointment</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                            <?php
    }
} else {
    echo '<tr><td colspan="7" class="text-center text-muted">No appointments found for this patient.</td></tr>';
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

    <!-- EDIT VITALS -->
    <div class="modal fade" id="editappointment">
    <div class="modal-dialog" role="document">
        <div class="modal-content modal-content-demo">
            <div class="modal-header">
                <h6 class="modal-title">Edit Appointment</h6>
                <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post">

                <?php
include('db_conn.php');
if (isset($_POST['submit'])) {
    $uin         = mysqli_real_escape_string($conn, $_POST['uin']);
    $id          = mysqli_real_escape_string($conn, $_POST['id']);
    $appdate = mysqli_real_escape_string($conn, $_POST['appdate']);
    $sed = mysqli_real_escape_string($conn, $_POST['sed']);
    $fullname = mysqli_real_escape_string($conn, $_POST["fullname"]);
    $pmoc = mysqli_real_escape_string($conn, $_POST["pmoc"]);
    $reason        = mysqli_real_escape_string($conn, $_POST['reason']);
    $note        = mysqli_real_escape_string($conn, $_POST['note']);

    $sql = "UPDATE appemr SET appdate='$appdate', sed='$sed', pmoc='$pmoc', reason='$reason', note='$note'
            WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Appointment Updated Successfully'); 
        window.location.href='my-appointments.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

                    <input type="hidden" name="uin" id="data-uin">
                    <input type="hidden" name="id" id="data-id">

                    <div class="form-row">
                        <div class="col-xl-6 mb-3">
                            <label class="form-label float-start">Fullname</label>
                            <input type="text" class="form-control" id="data-fullname" name="fullname" placeholder="Enter Temperature" readonly>
                        </div>
                        <div class="col-xl-6 mb-3">
                            <label class="form-label float-start">Date</label>
                            <input type="date" class="form-control" id="data-appdate" name="appdate" placeholder="">
                        </div>
                        <div class="col-xl-6 mb-3">
                                <label class="form-label float-start">Preferred Mode of Consultation</label>
                                <select name="pmoc" id="data-pmoc" class="form-control" required>
                                    <option disabled selected value="">Select</option>
                                    <option value="In-Person">In-Person</option>
                                    <option value="Video">Video</option>
                                    <option value="Phone">Phone</option>
                                </select>
                            </div>
                            <div class="col-xl-6 mb-3">
                            <select name="sed" id="data-sed" class="form-control" required>
    <option disabled selected value="">Select Doctor</option>
    <?php
    $role = "doctor";
    $status = "VERIFIED";
    $doc_sql = "SELECT id, fullname FROM staffemr WHERE role = ? AND status = ?";
    $stmt = mysqli_prepare($conn, $doc_sql);
    mysqli_stmt_bind_param($stmt, "ss", $role, $status);
    mysqli_stmt_execute($stmt);
    $doc_result = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($doc_result) > 0) {
        while ($doc = mysqli_fetch_array($doc_result)) {
            echo "<option value='" . htmlspecialchars($doc['fullname']) . "'>" . htmlspecialchars($doc['fullname']) . "</option>";
        }
    } else {
        echo "<option disabled>No doctors available</option>";
    }
    ?>
</select>
                            </div>
                        <div class="col-xl-6 mb-3">
                            <label class="form-label float-start">Reason</label>
                            <input type="text" class="form-control" id="data-reason" name="reason" placeholder="Enter Reason">
                        </div>
                        <div class="col-xl-6 mb-3">
                            <label class="form-label float-start">Note</label>
                            <textarea rows="4" class="form-control" id="data-note" name="note" placeholder="Additional Information"></textarea>
                        </div>
                    </div>
                    <div class="col-xl-6 mb-3">
                        <button class="btn btn-success btn-block" name="submit" type="submit" onclick="return confirm('Are you sure you want to update the appointment?')">Update Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
    <!-- End Select2 modal -->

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
// VIEW APPOINTMENT MODAL
$(document).on('click', '.view-appointment', function(){
    var fullname    = $(this).data('fullname');
    var doctor      = $(this).data('doctor');
    var date        = $(this).data('date');
    var mode        = $(this).data('mode');
    var reason      = $(this).data('reason');
    var note        = $(this).data('note');
    var status      = $(this).data('status');
    var uin         = $(this).data('uin');
    var patient_img = $(this).data('patient-img');
    var doctor_img  = $(this).data('doctor-img');
    var doctor_spec = $(this).data('doctor-spec');
    var appt_id     = $(this).data('appt-id');

    var badge_class = status == 'Completed' ? 'bg-success' : 'bg-purple';

    $('#view_fullname').text(fullname);
    $('#view_uin').text(uin);
    $('#view_doctor_name').text(doctor);
    $('#view_doctor_specialization').text(doctor_spec);
    $('#view_date').text(date);
    $('#view_mode').text(mode);
    $('#view_reason').text(reason);
    $('#view_note').text(note);
    $('#view_patient_img').attr('src', patient_img);
    $('#view_doctor_img').attr('src', doctor_img);
    $('#view_status_badge').removeClass('bg-success bg-purple').addClass(badge_class).text(status);

    // Show Start Consultation only if Upcoming
    if(status == 'Upcoming'){
        $('#view_consult_btn').show().attr('href', 'appointment-consultation.php?id=' + appt_id + '&uin=' + uin);
    } else {
        $('#view_consult_btn').hide();
    }
});


document.addEventListener('DOMContentLoaded', function () {
    var editModal = document.getElementById('editappointment');
    editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;

        document.getElementById('data-uin').value      = button.getAttribute('data-uin');
        document.getElementById('data-id').value     = button.getAttribute('data-id');
        document.getElementById('data-fullname').value = button.getAttribute('data-fullname');
        document.getElementById('data-appdate').value  = button.getAttribute('data-appdate');
        document.getElementById('data-reason').value   = button.getAttribute('data-reason');
        document.getElementById('data-note').value     = button.getAttribute('data-note');

        // Set the select dropdown values
        document.getElementById('data-pmoc').value = button.getAttribute('data-pmoc');
        document.getElementById('data-sed').value  = button.getAttribute('data-sed');
    });
});
</script>

</body>

</html>