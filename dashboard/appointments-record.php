<?php
include('staffsession_check.php');
include('db_conn.php');

$today  = date('Y-m-d');
$search = isset($_GET['q'])    ? mysqli_real_escape_string($conn, trim($_GET['q'])) : '';
$date_f = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date'])    : $today;

$where = "WHERE a.`date` = '$date_f'";
if($search) $where .= " AND (a.fullname LIKE '%$search%' OR a.uin LIKE '%$search%' OR a.sed LIKE '%$search%')";

$result = mysqli_query($conn,
    "SELECT a.*, p.passport, p.gender, p.age, p.phone, p.type
     FROM appemr a
     LEFT JOIN patientemr p ON p.uin = a.uin
     $where ORDER BY a.id DESC");
$total = mysqli_num_rows($result);
?>

<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">
    <title>Appointments</title>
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
                    <h1 class="page-title">Appointments</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="recepdash.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Appointments</li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                <div class="d-flex justify-content-end mb-3">
                    <span class="badge bg-info fs-13 px-3 py-2">
                        <i class="ti ti-info-circle me-1"></i>
                        View Only — Appointments are booked by doctors
                    </span>
                </div>

                <!-- Filters -->
                <form method="GET" class="mb-3">
                    <div class="card">
                        <div class="card-body pb-2">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-4">
                                    <input type="text" name="q" class="form-control"
                                           placeholder="Search patient, doctor..."
                                           value="<?php echo htmlspecialchars($search); ?>">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fs-12 text-muted mb-1">Appointment Date</label>
                                    <input type="date" name="date" class="form-control"
                                           value="<?php echo htmlspecialchars($date_f); ?>">
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="ti ti-filter me-1"></i>Filter
                                    </button>
                                </div>
                                <div class="col-md-2">
                                    <a href="appointments-record.php" class="btn btn-outline-secondary w-100">
                                        Today
                                    </a>
                                </div>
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
                                    Appointments for
                                    <span class="text-primary"><?php echo date('jS M Y', strtotime($date_f)); ?></span>
                                    <span class="badge bg-info ms-2"><?php echo $total; ?></span>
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
                                                <th class="border-bottom-0">Doctor</th>
                                                <th class="border-bottom-0">Mode</th>
                                                <th class="border-bottom-0">Reason</th>
                                                <th class="border-bottom-0">Notes</th>
                                                <th class="border-bottom-0">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 1;
                                            while($ap = mysqli_fetch_assoc($result)):
                                                $as = $ap['status'];
                                                $ab = $as=='Completed' ? 'bg-success'
                                                   : ($as=='Cancelled' ? 'bg-danger' : 'bg-warning');
                                            ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <?php if(!empty($ap['passport'])): ?>
                                                        <img src="passport/<?php echo htmlspecialchars($ap['passport']); ?>"
                                                             class="rounded-circle" width="36" height="36"
                                                             style="object-fit:cover;">
                                                        <?php else: ?>
                                                        <span class="avatar avatar-sm bg-info rounded-circle text-white fw-bold flex-shrink-0">
                                                            <?php echo strtoupper(substr($ap['fullname'],0,1)); ?>
                                                        </span>
                                                        <?php endif; ?>
                                                        <div class="patient-info">
                                                            <h6 class="mb-0 fs-14 fw-medium">
                                                                <?php echo htmlspecialchars($ap['fullname']); ?>
                                                            </h6>
                                                            <small class="text-muted"><?php echo htmlspecialchars($ap['uin']); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <h6 class="mb-0 fs-13 fw-semibold text-primary">
                                                        Dr. <?php echo htmlspecialchars($ap['doctor']); ?>
                                                    </h6>
                                                    <small class="text-muted">
                                                        <?php echo htmlspecialchars($ap['gender']); ?>,
                                                        <?php echo htmlspecialchars($ap['age']); ?>yrs
                                                        &bull; <?php echo htmlspecialchars($ap['type']); ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">
                                                        <?php echo htmlspecialchars($ap['consultation_mode']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php echo !empty($ap['reason'])
                                                        ? htmlspecialchars($ap['reason'])
                                                        : '<span class="text-muted">—</span>'; ?>
                                                </td>
                                                <td style="max-width:150px;">
                                                    <small class="text-muted text-truncate d-block">
                                                        <?php echo !empty($ap['note'])
                                                            ? htmlspecialchars($ap['note'])
                                                            : '—'; ?>
                                                    </small>
                                                </td>
                                                <td><span class="badge <?php echo $ab; ?>"><?php echo htmlspecialchars($as); ?></span></td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="ti ti-calendar-check fs-40 text-muted d-block mb-2"></i>
                                    <h5 class="fw-semibold">No Appointments</h5>
                                    <p class="text-muted">
                                        No appointments found for <?php echo date('jS F Y', strtotime($date_f)); ?>
                                    </p>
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