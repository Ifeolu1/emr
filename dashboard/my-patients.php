<?php
include('staffsession_check.php');
include('db_conn.php');
$doc_name = mysqli_real_escape_string($conn, $session_fullname);
// Get unique patients who have visited this doctor
$result = mysqli_query($conn, "
    SELECT p.*, 
           MAX(v.date) as last_visit, 
           COUNT(v.id) as visit_count,
           SUBSTRING_INDEX(GROUP_CONCAT(v.reason ORDER BY v.date DESC), ',', 1) as last_reason
    FROM visitemr v
    JOIN patientemr p ON p.uin = v.uin
    WHERE v.doctor = '$doc_name'
    GROUP BY p.uin
    ORDER BY last_visit DESC
");
$total = mysqli_num_rows($result);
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
    <title>My Patients</title>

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
                    <h1 class="page-title">My Patients</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">My Patients</a></li>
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
                                <h3 class="card-title">My Patients <span class="badge bg-danger ms-2"><?php echo $total; ?></span></h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">Patient</th>
                                                <th class="border-bottom-0">Gender</th>
                                                <th class="border-bottom-0">Age</th>
                                                <th class="border-bottom-0">Blood Group</th>
                                                <th class="border-bottom-0">Reason</th>
                                                <th class="border-bottom-0">Type</th>
                                                <th class="border-bottom-0">Visits</th>
                                                <th class="border-bottom-0">Last Visit</th></th>
                                                <th class="border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                            if($total > 0):
                                $i = 1;
                                while($p = mysqli_fetch_assoc($result)):
                            ?>

                                                    <tr>
                                                        <td><?php echo $i++; ?></td>
                                                        <td style="min-width:180px; max-width:220px; white-space:normal;">
    <div class="d-flex align-items-center gap-2">
        <?php if(!empty($p['passport'])): ?>
        <img src="passport/<?php echo $p['passport']; ?>"
             class="rounded-circle" width="36" height="36" style="object-fit:cover; flex-shrink:0;">
        <?php else: ?>
        <span class="avatar avatar-sm bg-primary rounded-circle text-white fw-bold" style="flex-shrink:0;">
            <?php echo strtoupper(substr($p['fullname'],0,1)); ?>
        </span>
        <?php endif; ?>
        <div>
            <h6 class="fs-14 mb-0 fw-medium"><?php echo htmlspecialchars($p['fullname']); ?></h6>
            <small class="text-muted"><?php echo $p['uin']; ?></small>
        </div>
    </div>
</td>
                                                        <td><?php echo $p['gender']; ?></td>
                                                        <td><?php echo $p['age']; ?> yrs</td>
                                                        <td><?php echo $p['bg']; ?></td>
                                                        <td><?php echo $p['last_reason']; ?></td>
                                                        <td>
    <span class="badge text-white fw-semibold px-3 py-2" 
          style="background:#4a6cf7; font-size:12px; border-radius:20px;">
        <?php echo $p['type'] ?: 'N/A'; ?>
    </span>
</td>
<td>
    <span class="badge text-white fw-bold px-3 py-2"
          style="background:#28a745; font-size:13px; border-radius:20px;">
        <?php echo $p['visit_count']; ?>
    </span>
</td>
                                                        <td><?php echo date('jS M Y', strtotime($p['last_visit'])); ?></td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-2"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" href="patient-details.php?uin=<?php echo $p['uin']; ?>">
                                                                        <i class="fa fa-eye me-1"></i> View Patient</a>
        </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                            <?php
                                endwhile;
                            else:
                            ?>
                            <tr><td colspan="9" class="text-center text-muted py-4">No patients found</td></tr>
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
    
</body>

</html>