<?php
include('staffsession_check.php');
include('db_conn.php');

$search    = isset($_GET['q'])    ? mysqli_real_escape_string($conn, trim($_GET['q'])) : '';
$date_from = isset($_GET['from']) ? mysqli_real_escape_string($conn, $_GET['from'])    : '';
$date_to   = isset($_GET['to'])   ? mysqli_real_escape_string($conn, $_GET['to'])      : '';
$status_f  = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

$where = "WHERE l.staff_role='Walk-In Request'";
if($search)    $where .= " AND (l.fullname LIKE '%$search%' OR l.uin LIKE '%$search%' OR l.lab_name LIKE '%$search%')";
if($date_from) $where .= " AND l.`date` >= '$date_from'";
if($date_to)   $where .= " AND l.`date` <= '$date_to'";
if($status_f)  $where .= " AND l.status = '$status_f'";

$result = mysqli_query($conn,
    "SELECT l.*, p.passport FROM labemr l
     LEFT JOIN patientemr p ON p.uin = l.uin
     $where ORDER BY l.id DESC");
$total = mysqli_num_rows($result);

// Stats
$today = date('Y-m-d');

$q1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM labemr WHERE staff_role='Walk-In Request' AND status='pending'");
$row1 = mysqli_fetch_assoc($q1);
$s1 = $row1['total'];

$q2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM labemr WHERE staff_role='Walk-In Request' AND status='inprogress'");
$row2 = mysqli_fetch_assoc($q2);
$s2 = $row2['total'];

$q3 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM labemr WHERE staff_role='Walk-In Request' AND status='completed'");
$row3 = mysqli_fetch_assoc($q3);
$s3 = $row3['total'];
?>

<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">
    <title>Walk-In Lab Status</title>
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
                    <h1 class="page-title">Walk-In Lab Requests</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="recepdash.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Walk-In Lab Status</li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                <div class="d-flex justify-content-end mb-3">
                    <a href="lab-only-request.php" class="btn btn-danger">
                        <i class="ti ti-plus me-1"></i>New Lab Request
                    </a>
                </div>

                <!-- Stats -->
                <div class="row row-sm mb-4">
                    <div class="col-md-4">
                        <div class="card mb-0">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="avatar bg-warning rounded-circle">
                                    <i class="ti ti-clock fs-20"></i>
                                </span>
                                <div>
                                    <p class="mb-0 text-muted fs-13">Pending</p>
                                    <h4 class="mb-0 fw-bold text-warning"><?php echo $s1; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-0">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="avatar bg-info rounded-circle">
                                    <i class="ti ti-loader fs-20"></i>
                                </span>
                                <div>
                                    <p class="mb-0 text-muted fs-13">In Progress</p>
                                    <h4 class="mb-0 fw-bold text-info"><?php echo $s2; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-0">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="avatar bg-success rounded-circle">
                                    <i class="ti ti-circle-check fs-20"></i>
                                </span>
                                <div>
                                    <p class="mb-0 text-muted fs-13">Completed</p>
                                    <h4 class="mb-0 fw-bold text-success"><?php echo $s3; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <form method="GET" class="mb-3">
                    <div class="card">
                        <div class="card-body pb-2">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3">
                                    <input type="text" name="q" class="form-control"
                                           placeholder="Search patient or test name..."
                                           value="<?php echo htmlspecialchars($search); ?>">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fs-12 text-muted mb-1">From</label>
                                    <input type="date" name="from" class="form-control"
                                           value="<?php echo htmlspecialchars($date_from); ?>">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fs-12 text-muted mb-1">To</label>
                                    <input type="date" name="to" class="form-control"
                                           value="<?php echo htmlspecialchars($date_to); ?>">
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-select">
                                        <option value="">All Statuses</option>
                                        <option value="pending"    <?php if($status_f=='pending')    echo 'selected'; ?>>Pending</option>
                                        <option value="inprogress" <?php if($status_f=='inprogress') echo 'selected'; ?>>In Progress</option>
                                        <option value="completed"  <?php if($status_f=='completed')  echo 'selected'; ?>>Completed</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="ti ti-filter me-1"></i>Filter
                                    </button>
                                </div>
                                <?php if($search || $date_from || $date_to || $status_f): ?>
                                <div class="col-md-1">
                                    <a href="walkin-lab-status.php" class="btn btn-outline-secondary w-100">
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
                                <h3 class="card-title">
                                    Walk-In Lab Requests
                                    <span class="badge bg-danger ms-2"><?php echo $total; ?></span>
                                </h3>
                            </div>
                            <div class="card-body">
                                <?php if($total > 0): ?>
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0">#</th>
                                                <th class="border-bottom-0">Patient</th>
                                                <th class="border-bottom-0">Test Name</th>
                                                <th class="border-bottom-0">Result Type</th>
                                                <th class="border-bottom-0">Expected Date</th>
                                                <th class="border-bottom-0">Requested</th>
                                                <th class="border-bottom-0">Status</th>
                                                <th class="border-bottom-0">Result</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 1;
                                            while($wl = mysqli_fetch_assoc($result)):
                                                $ls  = $wl['status'];
                                                $lbg = $ls=='completed' ? 'bg-success'
                                                     : ($ls=='inprogress' ? 'bg-info' : 'bg-warning');

                                                // Check if expected date is overdue
                                                $is_overdue = (!empty($wl['expected_date'])
                                                    && $wl['expected_date'] != '0000-00-00'
                                                    && $ls != 'completed'
                                                    && strtotime($wl['expected_date']) < time());
                                            ?>
                                            <tr <?php if($is_overdue) echo 'class="table-warning"'; ?>>
                                                <td><?php echo $i++; ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <?php if(!empty($wl['passport'])): ?>
                                                        <img src="passport/<?php echo htmlspecialchars($wl['passport']); ?>"
                                                             class="rounded-circle" width="36" height="36"
                                                             style="object-fit:cover;">
                                                        <?php else: ?>
                                                        <span class="avatar avatar-sm bg-danger rounded-circle text-white fw-bold flex-shrink-0">
                                                            <?php echo strtoupper(substr($wl['fullname'],0,1)); ?>
                                                        </span>
                                                        <?php endif; ?>
                                                        <div class="patient-info">
                                                            <h6 class="mb-0 fs-14 fw-medium">
                                                                <?php echo htmlspecialchars($wl['fullname']); ?>
                                                            </h6>
                                                            <small class="text-muted">Walk-In</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><strong><?php echo htmlspecialchars($wl['lab_name']); ?></strong></td>
                                                <td>
                                                    <span class="badge <?php echo $wl['result_type']=='Instant' ? 'bg-success' : 'bg-info'; ?>">
                                                        <?php echo htmlspecialchars($wl['result_type']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if(!empty($wl['expected_date']) && $wl['expected_date'] != '0000-00-00'): ?>
                                                    <span class="<?php echo $is_overdue ? 'text-danger fw-semibold' : ''; ?>">
                                                        <?php echo date('jS M Y', strtotime($wl['expected_date'])); ?>
                                                        <?php if($is_overdue): ?>
                                                        <span class="badge bg-danger ms-1">Overdue</span>
                                                        <?php endif; ?>
                                                    </span>
                                                    <?php else: ?>
                                                    <span class="text-muted">Instant</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo date('jS M Y', strtotime($wl['date'])); ?></td>
                                                <td>
                                                    <span class="badge <?php echo $lbg; ?>">
                                                        <?php echo ucfirst($ls); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if($ls == 'completed'): ?>
                                                        <?php if(!empty($wl['result_file'])): ?>
                                                        <a href="uploads/lab_results/<?php echo htmlspecialchars($wl['result_file']); ?>"
                                                           target="_blank"
                                                           class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1">
                                                            <i class="ti ti-file-download"></i>
                                                            View Result
                                                        </a>
                                                        <?php endif; ?>
                                                        <?php if(!empty($wl['result_notes'])): ?>
                                                        <br><small class="text-muted">
                                                            <?php echo htmlspecialchars($wl['result_notes']); ?>
                                                        </small>
                                                        <?php endif; ?>
                                                        <br>
                                                        <span class="badge bg-success fs-11">
                                                            <i class="ti ti-check me-1"></i>
                                                            Ready — Inform patient
                                                        </span>
                                                    <?php elseif($ls == 'inprogress'): ?>
                                                        <span class="text-info fs-12">Processing...</span>
                                                    <?php else: ?>
                                                        <span class="text-warning fs-12">Awaiting lab</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="ti ti-test-pipe fs-40 text-muted d-block mb-2"></i>
                                    <p class="text-muted">No walk-in lab requests found</p>
                                    <a href="lab-only-request.php" class="btn btn-danger">
                                        <i class="ti ti-plus me-1"></i>New Lab Request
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