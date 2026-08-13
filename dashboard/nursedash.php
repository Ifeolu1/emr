<?php
include('staffsession_check.php');
include('db_conn.php');
$id = 1;
$sql = "SELECT * FROM staffemr WHERE id='$id'";
$result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
$rows = mysqli_fetch_array($result);

$nurse = $session_fullname;
$today = date('Y-m-d');

// Stats
$visits_today      = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM visitemr WHERE date='$today'"))['total'];

// Patients registered by this nurse today
$r1 = mysqli_fetch_row(mysqli_query(
    $conn,
    "SELECT COUNT(*) FROM patientemr WHERE `date`='$today'"
));
$registered_today = $r1[0];

// Total patients in hospital
$r2 = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM patientemr"));
$total_patients = $r2[0];

// Vitals recorded by this nurse today
$vitals_today = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM vitalemr WHERE staff_name='" . mysqli_real_escape_string($conn, $nurse) . "' AND `date`='$today'"))['total'];
$vitals_total = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM vitalemr WHERE staff_name='" . mysqli_real_escape_string($conn, $nurse) . "'"))['total'];

// All today's visits
$today_result = mysqli_query($conn, "SELECT v.*, p.passport, p.age, p.gender FROM visitemr v LEFT JOIN patientemr p ON v.uin=p.uin WHERE v.date='$today' ORDER BY v.id DESC");

// Vitals recently recorded by this nurse
$recent_vitals = mysqli_query($conn, "SELECT * FROM vitalemr WHERE staff_name='" . mysqli_real_escape_string($conn, $nurse) . "' ORDER BY id DESC LIMIT 5");

// Nurse profile
$nurse_profile = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM staffemr WHERE fullname='" . mysqli_real_escape_string($conn, $nurse) . "' LIMIT 1"));

// Visits booked today
$r4 = mysqli_fetch_row(mysqli_query(
    $conn,
    "SELECT COUNT(*) FROM visitemr WHERE `date`='$today'"
));
$visits_today = $r4[0];

// Appointments booked today
$r5 = mysqli_fetch_row(mysqli_query(
    $conn,
    "SELECT COUNT(*) FROM appemr WHERE `date`='$today'"
));
$appts_today = $r5[0];

// ── Today's registered patients 
$today_patients = mysqli_query(
    $conn,
    "SELECT * FROM patientemr WHERE `date`='$today' ORDER BY id DESC LIMIT 10"
);

// ── Recent visits booked
$recent_visits = mysqli_query(
    $conn,
    "SELECT * FROM visitemr WHERE `date`='$today' AND booked_by='" . mysqli_real_escape_string($conn, $nurse) . "' ORDER BY id DESC LIMIT 10"
);

// ── Recent appointments booked
$recent_appts = mysqli_query(
    $conn,
    "SELECT * FROM appemr ORDER BY id DESC LIMIT 5"
);

// Patients with visit today but no vitals recorded
$pending_vitals = mysqli_query(
    $conn,
    "SELECT v.fullname, v.uin, v.doctor, v.department, v.visit_id
     FROM visitemr v
     LEFT JOIN vitalemr vi ON v.uin = vi.uin AND vi.date = '$today'
     WHERE v.date = '$today' AND vi.id IS NULL
     ORDER BY v.id ASC"
);
$pending_vitals_count = mysqli_num_rows($pending_vitals);
?>
<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">
    <title>Nurse Dashboard</title>
    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        .stat-card {
            border-radius: 16px;
            border: none;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(0, 0, 0, .10);
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-value {
            font-size: 30px;
            font-weight: 800;
            line-height: 1.1;
        }

        .stat-label {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a2e;
        }

        .visit-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #f1f5ff;
        }

        .visit-row:last-child {
            border-bottom: none;
        }

        .visit-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #e0e7ff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6366f1;
            font-size: 16px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .visit-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .visit-badge {
            font-size: 11px;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 500;
        }

        .profile-card {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            border-radius: 16px;
            color: #fff;
            padding: 24px;
        }

        .queue-number {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #e0e7ff;
            color: #6366f1;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .vital-badge {
            background: #f1f5ff;
            color: #374151;
            border-radius: 8px;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 600;
        }
    </style>
</head>

<body class="app sidebar-mini ltr light-mode">
    <?php include("nursemenu.php"); ?>

    <div class="main-content app-content mt-0">
        <div class="side-app">
            <div class="main-container container-fluid">

                <!-- PAGE HEADER -->
                <div class="page-header">
                </div>
                <div>
                    <h1 class="page-title mb-1">
                        <?php
                        date_default_timezone_set("Africa/Lagos");
                        $hour = (int)date("H");
                        $greet = $hour >= 5 && $hour < 12 ? "Good Morning" : ($hour >= 12 && $hour < 17 ? "Good Afternoon" : ($hour >= 17 && $hour < 21 ? "Good Evening" : "Good Night"));
                        echo "$greet, $session_fullname";
                        ?>
                    </h1>
                    <p class="mb-0 text-muted fw-semibold">
    Nurse &nbsp;|&nbsp;
    You have registered <strong class="text-dark"><?php echo $registered_today; ?></strong> patient(s) today
</p>

                </div>
                <div>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="nursedash.php">Home</a></li>
                        <li class="breadcrumb-item active">Nurse Dashboard</li>
                    </ol>
                </div>

                <!-- ROW 1 — STAT CARDS -->
                <div class="row g-3 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="card mb-0">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="avatar bg-primary rounded-circle flex-shrink-0">
                                    <i class="ti ti-user-plus fs-20"></i>
                                </span>
                                <div>
                                    <p class="mb-1 text-muted fs-13">Registered Today</p>
                                    <h4 class="mb-0 fw-bold"><?php echo $registered_today; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card mb-0">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="avatar bg-success rounded-circle flex-shrink-0">
                                    <i class="ti ti-users fs-20"></i>
                                </span>
                                <div>
                                    <p class="mb-1 text-muted fs-13">Total Patients</p>
                                    <h4 class="mb-0 fw-bold"><?php echo $total_patients; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card mb-0">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="avatar bg-warning rounded-circle flex-shrink-0">
                                    <i class="ti ti-heartbeat fs-20"></i>
                                </span>
                                <div>
                                    <p class="mb-1 text-muted fs-13">Vitals Taken Today</p>
                                    <h4 class="mb-0 fw-bold"><?php echo $vitals_today; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card mb-0">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="avatar bg-info rounded-circle flex-shrink-0">
                                    <i class="ti ti-e-passport fs-20"></i>
                                </span>
                                <div>
                                    <p class="mb-1 text-muted fs-13">Visits Today</p>
                                    <h4 class="mb-0 fw-bold"><?php echo $visits_today; ?></h4>
    <?php if ($pending_vitals_count > 0): ?>
        <small class="text-danger"><?php echo $pending_vitals_count; ?> pending vitals</small>
    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Today's Registered Patients -->
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">
                            Patients Registered Today
                            <span class="badge bg-danger ms-2"><?php echo $registered_today; ?></span>
                        </h5>
                        <a href="all-patients-list.php" class="btn btn-sm btn-white">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive table-nowrap">
                            <table class="table mb-0 border">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Patient</th>
                                        <th>Gender</th>
                                        <th>Age</th>
                                        <th>Type</th>
                                        <th>Phone</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($today_patients) > 0):
                                        $i = 1;
                                        while ($tp = mysqli_fetch_assoc($today_patients)):
                                    ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <?php if (!empty($tp['passport'])): ?>
                                                            <img src="passport/<?php echo $tp['passport']; ?>"
                                                                class="rounded-circle" width="36" height="36"
                                                                style="object-fit:cover;">
                                                        <?php else: ?>
                                                            <span class="avatar avatar-sm bg-primary rounded-circle text-white fw-bold">
                                                                <?php echo strtoupper(substr($tp['fullname'], 0, 1)); ?>
                                                            </span>
                                                        <?php endif; ?>
                                                        <div>
                                                            <h6 class="fs-14 mb-0 fw-medium"><?php echo htmlspecialchars($tp['fullname']); ?></h6>
                                                            <small class="text-muted"><?php echo $tp['uin']; ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo $tp['gender']; ?></td>
                                                <td><?php echo $tp['age']; ?> yrs</td>
                                                <td><?php echo $tp['type']; ?></td>
                                                <td><?php echo $tp['phone']; ?></td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        <a href="../dashboard/patient-details.php?uin=<?php echo $tp['uin']; ?>"
                                                            class="btn btn-xs btn-sm btn-outline-primary">
                                                            <i class="ti ti-eye"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                        endwhile;
                                    else:
                                        ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">No patients registered today</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Bottom Row: Visits + Appointments -->
                <div class="row g-4">

                    <!-- Today's Visits -->
                    <div class="col-xl-6">
                        <div class="card mb-0 h-100">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <h5 class="mb-0">Today's Visits
                                    <span class="badge bg-danger ms-2"><?php echo $visits_today; ?></span>
                                </h5>
                                <a href="book-visit.php" class="btn btn-sm btn-primary">
                                    <i class="ti ti-plus me-1"></i>New Visit
                                </a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <?php
                                            if (mysqli_num_rows($recent_visits) > 0):
                                                while ($rv = mysqli_fetch_assoc($recent_visits)):
                                                    $vs = $rv['status'];
                                                    $vb = $vs == 'Completed' ? 'badge-soft-success' : ($vs == 'Inprogress' ? 'badge-soft-info' : 'badge-soft-warning');
                                            ?>
                                                    <tr>
                                                        <td>
                                                            <h6 class="fs-13 mb-0 fw-semibold"><?php echo htmlspecialchars($rv['fullname']); ?></h6>
                                                            <p class="fs-12 mb-0 text-muted">
                                                                <?php echo $rv['doctor']; ?> &bull; <?php echo $rv['department']; ?>
                                                            </p>
                                                        </td>
                                                        <td class="text-center">
                                                            <p class="fs-12 mb-0 text-muted"><?php echo $rv['visit_id']; ?></p>
                                                        </td>
                                                        <td class="text-end">
                                                            <span class="badge <?php echo $vb; ?>"><?php echo $vs; ?></span>
                                                        </td>
                                                    </tr>
                                                <?php
                                                endwhile;
                                            else:
                                                ?>
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted py-3">No visits today</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Appointments -->
                    <div class="col-xl-6">
                        <div class="card mb-0 h-100">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <h5 class="mb-0">Recent Appointments
                                    <span class="badge bg-danger ms-2"><?php echo $appts_today; ?></span>
                                </h5>
                                <a href="book-appointment.php" class="btn btn-sm btn-primary">
                                    <i class="ti ti-plus me-1"></i>New
                                </a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <?php
                                            if (mysqli_num_rows($recent_appts) > 0):
                                                while ($ra = mysqli_fetch_assoc($recent_appts)):
                                                    $as = $ra['status'];
                                                    $ab = $as == 'Completed' ? 'badge-soft-success' : ($as == 'Cancelled' ? 'badge-soft-danger' : 'badge-soft-warning');
                                            ?>
                                                    <tr>
                                                        <td>
                                                            <h6 class="fs-13 mb-0 fw-semibold"><?php echo htmlspecialchars($ra['fullname']); ?></h6>
                                                            <p class="fs-12 mb-0 text-muted">
                                                                <?php echo $ra['sed']; ?> &bull;
                                                                <?php echo date('jS M Y', strtotime($ra['appdate'])); ?>
                                                            </p>
                                                        </td>
                                                        <td class="text-end">
                                                            <span class="badge <?php echo $ab; ?>"><?php echo $as; ?></span>
                                                        </td>
                                                    </tr>
                                                <?php
                                                endwhile;
                                            else:
                                                ?>
                                                <tr>
                                                    <td colspan="2" class="text-center text-muted py-3">No appointments found</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <footer class="footer">
            <div class="container">
                <div class="row align-items-center flex-row-reverse">
                    <div class="col-md-12 col-sm-12 text-center">
                        Copyright © <span id="year"></span> <a href="javascript:void(0)">IFE EMR</a>. Designed with <span class="fa fa-heart text-danger"></span> by <a href="javascript:void(0)"> Ifeoluwa </a> All rights reserved.
                    </div>
                </div>
            </div>
        </footer>
        <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/plugins/bootstrap/js/popper.min.js"></script>
        <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
        <script src="assets/plugins/sidebar/sidebar.js"></script>
        <script src="assets/plugins/p-scroll/perfect-scrollbar.js"></script>
        <script src="assets/plugins/p-scroll/pscroll.js"></script>
        <script src="assets/plugins/p-scroll/pscroll-1.js"></script>
        <script src="assets/plugins/sidemenu/sidemenu.js"></script>
        <script src="assets/js/themeColors.js"></script>
        <script src="assets/js/custom.js"></script>
        <script src="assets/js/custom-swicher.js"></script>
        <script src="assets/switcher/js/switcher.js"></script>
        <script>
            document.getElementById('year').textContent = new Date().getFullYear();
        </script>
</body>

</html>