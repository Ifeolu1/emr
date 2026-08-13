<?php
include('staffsession_check.php');
include('db_conn.php');
$doc_name = mysqli_real_escape_string($conn, $session_fullname);
$search   = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where    = "WHERE doctor='$doc_name'";
if($search) $where .= " AND (fullname LIKE '%$search%' OR visit_id LIKE '%$search%' OR uin LIKE '%$search%')";

$result = mysqli_query($conn, "SELECT * FROM visitemr $where ORDER BY id DESC");
$total  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM visitemr WHERE doctor='$doc_name'"));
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
    <title>My Visits</title>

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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">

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
                    <h1 class="page-title">My Visits</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">My Visits</a></li>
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
                                <h3 class="card-title">My Visits <span class="badge bg-danger ms-2"><?php echo $total; ?></span></h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">Visit ID</th>
                                                <th class="border-bottom-0">Patient Name</th>
                                                <th class="border-bottom-0">Department</th>
                                                <th class="border-bottom-0">Visit Date</th>
                                                <th class="border-bottom-0">Reason</th>
                                                <th class="border-bottom-0">Status</th>
                                                <th class="border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                            $count = 1;
if(mysqli_num_rows($result) > 0):
    while($vr = mysqli_fetch_assoc($result)):
                                    $pp = mysqli_fetch_assoc(mysqli_query($conn,
                                        "SELECT * FROM patientemr WHERE uin='" . mysqli_real_escape_string($conn, $vr['uin']) . "'"));
                                    $s  = $vr['status'];
$bc = $s=='Completed' ? 'bg-success' : ($s=='Inprogress' ? 'bg-info' : 'bg-warning');
                            ?>
                                                    <tr>
                                                        <td><?php echo $count++; ?></td>
                                                        <td><?php echo $vr['visit_id'] ?></td>
                                                        <td><div class="d-flex align-items-center gap-2">
                                        <?php if($pp && !empty($pp['passport'])): ?>
                                        <img src="passport/<?php echo $pp['passport']; ?>"
                                             class="rounded" width="32" height="32" style="object-fit:cover;">
                                        <?php else: ?>
                                        <span class="avatar avatar-xs bg-primary rounded text-white fw-bold">
                                            <?php echo strtoupper(substr($vr['fullname'],0,1)); ?>
                                        </span>
                                        <?php endif; ?>
                                        <div>
                                            <h6 class="fs-14 mb-0 fw-medium"><?php echo htmlspecialchars($vr['fullname']); ?></h6>
                                            <small class="text-muted"><?php echo $vr['uin']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                                        <td><?php echo $vr['department']; ?></td>
                                                        <td><?php echo date('jS M Y', strtotime($vr['date'])); ?></td>
                                                        <td class="text-wrap"><?php echo $vr['reason'] ?:'N/A'; ?></td>
                                                        <td><span class="badge <?php echo $bc; ?>"><?php echo $s; ?></span></td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-2"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
    <?php if($s == 'Pending'): ?>
        <a class="dropdown-item" href="start-visitsss.php?id=<?php echo $vr['id']; ?>" onclick="return confirm('Start this visit?')">
            <i class="ti ti-player-play me-1"></i> Start Visit
        </a>
    <?php elseif($s == 'Inprogress'): ?>
        <a class="dropdown-item" href="start-visitsss.php?id=<?php echo $vr['id']; ?>">
            <i class="ti ti-player-play me-1"></i> Continue Visit
        </a>
    <?php endif; ?>
    <a class="dropdown-item" href="patient-details.php?uin=<?php echo $vr['uin']; ?>">
        <i class="ti ti-user me-1"></i> View Patient
    </a>
</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                             <?php
                                endwhile;
                            else:
                            ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">No visits found</td></tr>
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