<?php
include('session_check.php');
include('db_conn.php');

// Get uin from URL
if(!isset($_GET['uin']) || empty($_GET['uin'])){
    die("<p class='text-danger'>No patient ID provided.</p>");
}

$id = mysqli_real_escape_string($conn, $_GET['uin']);

// Get patient info
$sql = "SELECT * FROM patientemr WHERE uin='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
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
    <title>Patient Details Vitals</title>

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
    <?php
    include("menu.php");
    ?>

    <!--app-content open-->
    <div class="main-content app-content mt-0">
        <div class="side-app">

            <!-- CONTAINER -->
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Patient Details</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Vitals Table</li>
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

                <!-- Row -->
                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Vital Signs</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">Date</th>
                                                <th class="border-bottom-0">Uin</th>
                                                <th class="border-bottom-0">Staff Name</th>
                                                <th class="border-bottom-0">Staff Department</th>
                                                <th class="border-bottom-0">Fullname</th>
                                                <th class="border-bottom-0">Passport</th>
                                                <th class="border-bottom-0">Temperature</th>
                                                <th class="border-bottom-0">Pulse</th>
                                                <th class="border-bottom-0">Respiratory</th>
                                                <th class="border-bottom-0">SpO2</th>
                                                <th class="border-bottom-0">Height</th>
                                                <th class="border-bottom-0">Weight</th>
                                                <th class="border-bottom-0">Body Mass Index</th>
                                                <th class="border-bottom-0">Body Surface Area</th>
                                                <th class="border-bottom-0">Blood Pressure</th>
                                                <th class="border-bottom-0">Blood Glucose Test</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
$vital_sql = "SELECT * FROM vitalemr WHERE uin='$id' ORDER BY id DESC";
$vital_result = mysqli_query($conn, $vital_sql);

if(mysqli_num_rows($vital_result) > 0){
    $count = 1;
    while($vital_row = mysqli_fetch_array($vital_result)){
?>

                                                    <tr>
                                                        <td><?php echo $count++; ?></td>
                                                        <td><?php echo date('jS-M-Y', strtotime($vital_row['date'])); ?></td>
                                                        <td><?php echo $vital_row['uin']; ?></td>
                                                        <td><?php echo $vital_row['staff_name']; ?></td>
                                                        <td><?php echo $vital_row['staff_role']; ?></td>
                                                        <td><?php echo $vital_row['fullname']; ?></td>
                                                        <td><img src="../cmdregister/passport/<?php echo $session_passport; ?>" height="50px"></td>

                                                        <td><?php echo $vital_row['temperature']; ?> °C</td>
                                                        <td><?php echo $vital_row['pulse']; ?> bpm</td>
                                                        <td><?php echo $vital_row['respiratory']; ?> rpm</td>
                                                        <td><?php echo $vital_row['spo2']; ?> %</td>
                                                        <td><?php echo $vital_row['height']; ?> cm</td>
                                                        <td><?php echo $vital_row['weight']; ?> kg</td>
                                                        <td><?php echo $vital_row['bmi']; ?> kg/m²</td>
                                                        <td><?php echo $vital_row['bsa']; ?> m²</td>
                                                        <td><?php echo $vital_row['bp']; ?> mmHg</td>
                                                        <td><?php echo $vital_row['bgt']; ?> mg/dL</td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-2"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" href="#"
                                                                        data-bs-target="#editvitals"
                                                                        data-bs-toggle="modal"
                                                                        data-uin="<?php echo $vital_row['uin']; ?>"
                                                                        data-temperature="<?php echo $vital_row['temperature']; ?>"
                                                                        data-pulse="<?php echo $vital_row['pulse']; ?>"
                                                                        data-respiratory="<?php echo $vital_row['respiratory']; ?>"
                                                                        data-spo2="<?php echo $vital_row['spo2']; ?>"
                                                                        data-height="<?php echo $vital_row['height']; ?>"
                                                                        data-weight="<?php echo $vital_row['weight']; ?>"
                                                                        data-bmi="<?php echo $vital_row['bmi']; ?>"
                                                                        data-bsa="<?php echo $vital_row['bsa']; ?>"
                                                                        data-bp="<?php echo $vital_row['bp']; ?>"
                                                                        data-bgt="<?php echo $vital_row['bgt']; ?>">
                                                                        <i class="fa fa-edit me-2"></i> Edit Vitals
                                                                    </a>
                                                                    <a class="dropdown-item" href="deletevital.php?id=<?php echo $vital_row['id']; ?>" onclick="return confirm('Are you sure to DELETE this Vital sign?')"> <i class="fa fa-trash me-2"></i> Delete Vital sign</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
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
    <div class="modal fade" id="editvitals">
        <div class="modal-dialog" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Edit Vitals</h6>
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
                            $temperature = mysqli_real_escape_string($conn, $_POST['temperature']);
                            $pulse       = mysqli_real_escape_string($conn, $_POST['pulse']);
                            $respiratory = mysqli_real_escape_string($conn, $_POST['respiratory']);
                            $spo2        = mysqli_real_escape_string($conn, $_POST['spo2']);
                            $height      = mysqli_real_escape_string($conn, $_POST['height']);
                            $weight      = mysqli_real_escape_string($conn, $_POST['weight']);
                            $bmi         = mysqli_real_escape_string($conn, $_POST['bmi']);
                            $bsa         = mysqli_real_escape_string($conn, $_POST['bsa']);
                            $bp          = mysqli_real_escape_string($conn, $_POST['bp']);
                            $bgt         = mysqli_real_escape_string($conn, $_POST['bgt']);

                            $sql = "UPDATE vitalemr SET 
                temperature='$temperature', pulse='$pulse', respiratory='$respiratory',
                spo2='$spo2', height='$height', weight='$weight', bmi='$bmi',
                bsa='$bsa', bp='$bp', bgt='$bgt'
            WHERE uin='$uin'";

                            if (mysqli_query($conn, $sql)) {
                                echo "<script>alert('Vitals Updated Successfully'); 
        window.location.href='vav.php';</script>";
                            } else {
                                echo "Error: " . mysqli_error($conn);
                            }
                        }
                        ?>

                        <input type="hidden" name="uin" id="modal_uin">

                        <div class="form-row">
                            <div class="col-xl-3 mb-3">
                                <label class="form-label float-start">Temperature</label>
                                <input type="text" class="form-control" id="modal_temperature" name="temperature" placeholder="Enter Temperature">
                            </div>
                            <div class="col-xl-3 mb-3">
                                <label class="form-label float-start">Pulse</label>
                                <input type="text" class="form-control" id="modal_pulse" name="pulse" placeholder="Enter Pulse">
                            </div>
                            <div class="col-xl-3 mb-3">
                                <label class="form-label float-start">Respiratory Rate</label>
                                <input type="text" class="form-control" id="modal_respiratory" name="respiratory" placeholder="Enter Respiratory Rate">
                            </div>
                            <div class="col-xl-3 mb-3">
                                <label class="form-label float-start">SPO2</label>
                                <input type="text" class="form-control" id="modal_spo2" name="spo2" placeholder="Enter SPO2">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-xl-3 mb-3">
                                <label class="form-label float-start">Height</label>
                                <input type="text" class="form-control" id="modal_height" name="height" placeholder="Enter Height">
                            </div>
                            <div class="col-xl-3 mb-3">
                                <label class="form-label float-start">Weight</label>
                                <input type="text" class="form-control" id="modal_weight" name="weight" placeholder="Enter Weight">
                            </div>
                            <div class="col-xl-3 mb-3">
                                <label class="form-label float-start">BMI</label>
                                <input type="text" class="form-control" id="modal_bmi" name="bmi" placeholder="Enter BMI">
                            </div>
                            <div class="col-xl-3 mb-3">
                                <label class="form-label float-start">BSA</label>
                                <input type="text" class="form-control" id="modal_bsa" name="bsa" placeholder="Enter BSA">
                            </div>
                            <div class="col-xl-3 mb-3">
                                <label class="form-label float-start">Blood Pressure</label>
                                <input type="text" class="form-control" id="modal_bp" name="bp" placeholder="Enter Blood Pressure">
                            </div>
                            <div class="col-xl-3 mb-3">
                                <label class="form-label float-start">Blood Glucose Test</label>
                                <input type="text" class="form-control" id="modal_bgt" name="bgt" placeholder="Enter Blood Glucose Test">
                            </div>   
                        </div>

                        <div class="col-xl-6 mb-3">
                            <button class="btn btn-success btn-block" name="submit" type="submit" onclick="return confirm('Are you sure you want to update the vitals?')">Update Vitals</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Select2 modal -->

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center flex-row-reverse">
                <div class="col-md-12 col-sm-12 text-center">
                    Copyright © <span id="year"></span> <a href="javascript:void(0)">IFE EMR</a>. Designed with <span class="fa fa-heart text-danger"></span> by <a href="javascript:void(0)"> Ife </a> All rights reserved.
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
        $(document).ready(function() {
            $('#editvitals').on('show.bs.modal', function(event) {
                var link = $(event.relatedTarget);

                $('#modal_uin').val(link.data('uin'));
                $('#modal_temperature').val(link.data('temperature'));
                $('#modal_pulse').val(link.data('pulse'));
                $('#modal_respiratory').val(link.data('respiratory'));
                $('#modal_spo2').val(link.data('spo2'));
                $('#modal_height').val(link.data('height'));
                $('#modal_weight').val(link.data('weight'));
                $('#modal_bmi').val(link.data('bmi'));
                $('#modal_bsa').val(link.data('bsa'));
                $('#modal_bp').val(link.data('bp'));
                $('#modal_bgt').val(link.data('bgt'));
            });
        });
    </script>

</body>

</html>