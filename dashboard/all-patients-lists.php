<?php
include('staffsession_check.php');
include('db_conn.php');

// PROCESS APPOINTMENT FORM - at top before any HTML output
if (isset($_POST["submit"])) {
    $uin      = mysqli_real_escape_string($conn, $_POST["uin"]);
    $date     = date('Y-m-d');
    $sed      = mysqli_real_escape_string($conn, $_POST["sed"]);
    $fullname = mysqli_real_escape_string($conn, $_POST["fullname"]);
    $pmoc     = mysqli_real_escape_string($conn, $_POST["pmoc"]);
    $appdate  = mysqli_real_escape_string($conn, $_POST["appdate"]);
    $reason   = mysqli_real_escape_string($conn, $_POST["reason"]);
    $note     = mysqli_real_escape_string($conn, $_POST["note"]);

    $check = mysqli_query($conn, "SELECT * FROM appemr WHERE uin='$uin' AND appdate='$appdate' AND sed='$sed'");

    if (mysqli_num_rows($check) > 0) {
        $appt_error = "This appointment already exists.";
    } else {
        $sql = "INSERT INTO appemr (uin, `date`, appdate, sed, fullname, pmoc, reason, note, `status`) 
                VALUES ('$uin', '$date', '$appdate', '$sed', '$fullname', '$pmoc', '$reason', '$note', 'Upcoming')";
        if (mysqli_query($conn, $sql)) {
            $appt_success = "Dear $fullname, your appointment has been scheduled successfully.";
        } else {
            $appt_error = "Database Error: " . mysqli_error($conn);
        }
    }
}
?>

<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">
    <title>View All Patients</title>
    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">
</head>

<body class="app sidebar-mini ltr light-mode">
    <?php include("recepmenu.php"); ?>

    <!--app-content open-->
    <div class="main-content app-content mt-0">
        <div class="side-app">

            <!-- CONTAINER -->
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Patients List</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="recepdash.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Patients</li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                <!-- Row -->
                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Total Patients<span class="badge bg-danger ms-2"><?php
                                                        include("db_conn.php");
                                                        $sql="SELECT COUNT(*) AS TotalPatients FROM patientemr";
                                                        $result=mysqli_query($conn, $sql);
                                                        while($row=mysqli_fetch_array($result)){
                                                        ?><?php echo $row['TotalPatients']; ?></span></h5><?php };?></span></h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">Patient File Number</th>
                                                <th class="border-bottom-0">Date</th>
                                                <th class="border-bottom-0">Patient Name</th>
                                                <th class="border-bottom-0">Phone Number</th>
                                                <th class="border-bottom-0">Blood Group</th>
                                                <th class="border-bottom-0">Marital Status</th>
                                                <th class="border-bottom-0">Gender</th>
                                                <th class="border-bottom-0">Card Type</th>
                                                <th class="border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sql = "SELECT * FROM patientemr";
                                            $result = mysqli_query($conn, $sql);
                                            if (mysqli_num_rows($result) > 0) {
                                                $count = 1;
                                                while ($row = mysqli_fetch_array($result)) {
                                                    $userid=$row['id'];
                                            ?>
                                                    <tr>
                                                        <td><?php echo $count++; ?></td>
                                                        <td></a><?php echo $row['uin'];?></td>
                                                        <td><?php echo date('jS-M-Y', strtotime($row['date'])); ?></td>
                                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="" class="avatar avatar-xs me-2">
                                                   
                                                <img src="passport/<?php echo $row['passport']; ?>" alt="staff" class="rounded">
                                                </a>
                                                <div>
                                                    <h6 class="fs-14 mb-0 fw-medium"><a href="javascript:void(0);"><?php echo $row['fullname'];?></a></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo $row['phone'];?></td>
                                    <td><?php echo $row['bg'];?></td>
                                    <td><?php echo $row['marital'];?></td>
                                    <td><?php echo $row['gender'];?></td>
                                                       <td > <?php
    if($row['type'] == 'Private'){
        echo '<span class="badge bg-success">Private</span>';
    } elseif($row['type'] == 'Family'){
        echo '<span class="badge bg-warning">Family</span>';
    } elseif($row['type'] == 'Emergency'){
        echo '<span class="badge bg-danger">Emergency</span>';
    } elseif($row['type'] == 'Antenatal/Maternity'){
        echo '<span class="badge bg-info">Antenatal/Maternity</span>';
    } else {
        echo $row['type'];
    }
    ?></td> 
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-2"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" href="receppatient-details.php?uin=<?php echo $row['uin']; ?>"><i class="fa fa-eye me-2"></i> View Profile</a>
                                                                    <a class="dropdown-item" href="editpatient.php?uin=<?php echo $row['uin']; ?>"><i class="fa fa-edit me-2"></i> Edit Patient</a>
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
        // Set current year in footer
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>

</body>
</html>