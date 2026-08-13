<?php
include('staffsession_check.php');
include('db_conn.php');
$id = 1;
$sql = "SELECT * FROM staffemr WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$rows = mysqli_fetch_assoc($result);

$doctor = $rows['fullname'];
$today  = date('Y-m-d');

// My Stats
$my_visits_today   = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM visitemr WHERE doctor='".mysqli_real_escape_string($conn,$doctor)."' AND date='$today'"))['total'];
$my_visits_total   = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM visitemr WHERE doctor='".mysqli_real_escape_string($conn,$doctor)."'"))['total'];
$my_pending        = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM visitemr WHERE doctor='".mysqli_real_escape_string($conn,$doctor)."' AND status='Pending'"))['total'];
$my_inprogress     = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM visitemr WHERE doctor='".mysqli_real_escape_string($conn,$doctor)."' AND status='Inprogress'"))['total'];
$my_completed      = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM visitemr WHERE doctor='".mysqli_real_escape_string($conn,$doctor)."' AND status='Completed'"))['total'];
$my_prescriptions  = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(DISTINCT visit_id) as total FROM prescriptionemr WHERE doctor='".mysqli_real_escape_string($conn,$doctor)."'"))['total'];

// Unique patients I've seen
$my_patients = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(DISTINCT uin) as total FROM visitemr WHERE doctor='".mysqli_real_escape_string($conn,$doctor)."'"))['total'];

// Monthly visits (my own)
$months_labels = []; $months_data = [];
for ($i = 5; $i >= 0; $i--) {
    $m     = date('Y-m', strtotime("-$i months"));
    $label = date('M', strtotime("-$i months"));
    $count = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM visitemr WHERE doctor='".mysqli_real_escape_string($conn,$doctor)."' AND DATE_FORMAT(date,'%Y-%m')='$m'"))['total'];
    $months_labels[] = $label;
    $months_data[]   = $count;
}

// My recent visits
$my_visits_result = mysqli_query($conn, "SELECT v.*, p.passport, p.age, p.gender, p.bg FROM visitemr v LEFT JOIN patientemr p ON v.uin=p.uin WHERE v.doctor='".mysqli_real_escape_string($conn,$doctor)."' ORDER BY FIELD(v.status,'Pending','Inprogress','Completed'), v.id DESC LIMIT 8");

// My recent prescriptions
$my_presc_result = mysqli_query($conn, "SELECT * FROM prescriptionemr WHERE doctor='".mysqli_real_escape_string($conn,$doctor)."' AND med_name != '' ORDER BY id DESC LIMIT 6");

$r2 = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM appemr WHERE sed='$session_fullname'"));
$total_appts = $r2[0];

// ── Recent appointments
$appt_result = mysqli_query($conn, "SELECT * FROM appemr WHERE sed='$session_fullname' ORDER BY id DESC LIMIT 5");


// ── Recent lab results from my patients ───────────────────────────────────
$lab_result = mysqli_query($conn, "SELECT * FROM labemr WHERE staff_role='$session_fullname' ORDER BY id DESC LIMIT 5");
?>
<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">
    <title>Doctor Dashboard</title>
    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">
    <style>
        .stat-card { border-radius:16px;border:none;transition:transform .2s,box-shadow .2s; }
        .stat-card:hover { transform:translateY(-3px);box-shadow:0 8px 28px rgba(0,0,0,.10); }
        .stat-icon { width:54px;height:54px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:22px; }
        .stat-value { font-size:30px;font-weight:800;line-height:1.1; }
        .stat-label { font-size:13px;color:#6b7280;font-weight:500; }
        .section-title { font-size:16px;font-weight:700;color:#1a1a2e; }
        .visit-row { display:flex;align-items:center;gap:12px;padding:11px 0;border-bottom:1px solid #f1f5ff; }
        .visit-row:last-child { border-bottom:none; }
        .visit-avatar { width:42px;height:42px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;color:#6366f1;font-size:16px;flex-shrink:0;overflow:hidden; }
        .visit-avatar img { width:100%;height:100%;object-fit:cover; }
        .visit-badge { font-size:11px;padding:3px 10px;border-radius:20px;font-weight:500; }
        .profile-card { background:linear-gradient(135deg,#6366f1 0%,#818cf8 100%);border-radius:16px;color:#fff;padding:24px; }
        .presc-row { display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #f1f5ff; }
        .presc-row:last-child { border-bottom:none; }
        .med-badge { background:#e0e7ff;color:#6366f1;border-radius:8px;padding:3px 10px;font-size:12px;font-weight:600; }
    </style>
</head>
<body class="app sidebar-mini ltr light-mode">
<?php include("docmenu.php"); ?>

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
                $greet = $hour>=5&&$hour<12?"Good Morning":($hour>=12&&$hour<17?"Good Afternoon":($hour>=17&&$hour<21?"Good Evening":"Good Night"));
                echo "$greet, Dr. $doctor";
            ?>
            </h1>
           
            <p class="text-muted mb-0 fw-semibold" style="font-size:15px;">
                You have <strong><?php echo $my_visits_today; ?></strong> visit(s) today.
                <a href="my-visits.php" class="text-primary fw-semibold">View Details</a>
            </p>
        </div>
        <div><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="docdash.php">Home</a></li>
            <li class="breadcrumb-item active">Doctor Dashboard</li>
        </ol></div>

    <!-- ROW 1 — STAT CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#e0e7ff;color:#6366f1;"><i class="fe fe-users"></i></div>
                    <div>
                        <div class="stat-value" style="color:#6366f1;"><?php echo $my_patients; ?></div>
                        <div class="stat-label">My Patients</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#dcfce7;color:#22c55e;"><i class="fe fe-calendar"></i></div>
                    <div>
                        <div class="stat-value" style="color:#22c55e;"><?php echo $my_visits_today; ?></div>
                        <div class="stat-label">Visits Today</div>
                    </div>
                </div>
                <div class="mt-2" style="font-size:12px;color:#6b7280;">All time: <strong><?php echo $my_visits_total; ?></strong></div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#fef9c3;color:#f59e0b;"><i class="fe fe-clock"></i></div>
                    <div>
                        <div class="stat-value" style="color:#f59e0b;"><?php echo $my_pending; ?></div>
                        <div class="stat-label">Pending Visits</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#fef9c3;color:#f59e0b;"><i class="fe fe-calendar"></i></div>
                    <div>
                        <div class="stat-value" style="color:#f59e0b;"><?php echo $total_appts; ?></div>
                        <div class="stat-label">Total Appointments</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#e0f2fe;color:#0ea5e9;"><i class="fe fe-file-text"></i></div>
                    <div>
                        <div class="stat-value" style="color:#0ea5e9;"><?php echo $my_prescriptions; ?></div>
                        <div class="stat-label">Prescriptions Written</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 2 — MY RECENT PRESCRIPTIONS -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="section-title mb-0">My Recent Prescriptions</h5>
                    <a href="my-prescriptions.php" class="btn btn-sm btn-primary px-3">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" style="font-size:13px;">
                            <thead style="background:#f8f9ff;">
                                <tr>
                                    <th style="font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;padding:10px 16px;border:none;">Patient</th>
                                    <th style="font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;padding:10px;border:none;">Medicine</th>
                                    <th style="font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;padding:10px;border:none;">Dosage</th>
                                    <th style="font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;padding:10px;border:none;">Duration</th>
                                    <th style="font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;padding:10px;border:none;">Frequency</th>
                                    <th style="font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;padding:10px;border:none;">Timing</th>
                                    <th style="font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;padding:10px;border:none;">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php while ($pr = mysqli_fetch_array($my_presc_result)): ?>
                                <tr style="border-color:#f1f5ff;">
                                    <td style="padding:10px 16px;vertical-align:middle;">
                                        <div style="font-weight:600;"><?php echo htmlspecialchars($pr['fullname']); ?></div>
                                        <div style="font-size:11px;color:#9ca3af;"><?php echo htmlspecialchars($pr['uin']); ?></div>
                                    </td>
                                    <td style="padding:10px;vertical-align:middle;"><span class="med-badge"><?php echo htmlspecialchars($pr['med_name']); ?></span></td>
                                    <td style="padding:10px;vertical-align:middle;"><?php echo htmlspecialchars($pr['dosage']); ?> mg</td>
                                    <td style="padding:10px;vertical-align:middle;"><?php echo htmlspecialchars($pr['duration']); ?> days</td>
                                    <td style="padding:10px;vertical-align:middle;"><?php echo htmlspecialchars($pr['frequency']); ?></td>
                                    <td style="padding:10px;vertical-align:middle;"><?php echo htmlspecialchars($pr['timing']); ?></td>
                                    <td style="padding:10px;vertical-align:middle;color:#9ca3af;"><?php echo date('d M Y', strtotime($pr['date'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 3 — PROFILE + VISIT STATUS + CHART -->
    <div class="row g-3 mb-4">

        <!-- My Visits List -->
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="section-title mb-0">My Visits</h5>
                    <a href="my-visits.php" class="btn btn-sm btn-primary px-3">All Visits</a>
                </div>
                <div class="card-body py-1">
                <?php while ($rv = mysqli_fetch_array($my_visits_result)):
                    $s = $rv['status'];
                    $bc = $s=='Completed'?'success':($s=='Inprogress'?'primary':'warning');
                    $has_photo = !empty($rv['passport']) && file_exists("passport/".$rv['passport']);
                ?>
                <div class="visit-row">
                    <div class="visit-avatar">
                        <?php if ($has_photo): ?>
                            <img src="passport/<?php echo htmlspecialchars($rv['passport']); ?>">
                        <?php else: ?>
                            <i class="fe fe-user"></i>
                        <?php endif; ?>
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-size:14px;font-weight:600;color:#1a1a2e;"><?php echo htmlspecialchars($rv['fullname']); ?></div>
                        <div style="font-size:12px;color:#9ca3af;">
                            <?php echo htmlspecialchars($rv['department']); ?> ·
                            <?php echo date('d M Y', strtotime($rv['date'])); ?>
                            <?php if (!empty($rv['age'])): ?> · <?php echo $rv['age']; ?>yrs / <?php echo $rv['gender']; ?><?php endif; ?>
                        </div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <span class="badge bg-<?php echo $bc; ?>-transparent text-<?php echo $bc; ?> visit-badge d-block mb-1"><?php echo $s; ?></span>
                        <?php if (!empty($rv['bg'])): ?>
                        <span style="font-size:11px;background:#f1f5ff;color:#6366f1;border-radius:8px;padding:2px 8px;"><?php echo $rv['bg']; ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($s=='Pending'||$s=='Inprogress'): ?>
                    <a href="start-visitsss.php?id=<?php echo $rv['id']; ?>" class="btn btn-sm btn-soft-primary border-0 rounded-circle flex-shrink-0" style="width:32px;height:32px;padding:0;display:flex;align-items:center;justify-content:center;" title="Start Visit">
                        <i class="fe fe-arrow-right"></i>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
                </div>
            </div>
        </div>

        <!-- Monthly Chart -->
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header"><h5 class="section-title mb-0">My Monthly Visits</h5></div>
                <div class="card-body d-flex align-items-center">
                    <canvas id="myMonthlyChart"></canvas>
                </div>
            </div>
        </div>

    </div>
    <!-- ROW 2 END -->

    

     <!-- Bottom Row: Appointments + Lab Results -->
            <div class="row g-4">

             <!-- My Appointments -->
                <div class="col-xl-6">
                    <div class="card mb-0 h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Recent Appointments</h5>
                            <a href="my-appointments.php" class="btn btn-sm btn-white">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <tbody>
                                    <?php
                                    if(mysqli_num_rows($appt_result) > 0):
                                        while($ap = mysqli_fetch_assoc($appt_result)):
                                            $as = $ap['status'];
$ab = $as == 'Completed' ? 'bg-success' : ($as == 'Cancelled' ? 'bg-danger' : 'bg-warning text-dark');
                                            $pp2 = mysqli_fetch_assoc(mysqli_query($conn,
                                                "SELECT passport FROM patientemr WHERE uin='" . mysqli_real_escape_string($conn, $ap['uin']) . "'"));
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if($pp2 && !empty($pp2['passport'])): ?>
                                                <img src="passport/<?php echo $pp2['passport']; ?>"
                                                     class="rounded" width="36" height="36"
                                                     style="object-fit:cover;">
                                                <?php else: ?>
                                                <span class="avatar avatar-sm bg-primary rounded text-white fw-bold">
                                                    <?php echo strtoupper(substr($ap['fullname'],0,1)); ?>
                                                </span>
                                                <?php endif; ?>
                                                <div>
                                                    <h6 class="fs-13 mb-0 fw-semibold"><?php echo htmlspecialchars($ap['fullname']); ?></h6>
                                                    <p class="fs-12 mb-0 text-muted"><?php echo date('jS M Y', strtotime($ap['appdate'])); ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge <?php echo $ab; ?>"><?php echo $as; ?></span>
                                        </td>
                                    </tr>
                                    <?php
                                        endwhile;
                                    else:
                                    ?>
                                    <tr><td class="text-center text-muted py-3">No appointments found</td></tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Lab Results -->
                <div class="col-xl-6">
                    <div class="card mb-0 h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Recent Lab Results</h5>
                            <a href="my-lab-results.php" class="btn btn-sm btn-white">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <tbody>
                                    <?php
                                    if(mysqli_num_rows($lab_result) > 0):
                                        while($lr = mysqli_fetch_assoc($lab_result)):
                                            $ls = $lr['status'];
                                            $lb = $ls=='completed' ? 'bg-success' : ($ls=='inprogress' ? 'bg-info text-dark' : 'bg-warning text-dark');
                                    ?>
                                    <tr>
                                        <td>
                                            <h6 class="fs-13 mb-0 fw-semibold"><?php echo htmlspecialchars($lr['fullname']); ?></h6>
                                            <p class="fs-12 mb-0 text-muted"><?php echo htmlspecialchars($lr['lab_name']); ?></p>
                                        </td>
                                        <td class="text-center">
                                            <p class="fs-12 mb-0 text-muted"><?php echo date('jS M Y', strtotime($lr['date'])); ?></p>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge <?php echo $lb; ?>"><?php echo ucfirst($ls); ?></span>
                                            <?php if($ls == 'completed' && !empty($lr['result_file'])): ?>
                                            <a href="uploads/lab_results/<?php echo $lr['result_file']; ?>"
                                               target="_blank" class="btn btn-icon btn-sm btn-light ms-1">
                                                <i class="ti ti-download"></i>
                                            </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php
                                        endwhile;
                                    else:
                                    ?>
                                    <tr><td class="text-center text-muted py-3">No lab results found</td></tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

</div></div></div>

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
<script src="assets/plugins/chart/Chart.bundle.js"></script>
<script src="assets/plugins/sidemenu/sidemenu.js"></script>
<script src="assets/js/themeColors.js"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/custom-swicher.js"></script>
<script src="assets/switcher/js/switcher.js"></script>
<script>
document.getElementById('year').textContent = new Date().getFullYear();
new Chart(document.getElementById('myMonthlyChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($months_labels); ?>,
        datasets: [{
            label: 'Visits',
            data: <?php echo json_encode($months_data); ?>,
            backgroundColor: 'rgba(99,102,241,0.15)',
            borderColor: '#6366f1',
            borderWidth: 2,
            pointBackgroundColor: '#6366f1',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 10 } }, grid: { color: '#f1f5ff' } },
            x: { grid: { display: false }, ticks: { font: { size: 10 } } }
        }
    }
});
</script>
</body>
</html>