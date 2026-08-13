<?php
include('staffsession_check.php');
include('db_conn.php');

$today  = date('Y-m-d');
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, trim($_GET['q'])) : '';

$where = "WHERE `date`='$today'";
if($search) $where .= " AND (fullname LIKE '%$search%' OR uin LIKE '%$search%' OR phone LIKE '%$search%')";

$result = mysqli_query($conn, "SELECT * FROM patientemr $where ORDER BY id DESC");
$total  = mysqli_num_rows($result);
?>

<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">
    <title>Today's Patients</title>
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
                    <h1 class="page-title">Patients Registered Today</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="recepdash.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Today's Patients</li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->
                 <!-- Search -->
            <form method="GET" class="mb-3">
                <div class="input-group" style="max-width:450px;">
                    <input type="text" name="q" class="form-control"
                           placeholder="Search by name, UIN or phone..."
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-search"></i>
                    </button>
                    <?php if($search): ?>
                    <a href="today-patients.php" class="btn btn-outline-secondary">
                        <i class="ti ti-x"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </form>

                <!-- Row -->
                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Registered Today<span class="badge bg-primary ms-2"><?php echo $total; ?></span></h3>
                            </div>
                            <div class="card-body">
                                <?php if($total > 0): ?>
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">Patient</th>
                                                <th class="border-bottom-0">Gender</th>
                                                <th class="border-bottom-0">Age</th>
                                                <th class="border-bottom-0">Blood Group</th>
                                                <th class="border-bottom-0">Type</th>
                                                <th class="border-bottom-0">Religion</th>
                                                <th class="border-bottom-0">Phone</th>
                                                <th class="border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 1;
                            while($rp = mysqli_fetch_assoc($result)):
                                            ?>
                                                    <tr>
                                                        <td><?php echo $i++; ?></td>
                                                        <td>
    <div class="d-flex align-items-center gap-3">
        <?php if(!empty($rp['passport'])): ?>
            <img src="passport/<?php echo $rp['passport']; ?>"
                 class="rounded-circle"
                 width="40"
                 height="40"
                 style="object-fit:cover;">
        <?php else: ?>
            <span class="avatar avatar-sm bg-primary rounded-circle text-white fw-bold flex-shrink-0">
                <?php echo strtoupper(substr($rp['fullname'],0,1)); ?>
            </span>
        <?php endif; ?>

        <div class="patient-info">
            <h6 class="mb-0 fw-medium">
                <?php echo htmlspecialchars($rp['fullname']); ?>
            </h6>
            <small class="text-muted">
                <?php echo htmlspecialchars($rp['uin']); ?>
            </small>
        </div>
    </div>
</td>
                                <td><?php echo $rp['gender']; ?></td>
                                <td><?php echo $rp['age']; ?> yrs</td>
                                <td>
                                    <span class="badge bg-danger">
                                        <?php echo $rp['bg'] ?: 'N/A'; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        <?php echo $rp['type']; ?>
                                    </span>
                                </td>
                                <td><?php echo $rp['religion']; ?></td>
                                <td><?php echo $rp['phone']; ?></td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-2"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" href="patprofile.php?uin=<?php echo $rp['uin']; ?>"><i class="fa fa-eye me-2"></i> View Profile</a>
                                                                    <a class="dropdown-item" href="rebook-visit.php?uin=<?php echo $rp['uin']; ?>&name=<?php echo urlencode($rp['fullname']); ?>" title="Book Visit"><i class="ti ti-e-passport me-1"></i> Visit</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                           <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="ti ti-users fs-40 text-muted d-block mb-2"></i>
                        <p class="text-muted">No patients registered today</p>
                        <a href="register-patient.php" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i>Register First Patient
                        </a>
                    </div>
                    <?php endif; ?>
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