<?php
include('session_check.php');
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
    <?php include("menu.php"); ?>

    <!--app-content open-->
    <div class="main-content app-content mt-0">
        <div class="side-app">

            <!-- CONTAINER -->
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Data Table</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Tables</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Data Table</li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                <!-- Row -->
                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">File Export</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">Date</th>
                                                <th class="border-bottom-0">Fullname</th>
                                                <th class="border-bottom-0">Email</th>
                                                <th class="border-bottom-0">Phone</th>
                                                <th class="border-bottom-0">Address</th>
                                                <th class="border-bottom-0">Gender</th>
                                                <th class="border-bottom-0">Marital Status</th>
                                                <th class="border-bottom-0">State</th>
                                                <th class="border-bottom-0">Local Government</th>
                                                <th class="border-bottom-0">Occupation</th>
                                                <th class="border-bottom-0">Passport</th>
                                                <th class="border-bottom-0">Date of Birth</th>
                                                <th class="border-bottom-0">Age</th>
                                                <th class="border-bottom-0">Blood Group</th>
                                                <th class="border-bottom-0">Genotype</th>
                                                <th class="border-bottom-0">Religion</th>
                                                <th class="border-bottom-0">Next of Kin Name</th>
                                                <th class="border-bottom-0">Next of Kin Address</th>
                                                <th class="border-bottom-0">Next of Kin Phone Number</th>
                                                <th class="border-bottom-0">Relationship To Next of Kin</th>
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
                                            ?>
                                                    <tr>
                                                        <td><?php echo $count++; ?></td>
                                                        <td><?php echo date('jS-M-Y', strtotime($row['date'])); ?></td>
                                                        <td><?php echo $row['fullname']; ?></td>
                                                        <td><?php echo $row['email']; ?></td>
                                                        <td><?php echo $row['phone']; ?></td>
                                                        <td class="text-wrap"><?php echo $row['address']; ?></td>
                                                        <td><?php echo $row['gender']; ?></td>
                                                        <td><?php echo $row['marital']; ?></td>
                                                        <td><?php echo $row['state']; ?></td>
                                                        <td><?php echo $row['lga']; ?></td>
                                                        <td><?php echo $row['occupation']; ?></td>
                                                        <td><img src="passport/<?php echo $row['passport']; ?>" height="50px"></td>
                                                        <td><?php echo $row['dob']; ?></td>
                                                        <td><?php echo $row['age']; ?></td>
                                                        <td><?php echo $row['bg']; ?></td>
                                                        <td><?php echo $row['genotype']; ?></td>
                                                        <td><?php echo $row['religion']; ?></td>
                                                        <td><?php echo $row['nfullname']; ?></td>
                                                        <td><?php echo $row['naddress']; ?></td>
                                                        <td><?php echo $row['nphone']; ?></td>
                                                        <td><?php echo $row['relationship']; ?></td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-2"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" href="patprofile.php?uin=<?php echo $row['uin']; ?>"><i class="fa fa-eye me-2"></i> View Profile</a>
                                                                    <a class="dropdown-item" href="editpatient.php?uin=<?php echo $row['uin']; ?>"><i class="fa fa-edit me-2"></i> Edit Patient</a>
                                                                    <a class="dropdown-item" href="passpatupdate.php?uin=<?php echo $row['uin']; ?>"><i class="fa fa-image me-2"></i> Update Passport</a>
                                                                    <a class="dropdown-item" href="#" data-bs-target="#addappointment" data-bs-toggle="modal" data-uin="<?php echo $row['uin']; ?>" data-fullname="<?php echo htmlspecialchars($row['fullname']); ?>"><i class="fa fa-calendar me-2"></i> Add Appointment</a>
                                                                    <a class="dropdown-item" href="deletepatient.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure to DELETE this Patient?')"><i class="fa fa-trash me-2"></i> Delete Patient</a>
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

    <!-- ADD APPOINTMENT MODAL -->
    <div class="modal fade" id="addappointment">
        <div class="modal-dialog" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Add Appointment</h6>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">

                    <!-- Show success or error messages -->
                    <?php if (isset($appt_error)): ?>
                        <div class="alert alert-danger"><?php echo $appt_error; ?></div>
                    <?php endif; ?>
                    <?php if (isset($appt_success)): ?>
                        <div class="alert alert-success"><?php echo $appt_success; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="vap.php" id="appointmentForm">
                        <input type="hidden" name="uin" id="modal-uin" value="">

                        <div class="form-row">
                            <div class="col-xl-6 mb-3">
                                <label class="form-label float-start">Patient Name</label>
                                <input type="text" class="form-control" id="modal-fullname" name="fullname" readonly>
                            </div>

                            <div class="col-xl-6 mb-3">
    <label class="form-label float-start">Select Doctor</label>
    <select name="sed" class="form-control" required>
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
                                <label class="form-label float-start">Preferred Mode of Consultation</label>
                                <select name="pmoc" class="form-control" required>
                                    <option disabled selected value="">Select</option>
                                    <option value="In-Person">In-Person</option>
                                    <option value="Video">Video</option>
                                    <option value="Phone">Phone</option>
                                </select>
                            </div>

                            <div class="col-xl-6 mb-3">
                                <label class="form-label float-start">Date</label>
                                <input type="date" class="form-control" name="appdate" required>
                            </div>

                            <div class="col-xl-12 mb-3">
                                <label class="form-label float-start">Reason</label>
                                <input type="text" class="form-control" name="reason" required>
                            </div>

                            <div class="col-xl-12 mb-3">
                                <label class="form-label float-start">Quick Note</label>
                                <textarea rows="4" class="form-control" name="note" placeholder="Additional Information"></textarea>
                            </div>
                        </div>

                        <div class="col-xl-6 mb-3">
                            <button class="btn btn-success btn-block" name="submit" type="submit">Add Appointment</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <!-- END APPOINTMENT MODAL -->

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
        // Populate modal fields when opened
        document.getElementById('addappointment').addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            if (!button) return;
            var uin = button.getAttribute('data-uin');
            var fullname = button.getAttribute('data-fullname');
            document.getElementById('modal-uin').value = uin;
            document.getElementById('modal-fullname').value = fullname;
        });

        // Re-open modal and show message if form was just submitted
        <?php if (isset($appt_error)): ?>
        window.addEventListener('load', function () {
            var myModal = new bootstrap.Modal(document.getElementById('addappointment'));
            myModal.show();
        });
        <?php endif; ?>

        <?php if (isset($appt_success)): ?>
        window.addEventListener('load', function () {
            var myModal = new bootstrap.Modal(document.getElementById('addappointment'));
            myModal.show();
            setTimeout(function () {
                window.location.href = 'vap.php';
            }, 2500);
        });
        <?php endif; ?>

        // Set current year in footer
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>

</body>
</html>