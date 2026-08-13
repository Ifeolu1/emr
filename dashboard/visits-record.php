<?php
include('staffsession_check.php');
include('db_conn.php');

$search    = isset($_GET['q'])    ? mysqli_real_escape_string($conn, trim($_GET['q'])) : '';
$date_from = isset($_GET['from']) ? mysqli_real_escape_string($conn, $_GET['from'])    : '';
$date_to   = isset($_GET['to'])   ? mysqli_real_escape_string($conn, $_GET['to'])      : '';
$status_f  = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

$where = "WHERE 1=1";
if($search)   $where .= " AND (v.fullname LIKE '%$search%' OR v.uin LIKE '%$search%' OR v.doctor LIKE '%$search%' OR v.visit_id LIKE '%$search%')";
if($date_from) $where .= " AND v.`date` >= '$date_from'";
if($date_to)   $where .= " AND v.`date` <= '$date_to'";
if($status_f)  $where .= " AND v.status = '$status_f'";

$result = mysqli_query($conn,
    "SELECT v.*, p.passport, p.gender, p.age, p.type, p.phone
     FROM visitemr v
     LEFT JOIN patientemr p ON p.uin = v.uin
     $where ORDER BY v.id DESC");
$total = mysqli_num_rows($result);
?>

<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">
    <title>Visit Records</title>
    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">
    <style>
    .patient-info{
        max-width: 150px;
        min-width: 0;
        flex: 1 1 auto;
    }

    .patient-info h6,
    .patient-info small{
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    </style>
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
                    <h1 class="page-title">Visit Records</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="recepdash.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Visit Records</li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                <div class="d-flex justify-content-end mb-3">
                    <a href="rebook-visit.php" class="btn btn-primary">
                        <i class="ti ti-plus me-1"></i>Book New Visit
                    </a>
                </div>

                <!-- Filters -->
                <form method="GET" class="mb-3">
                    <div class="card">
                        <div class="card-body pb-2">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3">
                                    <input type="text" name="q" class="form-control"
                                           placeholder="Search patient, doctor, visit ID..."
                                           value="<?php echo htmlspecialchars($search); ?>">
                                </div>
                                <div class="col-md-2">
                                    <input type="date" name="from" class="form-control"
                                           value="<?php echo htmlspecialchars($date_from); ?>"
                                           placeholder="From date">
                                </div>
                                <div class="col-md-2">
                                    <input type="date" name="to" class="form-control"
                                           value="<?php echo htmlspecialchars($date_to); ?>"
                                           placeholder="To date">
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-select">
                                        <option value="">All Statuses</option>
                                        <option value="Pending"    <?php if($status_f=='Pending')    echo 'selected'; ?>>Pending</option>
                                        <option value="Inprogress" <?php if($status_f=='Inprogress') echo 'selected'; ?>>In Progress</option>
                                        <option value="Completed"  <?php if($status_f=='Completed')  echo 'selected'; ?>>Completed</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="ti ti-filter me-1"></i>Filter
                                    </button>
                                </div>
                                <?php if($search || $date_from || $date_to || $status_f): ?>
                                <div class="col-md-1">
                                    <a href="visits-record.php" class="btn btn-outline-secondary w-100">
                                        <i class="ti ti-x"></i>
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Row -->
                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">All Visit Records<span class="badge bg-primary ms-2"><?php echo $total; ?></span></h3>
                            </div>
                            <div class="card-body">
                                <?php if($total > 0): ?>
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0">#</th>
                                                <th class="border-bottom-0">Visit ID</th>
                                                <th class="border-bottom-0">Patient</th>
                                                <th class="border-bottom-0">Doctor</th>
                                                <th class="border-bottom-0">Department</th>
                                                <th class="border-bottom-0">Reason</th>
                                                <th class="border-bottom-0">Visit Date</th>
                                                <th class="border-bottom-0">Status</th>
                                                <th class="border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 1;
                                            while($vr = mysqli_fetch_assoc($result)):
                                                $vs = $vr['status'];
                                                $vb = $vs=='Completed' ? 'bg-success'
                                                   : ($vs=='Inprogress' ? 'bg-info' : 'bg-warning');
                                            ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td>
                                                    <small class="fw-medium text-primary">
                                                        <?php echo htmlspecialchars($vr['visit_id']); ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <?php if(!empty($vr['passport'])): ?>
                                                        <img src="passport/<?php echo htmlspecialchars($vr['passport']); ?>"
                                                             class="rounded-circle" width="34" height="34"
                                                             style="object-fit:cover;">
                                                        <?php else: ?>
                                                        <span class="avatar avatar-sm bg-primary rounded-circle text-white fw-bold flex-shrink-0">
                                                            <?php echo strtoupper(substr($vr['fullname'],0,1)); ?>
                                                        </span>
                                                        <?php endif; ?>
                                                        <div class="patient-info">
                                                            <h6 class="mb-0 fs-14 fw-medium">
                                                                <?php echo htmlspecialchars($vr['fullname']); ?>
                                                            </h6>
                                                            <small class="text-muted"><?php echo htmlspecialchars($vr['uin']); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo htmlspecialchars($vr['doctor']); ?></td>
                                                <td>
                                                    <span class="badge bg-secondary">
                                                        <?php echo htmlspecialchars($vr['department']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php echo !empty($vr['reason'])
                                                        ? htmlspecialchars($vr['reason'])
                                                        : '<span class="text-muted">—</span>'; ?>
                                                </td>
                                                <td><?php echo date('jS M Y', strtotime($vr['date'])); ?></td>
                                                <td><span class="badge <?php echo $vb; ?>"><?php echo htmlspecialchars($vs); ?></span></td>
                                                <td>
                                                    <a href="patprofile.php?uin=<?php echo htmlspecialchars($vr['uin']); ?>"
                                                       class="btn btn-sm btn-primary">
                                                        <i class="ti ti-user me-1"></i>Profile
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="ti ti-clipboard-list fs-40 text-muted d-block mb-2"></i>
                                    <p class="text-muted">No visit records found</p>
                                    <a href="rebook-visit.php" class="btn btn-primary">
                                        <i class="ti ti-plus me-1"></i>Book a Visit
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