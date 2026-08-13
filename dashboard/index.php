<?php
include('session_check.php');
include('db_conn.php');

// FIX: define session variables (were missing — caused greeting to show blank)
date_default_timezone_set("Africa/Lagos");
$today = date('Y-m-d');

// ── STATS: 2 queries instead of 10 ───────────────────────────
// Query 1: all counts in one shot
$stats = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT
        (SELECT COUNT(*) FROM patientemr)                              AS total_patients,
        (SELECT COUNT(*) FROM staffemr)                                AS total_staff,
        (SELECT COUNT(*) FROM visitemr WHERE date='$today')            AS visits_today,
        (SELECT COUNT(*) FROM visitemr)                                AS total_visits,
        (SELECT COUNT(*) FROM visitemr WHERE status='Pending')         AS pending_visits,
        (SELECT COUNT(*) FROM visitemr WHERE status='Inprogress')      AS inprogress_visits,
        (SELECT COUNT(*) FROM visitemr WHERE status='Completed')       AS completed_visits,
        (SELECT COUNT(*) FROM labemr   WHERE status='Pending')         AS pending_labs,
        (SELECT COUNT(*) FROM pharmemr WHERE date='$today')            AS pending_pharm,
        (SELECT COUNT(*) FROM patientemr WHERE gender='Male')          AS male_count,
        (SELECT COUNT(*) FROM patientemr WHERE gender='Female')        AS female_count
"));

$total_patients    = $stats['total_patients'];
$total_staff       = $stats['total_staff'];
$visits_today      = $stats['visits_today'];
$total_visits      = $stats['total_visits'];
$pending_visits    = $stats['pending_visits'];
$inprogress_visits = $stats['inprogress_visits'];
$completed_visits  = $stats['completed_visits'];
$pending_labs      = $stats['pending_labs'];
$pending_pharm     = $stats['pending_pharm'];
$male_count        = $stats['male_count'];
$female_count      = $stats['female_count'];
$gender_total      = $male_count + $female_count;
$male_pct          = $gender_total > 0 ? round(($male_count  / $gender_total) * 100) : 0;
$female_pct        = $gender_total > 0 ? round(($female_count/ $gender_total) * 100) : 0;

// Query 2: monthly visits — single query with GROUP BY instead of 6 separate queries
$months_labels = []; $months_data = [];
$month_map = [];
$mq = mysqli_query($conn, "
    SELECT DATE_FORMAT(date,'%Y-%m') AS ym, COUNT(*) AS total
    FROM visitemr
    WHERE date >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH),'%Y-%m-01')
    GROUP BY ym
");
while ($mr = mysqli_fetch_assoc($mq)) $month_map[$mr['ym']] = $mr['total'];
for ($i = 5; $i >= 0; $i--) {
    $ym = date('Y-m', strtotime("-$i months"));
    $months_labels[] = date('M Y', strtotime("-$i months"));
    $months_data[]   = $month_map[$ym] ?? 0;
}

// Query 3: departments
$dept_labels = []; $dept_data = [];
$dq = mysqli_query($conn, "SELECT department, COUNT(*) AS total FROM visitemr GROUP BY department ORDER BY total DESC LIMIT 6");
while ($d = mysqli_fetch_assoc($dq)) { $dept_labels[] = $d['department']; $dept_data[] = $d['total']; }
$total_dept_visits = array_sum($dept_data);

// Query 4: recent visits with patient photo (single LEFT JOIN)
$recent_visits_result = mysqli_query($conn, "
    SELECT v.*, p.passport
    FROM visitemr v
    LEFT JOIN patientemr p ON v.uin = p.uin
    ORDER BY FIELD(v.status,'Pending','Inprogress','Completed'), v.id DESC
    LIMIT 6
");

// Query 5: recent patients
$recent_patients_result = mysqli_query($conn, "SELECT * FROM patientemr ORDER BY id DESC LIMIT 5");

// Query 6: recent labs
$recent_labs_result = mysqli_query($conn, "SELECT * FROM labemr ORDER BY id DESC LIMIT 5");

// ── Payment Stats ──────────────────────────────────────────────────────────
$pay = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT
        COALESCE(SUM(grand_total), 0)                                          AS total_revenue,
        COALESCE(SUM(CASE WHEN payment_status='paid' THEN grand_total END), 0) AS collected,
        COALESCE(SUM(CASE WHEN payment_status!='paid' THEN grand_total END),0) AS outstanding,
        COUNT(*)                                                                AS total_bills,
        SUM(CASE WHEN payment_status='paid' THEN 1 ELSE 0 END)                 AS paid_count,
        SUM(CASE WHEN payment_status!='paid' THEN 1 ELSE 0 END)                AS unpaid_count,
        COALESCE(SUM(CASE WHEN visit_date='$today' THEN grand_total END), 0)   AS today_revenue,
        COALESCE(SUM(CASE WHEN visit_date='$today' AND payment_status='paid' THEN grand_total END), 0) AS today_collected
    FROM bills
"));

// Top paying departments
$top_pay_depts = mysqli_query($conn, "
    SELECT v.department, COALESCE(SUM(b.grand_total),0) AS revenue
    FROM bills b
    LEFT JOIN visitemr v ON v.visit_id = b.visit_id
    WHERE b.payment_status = 'paid'
    GROUP BY v.department
    ORDER BY revenue DESC
    LIMIT 5
");

// Recent bills
$recent_bills = mysqli_query($conn, "
    SELECT * FROM bills ORDER BY id DESC LIMIT 8
");
?>
<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">
    <title>CMD Dashboard</title>
    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">
    <style>
        .stat-card { border-radius:16px; border:none; transition:transform .2s,box-shadow .2s; }
        .stat-card:hover { transform:translateY(-3px); box-shadow:0 8px 28px rgba(0,0,0,.10); }
        .stat-icon { width:54px; height:54px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:22px; }
        .stat-value { font-size:30px; font-weight:800; line-height:1.1; }
        .stat-label { font-size:13px; color:#6b7280; font-weight:500; }
        .module-card { border-radius:16px; border:1.5px solid #f1f5ff; text-align:center; padding:22px 10px 16px; cursor:pointer; transition:transform .2s,box-shadow .2s,border-color .2s; text-decoration:none; display:block; background:#fff; }
        .module-card:hover { transform:translateY(-4px); box-shadow:0 8px 24px rgba(99,102,241,.13); border-color:#c7d2fe; text-decoration:none; }
        .module-icon-wrap { width:60px; height:60px; border-radius:14px; display:flex; align-items:center; justify-content:center; margin:0 auto 12px; font-size:26px; }
        .module-label { font-size:13px; font-weight:600; color:#374151; }
        .section-title { font-size:16px; font-weight:700; color:#1a1a2e; }
        .visit-row { display:flex; align-items:center; gap:12px; padding:12px 0; border-bottom:1px solid #f1f5ff; }
        .visit-row:last-child { border-bottom:none; }
        .visit-avatar { width:44px; height:44px; border-radius:50%; background:#e0e7ff; display:flex; align-items:center; justify-content:center; font-size:18px; color:#6366f1; flex-shrink:0; overflow:hidden; }
        .visit-avatar img { width:100%; height:100%; object-fit:cover; }
        .visit-name { font-size:14px; font-weight:600; color:#1a1a2e; }
        .visit-sub  { font-size:12px; color:#9ca3af; }
        .visit-badge { font-size:11px; padding:3px 10px; border-radius:20px; font-weight:500; }
        .gender-bar { height:10px; border-radius:8px; overflow:hidden; background:#f1f5ff; margin:8px 0; }
        .gender-bar-fill { height:100%; border-radius:8px; }
        .dept-item { display:flex; align-items:center; gap:10px; padding:7px 0; border-bottom:1px solid #f8f9ff; }
        .dept-item:last-child { border-bottom:none; }
        .dept-dot { width:10px; height:10px; border-radius:50%; flex-shrink:0; }
        .dept-bar-wrap { flex:1; height:6px; background:#f1f5ff; border-radius:4px; overflow:hidden; }
        .dept-bar-fill { height:100%; border-radius:4px; }
        .alert-pill { border-left:4px solid; border-radius:10px; padding:10px 14px; }
        .pt-table th { font-size:11px; font-weight:700; color:#9ca3af; text-transform:uppercase; letter-spacing:.05em; background:#f8f9ff; border:none; padding:10px 12px; }
        .pt-table td { font-size:13px; vertical-align:middle; border-color:#f1f5ff; padding:10px 12px; }
        .pt-table tr:hover td { background:#f8f9ff; }
    </style>
</head>
<body class="app sidebar-mini ltr light-mode">
<?php include('menu.php'); ?>

<div class="main-content app-content mt-0">
<div class="side-app">
<div class="main-container container-fluid">

    <!-- PAGE HEADER — FIX: $session_fullname now defined above -->
     <div class="page-header">
     </div>
     <div>
            <h1 class="page-title mb-1">
            <?php
                date_default_timezone_set("Africa/Lagos");
                $hour = (int)date("H");
                $greet = $hour>=5&&$hour<12?"Good Morning":($hour>=12&&$hour<17?"Good Afternoon":($hour>=17&&$hour<21?"Good Evening":"Good Night"));
                echo "$greet, $session_fullname";
            ?>
            </h1>
        </div>
      <div>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item active">CMD Dashboard</li>
            </ol>
        </div>


    <!-- ROW 1 — STAT CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#e0e7ff;color:#6366f1;"><i class="fe fe-users"></i></div>
                    <div>
                        <div class="stat-value" style="color:#6366f1;"><?php echo $total_patients; ?></div>
                        <div class="stat-label">Total Patients</div>
                    </div>
                </div>
                <div class="mt-2" style="font-size:12px;"><a href="vap.php" class="text-primary">View all patients →</a></div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#dcfce7;color:#22c55e;"><i class="fe fe-calendar"></i></div>
                    <div>
                        <div class="stat-value" style="color:#22c55e;"><?php echo $visits_today; ?></div>
                        <div class="stat-label">Visits Today</div>
                    </div>
                </div>
                <div class="mt-2" style="font-size:12px;color:#6b7280;">All time: <strong><?php echo $total_visits; ?></strong></div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#fef9c3;color:#f59e0b;"><i class="fe fe-activity"></i></div>
                    <div>
                        <div class="stat-value" style="color:#f59e0b;"><?php echo $pending_labs; ?></div>
                        <div class="stat-label">Pending Lab Tests</div>
                    </div>
                </div>
                <div class="mt-2" style="font-size:12px;"><a href="labresults.php" class="text-warning">View lab queue →</a></div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#fce7f3;color:#ec4899;"><i class="fe fe-briefcase"></i></div>
                    <div>
                        <div class="stat-value" style="color:#ec4899;"><?php echo $total_staff; ?></div>
                        <div class="stat-label">Total Staff</div>
                    </div>
                </div>
                <div class="mt-2" style="font-size:12px;"><a href="vas.php" class="text-pink">Manage staff →</a></div>
            </div>
        </div>
    </div>   

<!-- ══ ROW: PAYMENT OVERVIEW ══ -->
<div class="row g-3 mb-4">

    <!-- Revenue Banner -->
    <div class="col-12">
        <div style="background:linear-gradient(135deg,#1a1a2e 0%,#16213e 100%);border-radius:16px;padding:22px 28px;color:#fff;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                <div>
                    <div style="font-size:11px;font-weight:700;letter-spacing:.1em;opacity:.5;text-transform:uppercase;">
                        Revenue Overview
                    </div>
                    <div style="font-size:22px;font-weight:800;color:#818cf8;margin-top:2px;">
                        ₦<?php echo number_format($pay['total_revenue'], 2); ?>
                        <span style="font-size:13px;font-weight:500;color:#9ca3af;margin-left:8px;">all time</span>
                    </div>
                </div>
                <a href="all-payments.php" class="btn btn-sm px-4"
                   style="background:#6366f1;color:#fff;border:none;border-radius:20px;font-size:12px;font-weight:600;">
                    <i class="fe fe-credit-card me-1"></i>All Payments
                </a>
            </div>
            <div class="row g-3 text-center">
                <div class="col-6 col-md-3">
                    <div style="background:rgba(255,255,255,.06);border-radius:12px;padding:14px 10px;">
                        <div style="font-size:10px;opacity:.6;text-transform:uppercase;letter-spacing:.07em;margin-bottom:4px;">Today's Revenue</div>
                        <div style="font-size:20px;font-weight:800;color:#818cf8;">₦<?php echo number_format($pay['today_revenue'], 0); ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div style="background:rgba(255,255,255,.06);border-radius:12px;padding:14px 10px;">
                        <div style="font-size:10px;opacity:.6;text-transform:uppercase;letter-spacing:.07em;margin-bottom:4px;">Collected Today</div>
                        <div style="font-size:20px;font-weight:800;color:#4ade80;">₦<?php echo number_format($pay['today_collected'], 0); ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div style="background:rgba(255,255,255,.06);border-radius:12px;padding:14px 10px;">
                        <div style="font-size:10px;opacity:.6;text-transform:uppercase;letter-spacing:.07em;margin-bottom:4px;">Total Collected</div>
                        <div style="font-size:20px;font-weight:800;color:#4ade80;">₦<?php echo number_format($pay['collected'], 0); ?></div>
                        <div style="font-size:10px;opacity:.5;margin-top:2px;"><?php echo $pay['paid_count']; ?> bill(s) paid</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div style="background:rgba(255,255,255,.06);border-radius:12px;padding:14px 10px;">
                        <div style="font-size:10px;opacity:.6;text-transform:uppercase;letter-spacing:.07em;margin-bottom:4px;">Outstanding</div>
                        <div style="font-size:20px;font-weight:800;color:#f87171;">₦<?php echo number_format($pay['outstanding'], 0); ?></div>
                        <div style="font-size:10px;opacity:.5;margin-top:2px;"><?php echo $pay['unpaid_count']; ?> unpaid</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Paying Departments -->
    <div class="col-xl-4 col-md-12">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="section-title mb-0">Revenue by Department</h5>
                <span style="font-size:11px;color:#9ca3af;">Paid bills only</span>
            </div>
            <div class="card-body">
                <?php
                $dept_colors = ['#6366f1','#22c55e','#ec4899','#f59e0b','#0ea5e9'];
                $dept_rows = [];
                $max_rev = 0;
                while ($dr = mysqli_fetch_assoc($top_pay_depts)) {
                    $dept_rows[] = $dr;
                    if ($dr['revenue'] > $max_rev) $max_rev = $dr['revenue'];
                }
                if (empty($dept_rows)): ?>
                    <p class="text-muted text-center py-4" style="font-size:13px;">No payment data yet.</p>
                <?php else:
                foreach ($dept_rows as $i => $dr):
                    $pct = $max_rev > 0 ? round(($dr['revenue'] / $max_rev) * 100) : 0;
                    $col = $dept_colors[$i % count($dept_colors)];
                ?>
                <div class="dept-item">
                    <div class="dept-dot" style="background:<?php echo $col; ?>;"></div>
                    <div style="font-size:13px;font-weight:600;width:100px;flex-shrink:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        <?php echo htmlspecialchars($dr['department'] ?? 'General'); ?>
                    </div>
                    <div class="dept-bar-wrap">
                        <div class="dept-bar-fill" style="width:<?php echo $pct; ?>%;background:<?php echo $col; ?>;"></div>
                    </div>
                    <div style="font-size:12px;font-weight:700;color:#374151;width:70px;text-align:right;flex-shrink:0;">
                        ₦<?php echo number_format($dr['revenue'], 0); ?>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

    <!-- Payment Status Donut + Totals -->
    <div class="col-xl-4 col-md-6">
        <div class="card h-100">
            <div class="card-header"><h5 class="section-title mb-0">Payment Status</h5></div>
            <div class="card-body">
                <canvas id="payDonut" height="160"></canvas>
                <div class="row g-2 mt-3">
                    <div class="col-6">
                        <div class="text-center p-2 rounded" style="background:#dcfce7;">
                            <div style="font-size:18px;font-weight:800;color:#22c55e;"><?php echo $pay['paid_count']; ?></div>
                            <div style="font-size:11px;color:#166534;font-weight:600;">Paid Bills</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-2 rounded" style="background:#fee2e2;">
                            <div style="font-size:18px;font-weight:800;color:#ef4444;"><?php echo $pay['unpaid_count']; ?></div>
                            <div style="font-size:11px;color:#991b1b;font-weight:600;">Unpaid Bills</div>
                        </div>
                    </div>
                    <div class="col-12 mt-1">
                        <div class="text-center p-2 rounded" style="background:#e0e7ff;">
                            <div style="font-size:18px;font-weight:800;color:#6366f1;"><?php echo $pay['total_bills']; ?></div>
                            <div style="font-size:11px;color:#3730a3;font-weight:600;">Total Bills</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bills Table -->
    <div class="col-xl-4 col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="section-title mb-0">Recent Bills</h5>
            </div>
            <div class="card-body p-0" style="overflow-y:auto;max-height:340px;">
                <?php while ($rb = mysqli_fetch_assoc($recent_bills)):
                    $paid = $rb['payment_status'] === 'paid';
                ?>
                <div style="display:flex;align-items:center;gap:10px;padding:10px 16px;border-bottom:1px solid #f1f5ff;">
                    <div style="width:36px;height:36px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;
                        background:<?php echo $paid ? '#dcfce7' : '#fee2e2'; ?>;
                        color:<?php echo $paid ? '#22c55e' : '#ef4444'; ?>;">
                        <i class="fe fe-<?php echo $paid ? 'check' : 'clock'; ?>"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-size:13px;font-weight:600;color:#1a1a2e;">
                            <?php echo htmlspecialchars($rb['fullname'] ?? '—'); ?>
                        </div>
                        <div style="font-size:11px;color:#9ca3af;">
                            <?php echo htmlspecialchars($rb['payment_ref'] ?? '—'); ?>
                            &nbsp;·&nbsp;
                            <?php echo date('d M', strtotime($rb['visit_date'] ?? 'now')); ?>
                        </div>
                    </div>
                    <div style="text-align:right;flex-shrink:0;">
                        <div style="font-size:13px;font-weight:700;color:<?php echo $paid ? '#22c55e' : '#ef4444'; ?>;">
                            ₦<?php echo number_format($rb['grand_total'] ?? 0, 0); ?>
                        </div>
                        <span style="font-size:10px;padding:2px 8px;border-radius:20px;font-weight:600;
                            background:<?php echo $paid ? '#dcfce7' : '#fee2e2'; ?>;
                            color:<?php echo $paid ? '#22c55e' : '#ef4444'; ?>;">
                            <?php echo $paid ? 'Paid' : 'Unpaid'; ?>
                        </span>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

</div><!-- /payment row -->

    <!-- ROW 2 — RECENT VISITS + GENDER + ALERTS -->
    <div class="row g-3 mb-4">

        <div class="col-xl-5 col-md-12">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="section-title mb-0">Recent Visits</h5>
                    <a href="visitemr.php" class="btn btn-sm btn-primary px-3">All Visits</a>
                </div>
                <div class="card-body py-2">
                    <?php while ($rv = mysqli_fetch_assoc($recent_visits_result)):
                        $s = $rv['status'];
                        $badge_cls = $s=='Completed' ? 'success' : ($s=='Inprogress' ? 'primary' : 'warning');
                    ?>
                    <div class="visit-row">
                        <div class="visit-avatar">
                            <?php if (!empty($rv['passport'])): ?>
                                <img src="passport/<?php echo htmlspecialchars($rv['passport']); ?>" alt="">
                            <?php else: ?>
                                <i class="fe fe-user"></i>
                            <?php endif; ?>
                        </div>
                        <div class="flex-grow-1">
                            <div class="visit-name"><?php echo htmlspecialchars($rv['fullname']); ?></div>
                            <div class="visit-sub">
                                <i class="fe fe-map-pin me-1"></i><?php echo htmlspecialchars($rv['department']); ?>
                                &nbsp;·&nbsp;
                                <i class="fe fe-user me-1"></i><?php echo htmlspecialchars($rv['doctor']); ?>
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <span class="badge bg-<?php echo $badge_cls; ?>-transparent text-<?php echo $badge_cls; ?> visit-badge d-block mb-1"><?php echo $s; ?></span>
                            <span style="font-size:11px;color:#9ca3af;"><?php echo date('d M', strtotime($rv['date'])); ?></span>
                        </div>
                        <?php if ($s == 'Pending' || $s == 'Inprogress'): ?>
                        <div class="flex-shrink-0">
                            <a href="start-visits.php?id=<?php echo $rv['id']; ?>" class="btn btn-sm btn-soft-primary border-0 rounded-circle" style="width:32px;height:32px;padding:0;display:flex;align-items:center;justify-content:center;" title="Start Visit">
                                <i class="fe fe-arrow-right"></i>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-12">
            <div class="card mb-3">
                <div class="card-header"><h5 class="section-title mb-0">Patient Visits by Gender</h5></div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:42px;height:42px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;color:#6366f1;font-size:18px;flex-shrink:0;"><i class="fe fe-user"></i></div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between mb-1">
                                <span style="font-size:13px;font-weight:600;">Male</span>
                                <span style="font-size:13px;font-weight:700;color:#6366f1;"><?php echo $male_pct; ?>%</span>
                            </div>
                            <div class="gender-bar"><div class="gender-bar-fill" style="width:<?php echo $male_pct; ?>%;background:#6366f1;"></div></div>
                            <span style="font-size:11px;color:#9ca3af;"><?php echo $male_count; ?> patients</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:42px;height:42px;border-radius:50%;background:#fce7f3;display:flex;align-items:center;justify-content:center;color:#ec4899;font-size:18px;flex-shrink:0;"><i class="fe fe-user"></i></div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between mb-1">
                                <span style="font-size:13px;font-weight:600;">Female</span>
                                <span style="font-size:13px;font-weight:700;color:#ec4899;"><?php echo $female_pct; ?>%</span>
                            </div>
                            <div class="gender-bar"><div class="gender-bar-fill" style="width:<?php echo $female_pct; ?>%;background:#ec4899;"></div></div>
                            <span style="font-size:11px;color:#9ca3af;"><?php echo $female_count; ?> patients</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h5 class="section-title mb-0">Visit Status</h5></div>
                <div class="card-body d-flex gap-2 flex-wrap">
                    <div class="flex-fill text-center p-3 rounded" style="background:#fff8e1;">
                        <div style="font-size:24px;font-weight:800;color:#f59e0b;"><?php echo $pending_visits; ?></div>
                        <div style="font-size:12px;color:#92660a;font-weight:600;">Pending</div>
                    </div>
                    <div class="flex-fill text-center p-3 rounded" style="background:#e0f2fe;">
                        <div style="font-size:24px;font-weight:800;color:#0ea5e9;"><?php echo $inprogress_visits; ?></div>
                        <div style="font-size:12px;color:#0369a1;font-weight:600;">In Progress</div>
                    </div>
                    <div class="flex-fill text-center p-3 rounded" style="background:#dcfce7;">
                        <div style="font-size:24px;font-weight:800;color:#22c55e;"><?php echo $completed_visits; ?></div>
                        <div style="font-size:12px;color:#166534;font-weight:600;">Completed</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-12">
            <div class="card h-100">
                <div class="card-header"><h5 class="section-title mb-0">Alerts</h5></div>
                <div class="card-body d-flex flex-column gap-3">
                    <?php if ($pending_visits > 0): ?>
                    <div class="alert-pill" style="border-color:#f59e0b;background:#fffbeb;">
                        <div style="font-size:11px;font-weight:700;color:#b45309;text-transform:uppercase;">Pending Visits</div>
                        <div style="font-size:13px;color:#374151;margin:3px 0;"><?php echo $pending_visits; ?> visit(s) waiting</div>
                        <a href="visitemr.php" style="font-size:12px;color:#f59e0b;font-weight:600;">View →</a>
                    </div>
                    <?php endif; ?>
                    <?php if ($inprogress_visits > 0): ?>
                    <div class="alert-pill" style="border-color:#0ea5e9;background:#e0f2fe;">
                        <div style="font-size:11px;font-weight:700;color:#0369a1;text-transform:uppercase;">In Progress</div>
                        <div style="font-size:13px;color:#374151;margin:3px 0;"><?php echo $inprogress_visits; ?> visit(s) ongoing</div>
                        <a href="visitemr.php" style="font-size:12px;color:#0ea5e9;font-weight:600;">View →</a>
                    </div>
                    <?php endif; ?>
                    <?php if ($pending_labs > 0): ?>
                    <div class="alert-pill" style="border-color:#6366f1;background:#eef2ff;">
                        <div style="font-size:11px;font-weight:700;color:#4338ca;text-transform:uppercase;">Pending Labs</div>
                        <div style="font-size:13px;color:#374151;margin:3px 0;"><?php echo $pending_labs; ?> lab test(s) pending</div>
                        <a href="labresults.php" style="font-size:12px;color:#6366f1;font-weight:600;">View →</a>
                    </div>
                    <?php endif; ?>
                    <?php if ($pending_pharm > 0): ?>
                    <div class="alert-pill" style="border-color:#10b981;background:#ecfdf5;">
                        <div style="font-size:11px;font-weight:700;color:#065f46;text-transform:uppercase;">Pharmacy Today</div>
                        <div style="font-size:13px;color:#374151;margin:3px 0;"><?php echo $pending_pharm; ?> prescription(s) today</div>
                    </div>
                    <?php endif; ?>
                    <?php if ($pending_visits==0 && $pending_labs==0 && $inprogress_visits==0): ?>
                    <div class="alert-pill" style="border-color:#22c55e;background:#dcfce7;">
                        <div style="font-size:13px;color:#166534;font-weight:600;">✓ All clear! No pending alerts.</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

    <!-- ROW 4 — TOP DEPARTMENTS + PATIENT RECORD -->
    <div class="row g-3 mb-4">
        <div class="col-xl-5 col-md-12">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="section-title mb-0">Top Departments</h5>
                    <span style="font-size:12px;color:#9ca3af;">By visits</span>
                </div>
                <div class="card-body">
                    <?php
                    $dept_colors = ['#6366f1','#22c55e','#ec4899','#f59e0b','#0ea5e9','#10b981'];
                    foreach ($dept_labels as $i => $dl):
                        $pct = $total_dept_visits > 0 ? round(($dept_data[$i]/$total_dept_visits)*100) : 0;
                        $col = $dept_colors[$i % count($dept_colors)];
                    ?>
                    <div class="dept-item">
                        <div class="dept-dot" style="background:<?php echo $col; ?>;"></div>
                        <div style="font-size:13px;font-weight:600;width:110px;flex-shrink:0;"><?php echo htmlspecialchars($dl); ?></div>
                        <div class="dept-bar-wrap"><div class="dept-bar-fill" style="width:<?php echo $pct; ?>%;background:<?php echo $col; ?>;"></div></div>
                        <div style="font-size:12px;font-weight:700;color:#374151;width:36px;text-align:right;flex-shrink:0;"><?php echo $dept_data[$i]; ?></div>
                    </div>
                    <?php endforeach;
                    if (empty($dept_labels)): ?>
                        <p class="text-muted text-center py-3" style="font-size:13px;">No visit data yet.</p>
                    <?php endif; ?>
                    <div class="d-flex gap-3 mt-4 pt-3" style="border-top:1px solid #f1f5ff;">
                        <div class="flex-fill text-center">
                            <div style="font-size:22px;font-weight:800;color:#6366f1;"><?php echo $total_visits; ?></div>
                            <div style="font-size:12px;color:#9ca3af;">Total Visits</div>
                        </div>
                        <div class="flex-fill text-center">
                            <div style="font-size:22px;font-weight:800;color:#22c55e;"><?php echo $total_patients; ?></div>
                            <div style="font-size:12px;color:#9ca3af;">Total Patients</div>
                        </div>
                        <div class="flex-fill text-center">
                            <div style="font-size:22px;font-weight:800;color:#f59e0b;"><?php echo count($dept_labels); ?></div>
                            <div style="font-size:12px;color:#9ca3af;">Departments</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-7 col-md-12">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="section-title mb-0">Patient Record <span style="font-size:13px;color:#9ca3af;font-weight:400;">(Recent)</span></h5>
                    <a href="vap.php" class="btn btn-sm btn-primary px-3">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table pt-table mb-0">
                            <thead>
                                <tr><th>Patient Name</th><th>UIN</th><th>Age / Gender</th><th>Blood Group</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                            <?php while ($rp = mysqli_fetch_assoc($recent_patients_result)): ?>
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <?php if (!empty($rp['passport'])): ?>
                                                <img src="passport/<?php echo htmlspecialchars($rp['passport']); ?>" style="width:34px;height:34px;border-radius:50%;object-fit:cover;">
                                            <?php else: ?>
                                                <div style="width:34px;height:34px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;color:#6366f1;font-size:14px;"><i class="fe fe-user"></i></div>
                                            <?php endif; ?>
                                            <div style="font-weight:600;font-size:13px;"><?php echo htmlspecialchars($rp['fullname']); ?></div>
                                        </div>
                                    </td>
                                    <td><span style="font-size:12px;color:#6b7280;"><?php echo htmlspecialchars($rp['uin']); ?></span></td>
                                    <td><?php echo htmlspecialchars($rp['age']); ?> / <?php echo htmlspecialchars($rp['gender']); ?></td>
                                    <td><span style="background:#e0e7ff;color:#6366f1;border-radius:20px;padding:3px 10px;font-size:12px;font-weight:600;"><?php echo htmlspecialchars($rp['bg']); ?></span></td>
                                    <td><a href="patprofiledetail.php?uin=<?php echo $rp['uin']; ?>" class="btn btn-sm btn-soft-primary border-0" style="font-size:12px;">View</a></td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 5 — MONTHLY CHART + RECENT LABS -->
    <div class="row g-3 mb-4">
        <div class="col-xl-6 col-md-12">
            <div class="card">
                <div class="card-header"><h5 class="section-title mb-0">Monthly Visits (Last 6 Months)</h5></div>
                <div class="card-body"><canvas id="monthlyChart" height="200"></canvas></div>
            </div>
        </div>
        <div class="col-xl-6 col-md-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="section-title mb-0">Recent Lab Requests</h5>
                    <a href="labresults.php" class="btn btn-sm btn-primary px-3">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table pt-table mb-0">
                            <thead><tr><th>Patient</th><th>Test</th><th>Date</th><th>Status</th></tr></thead>
                            <tbody>
                            <?php while ($rl = mysqli_fetch_assoc($recent_labs_result)):
                                $lc = $rl['status']=='Completed' ? 'success' : 'warning';
                            ?>
                                <tr>
                                    <td>
                                        <div style="font-weight:600;font-size:13px;"><?php echo htmlspecialchars($rl['fullname']); ?></div>
                                        <div style="font-size:11px;color:#9ca3af;"><?php echo htmlspecialchars($rl['uin']); ?></div>
                                    </td>
                                    <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($rl['lab_name']); ?></td>
                                    <td style="font-size:12px;"><?php echo date('d M Y', strtotime($rl['date'])); ?></td>
                                    <td><span class="badge bg-<?php echo $lc; ?>-transparent text-<?php echo $lc; ?> visit-badge"><?php echo $rl['status']; ?></span></td>
                                </tr>
                            <?php endwhile; ?>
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
                Copyright © <span id="year"></span> <a href="javascript:void(0)">IFE EMR</a>. Designed with <span class="fa fa-heart text-danger"></span> by <a href="javascript:void(0)">Ifeoluwa</a> All rights reserved.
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
new Chart(document.getElementById('monthlyChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($months_labels); ?>,
        datasets: [{ label:'Visits', data: <?php echo json_encode($months_data); ?>,
            backgroundColor:'rgba(99,102,241,0.75)', borderColor:'#6366f1',
            borderWidth:2, borderRadius:8 }]
    },
    options: {
        responsive:true,
        plugins:{ legend:{ display:false } },
        scales:{
            y:{ beginAtZero:true, ticks:{ stepSize:1, font:{size:11} }, grid:{color:'#f1f5ff'} },
            x:{ grid:{display:false}, ticks:{font:{size:11}} }
        }
    }
});

// Payment donut chart
new Chart(document.getElementById('payDonut').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Collected', 'Outstanding'],
        datasets: [{
            data: [<?php echo $pay['collected']; ?>, <?php echo $pay['outstanding']; ?>],
            backgroundColor: ['#22c55e', '#ef4444'],
            borderWidth: 0,
            borderRadius: 4
        }]
    },
    options: {
        cutout: '72%',
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 14 } }
        }
    }
});
</script>
</body>
</html>