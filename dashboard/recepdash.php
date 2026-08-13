<?php
include('staffsession_check.php');
include('db_conn.php');
date_default_timezone_set('Africa/Lagos');

$today = date('Y-m-d');
$hour  = (int)date('H');

// ── Stats ──────────────────────────────────────────────────────────────────
$registered_today = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM patientemr WHERE DATE(time)='$today'"))[0];

$total_patients = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM patientemr"))[0];

$visits_today = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM visitemr WHERE `date`='$today'"))[0];

$appts_today = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM appemr WHERE appdate='$today'"))[0];

$walkin_lab_today = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM labemr WHERE `date`='$today' AND staff_role='Walk-In Request'"))[0];

$pending_visits = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM visitemr WHERE status='Pending'"))[0];

// ── Revenue ────────────────────────────────────────────────────────────────
$rev_today       = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) FROM bills WHERE visit_date='$today'"))[0];
$rev_paid        = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) FROM bills WHERE visit_date='$today' AND payment_status='paid'"))[0];
$rev_pend        = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) FROM bills WHERE visit_date='$today' AND payment_status!='paid'"))[0];
$bills_today_cnt = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM bills WHERE visit_date='$today'"))[0];

$pending_pay_count = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM visitemr
     WHERE `date`='$today' AND status='Completed'
     AND (payment_status IS NULL OR payment_status != 'paid')"))[0];

$completed_pay_count = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM bills WHERE visit_date='$today' AND payment_status='paid'"))[0];

// ── Table queries ──────────────────────────────────────────────────────────
$reg_result = mysqli_query($conn,
    "SELECT * FROM patientemr ORDER BY id DESC LIMIT 8");

$visit_result = mysqli_query($conn,
    "SELECT v.*, p.passport FROM visitemr v
     LEFT JOIN patientemr p ON p.uin = v.uin
     WHERE v.`date`='$today' ORDER BY v.id DESC LIMIT 8");

$appt_result = mysqli_query($conn,
    "SELECT a.*, p.passport FROM appemr a
     LEFT JOIN patientemr p ON p.uin = a.uin
     WHERE a.appdate='$today' ORDER BY a.id DESC LIMIT 8");

$walkin_lab_result = mysqli_query($conn,
    "SELECT l.*, p.passport FROM labemr l
     LEFT JOIN patientemr p ON p.uin = l.uin
     WHERE l.`date`='$today' AND l.staff_role='Walk-In Request'
     ORDER BY l.id DESC LIMIT 8");

$pending_pay_result = mysqli_query($conn,
    "SELECT v.*, p.passport, p.type AS card_type
     FROM visitemr v
     LEFT JOIN patientemr p ON p.uin = v.uin
     WHERE v.`date`='$today' AND v.status='Completed'
     AND (v.payment_status IS NULL OR v.payment_status != 'paid')
     ORDER BY v.id DESC");

$done_pay_result = mysqli_query($conn,
    "SELECT * FROM bills WHERE visit_date='$today' AND payment_status='paid' ORDER BY id DESC LIMIT 10");

// ── Doctors & Patients for check-in modal ─────────────────────────────────
$doctors_result = mysqli_query($conn, "SELECT fullname, `role` FROM staffemr WHERE role='Doctor' ORDER BY fullname ASC");
$doctors = [];
while ($d = mysqli_fetch_assoc($doctors_result)) $doctors[] = $d;

$all_patients_result = mysqli_query($conn, "SELECT uin, fullname FROM patientemr ORDER BY fullname ASC");
$all_patients = [];
while ($p = mysqli_fetch_assoc($all_patients_result)) $all_patients[] = $p;

// ── Fee maps ───────────────────────────────────────────────────────────────
$lab_fee_map = [
    'Full Blood Count (FBC)' => 10, 'Blood Glucose Test' => 5,
    'Fasting Blood Sugar (FBS)' => 5, 'HbA1c' => 15, 'Lipid Panel' => 15,
    'Liver Function Test (LFT)' => 15, 'Kidney Function Test (KFT)' => 15,
    'Thyroid Function Test (TFT)' => 15, 'Malaria Parasite Test' => 5,
    'HIV Test' => 10, 'Hepatitis B Surface Antigen' => 10,
    'Hepatitis C Antibody' => 10, 'Widal Test' => 5,
    'ESR (Erythrocyte Sedimentation Rate)' => 10, 'Platelet Count' => 10,
    'Troponin Test' => 20, 'Iron Panel' => 15, 'Vitamin D Test' => 20,
    'Vitamin B12 Test' => 20, 'Urinalysis' => 5, 'Urine Culture' => 10,
    'Pregnancy Test (Urine)' => 5, 'Stool Culture' => 10,
    'Throat Culture' => 10, 'Sputum Culture' => 10, 'Blood Culture' => 15,
    'Wound Swab Culture' => 10, 'High Vaginal Swab (HVS)' => 10,
    'Chest X-Ray' => 20, 'Abdominal Ultrasound' => 20,
    'Pelvic Ultrasound' => 20, 'Obstetric Ultrasound' => 20,
    'CT Scan' => 20, 'MRI Scan' => 20, 'Echocardiogram' => 20,
    'HPV Test' => 20, 'PSA (Prostate Specific Antigen)' => 15,
    'CA-125' => 15, 'Prolactin' => 15, 'FSH / LH' => 15,
    'Testosterone' => 15, 'Estrogen' => 15,
    'ECG (Electrocardiogram)' => 15, 'Peak Flow Test' => 10,
    'Pap Smear' => 15, 'Bone Density Scan (DEXA)' => 20,
];
$reg_fee_map = ['Family' => 10, 'Private' => 20, 'Emergency' => 30, 'Antenatal/Maternity' => 50];

// ── Handle check-in ────────────────────────────────────────────────────────
if (isset($_POST['checkin'])) {
    $uin        = mysqli_real_escape_string($conn, $_POST['uin']);
    $doctor     = mysqli_real_escape_string($conn, $_POST['doctor']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $reason     = mysqli_real_escape_string($conn, $_POST['reason']);
    $pat        = mysqli_fetch_assoc(mysqli_query($conn, "SELECT fullname FROM patientemr WHERE uin='$uin'"));
    $fullname   = $pat ? mysqli_real_escape_string($conn, $pat['fullname']) : '';
    $visit_id   = 'VS' . date('dmY') . rand(100, 999);
    mysqli_query($conn, "INSERT INTO visitemr (visit_id, uin, fullname, doctor, department, date, reason, status)
                         VALUES ('$visit_id','$uin','$fullname','$doctor','$department','$today','$reason','Pending')");
    echo "<script>alert('Patient checked in. Visit ID: $visit_id'); location.href='recepdash.php';</script>";
    exit;
}

// ── AJAX patient search ────────────────────────────────────────────────────
if (isset($_GET['search_patient'])) {
    $q   = mysqli_real_escape_string($conn, $_GET['q']);
    $res = mysqli_query($conn, "SELECT uin, fullname, age, gender, bg FROM patientemr WHERE fullname LIKE '%$q%' OR uin LIKE '%$q%' LIMIT 10");
    $data = [];
    while ($r = mysqli_fetch_assoc($res)) $data[] = $r;
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Greeting
if ($hour >= 5 && $hour < 12)       $greet = "Good Morning";
elseif ($hour >= 12 && $hour < 17)  $greet = "Good Afternoon";
elseif ($hour >= 17 && $hour < 21)  $greet = "Good Evening";
else                                 $greet = "Good Night";
?>
<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <link rel="shortcut icon" href="assets/images/brand/favicon1.png">
    <title>Receptionist Dashboard | IFE EMR</title>
    <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <style>
        :root {
            --ife-primary: #6366f1;
            --ife-primary-light: #e0e7ff;
            --ife-success: #22c55e;
            --ife-success-light: #dcfce7;
            --ife-warning: #f59e0b;
            --ife-warning-light: #fef9c3;
            --ife-danger: #ef4444;
            --ife-danger-light: #fee2e2;
            --ife-info: #06b6d4;
            --ife-info-light: #cffafe;
            --ife-pink: #ec4899;
            --ife-pink-light: #fce7f3;
            --ife-text: #1a1a2e;
            --ife-muted: #6b7280;
            --ife-border: #f1f5ff;
        }

        /* ── Stat Cards ── */
        .stat-card { border-radius: 16px; border: none; transition: transform .2s, box-shadow .2s; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 28px rgba(0,0,0,.10); }
        .stat-icon { width: 52px; height: 52px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .stat-value { font-size: 28px; font-weight: 800; line-height: 1.1; }
        .stat-label { font-size: 12px; color: var(--ife-muted); font-weight: 500; }
        .stat-sub { font-size: 11px; font-weight: 600; margin-top: 6px; }

        /* ── Revenue Banner ── */
        .rev-banner { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); border-radius: 16px; color: #fff; padding: 20px 24px; }
        .rev-banner .rev-item { text-align: center; }
        .rev-banner .rev-val { font-size: 22px; font-weight: 800; }
        .rev-banner .rev-lbl { font-size: 11px; opacity: .7; font-weight: 500; text-transform: uppercase; letter-spacing: .04em; }
        .rev-divider { width: 1px; background: rgba(255,255,255,.12); align-self: stretch; }

        /* ── Quick Actions ── */
        .quick-card { border-radius: 14px; border: none; transition: transform .2s, box-shadow .2s; cursor: pointer; }
        .quick-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,.12); text-decoration: none; }
        .quick-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }

        /* ── Section Cards ── */
        .section-card { border-radius: 16px; border: none; }
        .section-title { font-size: 15px; font-weight: 700; color: var(--ife-text); }

        /* ── Table rows ── */
        .ife-table th { font-size: 11px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .05em; background: #f8f9ff; border: none; padding: 10px 14px; }
        .ife-table td { font-size: 13px; vertical-align: middle; border-color: var(--ife-border); padding: 10px 14px; }
        .ife-table tr:hover td { background: #f8f9ff; }

        .patient-avatar { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
        .avatar-placeholder { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0; }

        /* ── Tab nav ── */
        .ife-tabs .nav-link { font-size: 12px; font-weight: 600; color: var(--ife-muted); border: none; padding: 6px 14px; border-radius: 20px; }
        .ife-tabs .nav-link.active { background: var(--ife-primary); color: #fff; }
        .ife-tabs .nav-link .tab-badge { font-size: 10px; padding: 2px 6px; border-radius: 10px; margin-left: 4px; }

        /* ── Status badges ── */
        .sbadge { font-size: 11px; padding: 3px 10px; border-radius: 20px; font-weight: 600; }

        /* ── Search ── */
        #search_results { position: absolute; z-index: 1000; background: #fff; border: 1px solid var(--ife-border); border-radius: 12px; width: 100%; box-shadow: 0 8px 24px rgba(0,0,0,.10); max-height: 260px; overflow-y: auto; display: none; top: calc(100% + 4px); left: 0; }
        #search_results .s-item { padding: 10px 14px; cursor: pointer; border-bottom: 1px solid var(--ife-border); display: flex; align-items: center; gap: 10px; }
        #search_results .s-item:hover { background: #f8f9ff; }
        #search_results .s-item:last-child { border-bottom: none; }

        /* ── Check-in modal header ── */
        .checkin-header { background: linear-gradient(135deg, #22c55e, #4ade80); border-radius: 16px 16px 0 0; }
        .checkin-label { font-size: 13px; font-weight: 600; color: #374151; }
        .checkin-control { font-size: 13px; border-radius: 10px; }
    </style>
</head>
<body class="app sidebar-mini ltr light-mode">

<?php include("recepmenu.php"); ?>

<div class="main-content app-content mt-0">
<div class="side-app">
<div class="main-container container-fluid">

    <!-- ══ PAGE HEADER ══ -->
    <div class="page-header">
        <div>
            <h1 class="page-title mb-1">
                <?php echo "$greet, $session_fullname"; ?>
            </h1>
            <p class="text-muted mb-0" style="font-size:13px;">
                <?php echo date('l, d F Y'); ?> &nbsp;·&nbsp;
                <strong style="color:var(--ife-primary);"><?php echo $visits_today; ?></strong> visit(s) today
                &nbsp;·&nbsp;
                <strong style="color:var(--ife-warning);"><?php echo $pending_visits; ?></strong> pending
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span style="font-size:12px;font-weight:600;color:var(--ife-primary);background:var(--ife-primary-light);padding:5px 14px;border-radius:20px;">
                <i class="fe fe-clock me-1"></i><?php echo date('h:i A'); ?>
            </span>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Reception</li>
            </ol>
        </div>
    </div>

    <!-- ══ REVENUE BANNER ══ -->
    <div class="rev-banner mb-4">
        <div class="d-flex align-items-center flex-wrap gap-3">
            <div style="font-size:11px;font-weight:700;letter-spacing:.08em;opacity:.6;text-transform:uppercase;flex-shrink:0;">
                Today's Revenue
            </div>
            <div class="rev-divider d-none d-md-block"></div>
            <div class="row g-0 flex-grow-1 text-center">
    <div class="col-6 col-md-3 rev-item py-1 border-end border-white border-opacity-10">
        <div class="rev-lbl">Total Bills</div>
        <div class="rev-val"><?php echo $bills_today_cnt; ?></div>
    </div>
    <div class="col-6 col-md-3 rev-item py-1 border-end border-white border-opacity-10">
        <div class="rev-lbl">Invoiced</div>
        <div class="rev-val" style="color:#818cf8;">₦<?php echo number_format($rev_today, 0); ?></div>
    </div>
    <div class="col-6 col-md-3 rev-item py-1 border-end border-white border-opacity-10">
        <div class="rev-lbl">Collected</div>
        <div class="rev-val" style="color:#4ade80;">₦<?php echo number_format($rev_paid, 0); ?></div>
    </div>
    <div class="col-6 col-md-3 rev-item py-1">
        <div class="rev-lbl">Outstanding</div>
        <div class="rev-val" style="color:#f87171;">₦<?php echo number_format($rev_pend, 0); ?></div>
    </div>
</div>
        </div>
    </div>
</div>

    <!-- ══ STAT CARDS ══ -->
    <div class="row g-3 mb-4">
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--ife-primary-light);color:var(--ife-primary);">
                        <i class="fe fe-user-plus"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color:var(--ife-primary);"><?php echo $registered_today; ?></div>
                        <div class="stat-label">Registered Today</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--ife-success-light);color:var(--ife-success);">
                        <i class="fe fe-users"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color:var(--ife-success);"><?php echo $total_patients; ?></div>
                        <div class="stat-label">Total Patients</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--ife-warning-light);color:var(--ife-warning);">
                        <i class="fe fe-calendar"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color:var(--ife-warning);"><?php echo $visits_today; ?></div>
                        <div class="stat-label">Visits Today</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--ife-info-light);color:var(--ife-info);">
                        <i class="fe fe-book-open"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color:var(--ife-info);"><?php echo $appts_today; ?></div>
                        <div class="stat-label">Appointments</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--ife-danger-light);color:var(--ife-danger);">
                        <i class="fe fe-activity"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color:var(--ife-danger);"><?php echo $walkin_lab_today; ?></div>
                        <div class="stat-label">Walk-In Labs</div>
                    </div>
                </div>
                <?php if ($walkin_lab_today > 0): ?>
                <div class="stat-sub" style="color:var(--ife-danger);">⚠ Pending results</div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:var(--ife-pink-light);color:var(--ife-pink);">
                        <i class="fe fe-clock"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color:var(--ife-pink);"><?php echo $pending_visits; ?></div>
                        <div class="stat-label">Pending Visits</div>
                    </div>
                </div>
                <?php if ($pending_visits > 0): ?>
                <div class="stat-sub" style="color:var(--ife-warning);">⚠ Patients waiting</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ══ QUICK ACTIONS ══ -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <a href="register-patient.php" class="card quick-card p-3 d-flex flex-row align-items-center gap-3" style="text-decoration:none;">
                <div class="quick-icon" style="background:var(--ife-primary-light);color:var(--ife-primary);">
                    <i class="fe fe-user-plus"></i>
                </div>
                <div>
                    <div style="font-weight:700;font-size:13px;color:var(--ife-text);">Register Patient</div>
                    <div style="font-size:11px;color:var(--ife-muted);">New patient intake</div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="#" data-bs-toggle="modal" data-bs-target="#checkinModal"
               class="card quick-card p-3 d-flex flex-row align-items-center gap-3" style="text-decoration:none;">
                <div class="quick-icon" style="background:var(--ife-success-light);color:var(--ife-success);">
                    <i class="fe fe-log-in"></i>
                </div>
                <div>
                    <div style="font-weight:700;font-size:13px;color:var(--ife-text);">Check In Patient</div>
                    <div style="font-size:11px;color:var(--ife-muted);">Book a doctor visit</div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="rebook-appointment.php" class="card quick-card p-3 d-flex flex-row align-items-center gap-3" style="text-decoration:none;">
                <div class="quick-icon" style="background:var(--ife-info-light);color:var(--ife-info);">
                    <i class="fe fe-calendar-plus" style="font-size:18px;"></i>
                </div>
                <div>
                    <div style="font-weight:700;font-size:13px;color:var(--ife-text);">Book Appointment</div>
                    <div style="font-size:11px;color:var(--ife-muted);">Schedule appointment</div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="lab-only-request.php" class="card quick-card p-3 d-flex flex-row align-items-center gap-3" style="text-decoration:none;">
                <div class="quick-icon" style="background:var(--ife-danger-light);color:var(--ife-danger);">
                    <i class="fe fe-thermometer"></i>
                </div>
                <div>
                    <div style="font-weight:700;font-size:13px;color:var(--ife-text);">Lab-Only Request</div>
                    <div style="font-size:11px;color:var(--ife-muted);">Send direct to lab</div>
                </div>
            </a>
        </div>
    </div>

    <!-- ══ TODAY'S ACTIVITY TABS ══ -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card section-card">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="section-title mb-0">Today's Activity</h5>
                    <ul class="nav ife-tabs">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#tab-visits">
                                Visits <span class="tab-badge" style="background:var(--ife-warning);color:#fff;"><?php echo $visits_today; ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-appts">
                                Appointments <span class="tab-badge" style="background:var(--ife-info);color:#fff;"><?php echo $appts_today; ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-walkin">
                                Walk-In Labs <span class="tab-badge" style="background:var(--ife-danger);color:#fff;"><?php echo $walkin_lab_today; ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-registered">
                                Registered <span class="tab-badge" style="background:var(--ife-primary);color:#fff;"><?php echo $registered_today; ?></span>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-0">
                    <div class="tab-content">

                        <!-- TAB: VISITS -->
                        <div class="tab-pane active" id="tab-visits">
                            <div class="table-responsive">
                                <table class="table ife-table mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-3">Patient</th>
                                            <th>Visit ID</th>
                                            <th>Department</th>
                                            <th>Doctor</th>
                                            <th>Reason</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $vc = 0;
                                    while ($tv = mysqli_fetch_assoc($visit_result)):
                                        $vc++;
                                        $s  = $tv['status'];
                                        $bc = $s == 'Completed' ? 'success' : ($s == 'Inprogress' ? 'primary' : 'warning');
                                        $has_photo = !empty($tv['passport']) && file_exists("passport/" . $tv['passport']);
                                    ?>
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if ($has_photo): ?>
                                                    <img src="passport/<?php echo htmlspecialchars($tv['passport']); ?>" class="patient-avatar">
                                                <?php else: ?>
                                                    <div class="avatar-placeholder" style="background:var(--ife-warning-light);color:var(--ife-warning);">
                                                        <i class="fe fe-user"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div style="font-weight:600;"><?php echo htmlspecialchars($tv['fullname']); ?></div>
                                                    <div style="font-size:11px;color:var(--ife-muted);"><?php echo $tv['uin']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="font-size:12px;color:var(--ife-muted);"><?php echo htmlspecialchars($tv['visit_id']); ?></td>
                                        <td><?php echo htmlspecialchars($tv['department']); ?></td>
                                        <td><?php echo htmlspecialchars($tv['doctor']); ?></td>
                                        <td style="max-width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($tv['reason']); ?></td>
                                        <td><span class="sbadge bg-<?php echo $bc; ?>-transparent text-<?php echo $bc; ?>"><?php echo $s; ?></span></td>
                                        <td>
                                            <a href="receppatient-details.php?uin=<?php echo $tv['uin']; ?>"
                                               class="btn btn-sm btn-soft-primary border-0" style="font-size:12px;">Profile</a>
                                        </td>
                                    </tr>
                                    <?php endwhile;
                                    if ($vc == 0): ?>
                                    <tr><td colspan="7" class="text-center py-4 text-muted" style="font-size:13px;">No visits today yet.</td></tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB: APPOINTMENTS -->
                        <div class="tab-pane" id="tab-appts">
                            <div class="table-responsive">
                                <table class="table ife-table mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-3">Patient</th>
                                            <th>Date</th>
                                            <th>Doctor</th>
                                            <th>Reason</th>
                                            <th>Note</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $ac = 0;
                                    while ($ap = mysqli_fetch_assoc($appt_result)):
                                        $ac++;
                                        $as  = $ap['status'];
                                        $abc = $as == 'Completed' ? 'success' : ($as == 'Cancelled' ? 'danger' : 'warning');
                                        $has_photo = !empty($ap['passport']) && file_exists("passport/" . $ap['passport']);
                                    ?>
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if ($has_photo): ?>
                                                    <img src="passport/<?php echo htmlspecialchars($ap['passport']); ?>" class="patient-avatar">
                                                <?php else: ?>
                                                    <div class="avatar-placeholder" style="background:var(--ife-info-light);color:var(--ife-info);">
                                                        <i class="fe fe-user"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div style="font-weight:600;"><?php echo htmlspecialchars($ap['fullname']); ?></div>
                                                    <div style="font-size:11px;color:var(--ife-muted);"><?php echo $ap['uin']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="font-size:12px;"><?php echo date('d M Y', strtotime($ap['appdate'])); ?></td>
                                        <td><?php echo htmlspecialchars($ap['doctor'] ?? '—'); ?></td>
                                        <td><?php echo htmlspecialchars($ap['reason']); ?></td>
                                        <td style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($ap['note'] ?? ''); ?></td>
                                        <td><span class="sbadge bg-<?php echo $abc; ?>-transparent text-<?php echo $abc; ?>"><?php echo $as; ?></span></td>
                                        <td>
                                            <button class="btn btn-sm btn-soft-success border-0" style="font-size:12px;"
                                                onclick="openCheckin('<?php echo $ap['uin']; ?>','<?php echo addslashes($ap['fullname']); ?>')">
                                                <i class="fe fe-log-in me-1"></i>Check In
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile;
                                    if ($ac == 0): ?>
                                    <tr><td colspan="7" class="text-center py-4 text-muted" style="font-size:13px;">No appointments today.</td></tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB: WALK-IN LABS -->
                        <div class="tab-pane" id="tab-walkin">
                            <div class="table-responsive">
                                <table class="table ife-table mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-3">Patient</th>
                                            <th>Lab Test</th>
                                            <th>Expected Date</th>
                                            <th>Status</th>
                                            <th>Result</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $wc = 0;
                                    while ($wl = mysqli_fetch_assoc($walkin_lab_result)):
                                        $wc++;
                                        $ls  = $wl['status'];
                                        $lbc = $ls == 'completed' ? 'success' : ($ls == 'inprogress' ? 'primary' : 'warning');
                                        $has_photo = !empty($wl['passport']) && file_exists("passport/" . $wl['passport']);
                                    ?>
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if ($has_photo): ?>
                                                    <img src="passport/<?php echo htmlspecialchars($wl['passport']); ?>" class="patient-avatar">
                                                <?php else: ?>
                                                    <div class="avatar-placeholder" style="background:var(--ife-danger-light);color:var(--ife-danger);">
                                                        <i class="fe fe-user"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div style="font-weight:600;"><?php echo htmlspecialchars($wl['fullname']); ?></div>
                                                    <div style="font-size:11px;color:var(--ife-muted);"><?php echo $wl['uin']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="sbadge bg-info-transparent text-info"><?php echo htmlspecialchars($wl['lab_name']); ?></span></td>
                                        <td style="font-size:12px;">
                                            <?php echo (!empty($wl['expected_date']) && $wl['expected_date'] != '0000-00-00')
                                                ? date('d M Y', strtotime($wl['expected_date']))
                                                : '<span class="text-muted">—</span>'; ?>
                                        </td>
                                        <td><span class="sbadge bg-<?php echo $lbc; ?>-transparent text-<?php echo $lbc; ?>"><?php echo ucfirst($ls); ?></span></td>
                                        <td>
                                            <?php if ($ls == 'completed' && !empty($wl['result_file'])): ?>
                                                <a href="lab_results/<?php echo $wl['result_file']; ?>" target="_blank"
                                                   class="btn btn-sm btn-soft-success border-0" style="font-size:12px;">
                                                    <i class="fe fe-file me-1"></i>View
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted" style="font-size:12px;">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile;
                                    if ($wc == 0): ?>
                                    <tr><td colspan="5" class="text-center py-4 text-muted" style="font-size:13px;">No walk-in lab requests today.</td></tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB: REGISTERED TODAY -->
                        <div class="tab-pane" id="tab-registered">
                            <div class="table-responsive">
                                <table class="table ife-table mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-3">Patient</th>
                                            <th>Gender / Age</th>
                                            <th>Blood Group</th>
                                            <th>Type</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $rc = 0;
                                    while ($rp = mysqli_fetch_assoc($reg_result)):
                                        $rc++;
                                        $has_photo = !empty($rp['passport']) && file_exists("passport/" . $rp['passport']);
                                    ?>
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if ($has_photo): ?>
                                                    <img src="passport/<?php echo htmlspecialchars($rp['passport']); ?>" class="patient-avatar">
                                                <?php else: ?>
                                                    <div class="avatar-placeholder" style="background:var(--ife-primary-light);color:var(--ife-primary);font-weight:700;">
                                                        <?php echo strtoupper(substr($rp['fullname'], 0, 1)); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div style="font-weight:600;"><?php echo htmlspecialchars($rp['fullname']); ?></div>
                                                    <div style="font-size:11px;color:var(--ife-muted);"><?php echo $rp['uin']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo $rp['gender']; ?>, <?php echo $rp['age']; ?> yrs</td>
                                        <td><?php echo $rp['bg'] ?? '—'; ?></td>
                                        <td><span class="sbadge bg-info-transparent text-info"><?php echo $rp['type']; ?></span></td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button class="btn btn-sm btn-soft-success border-0" style="font-size:12px;"
                                                    onclick="openCheckin('<?php echo $rp['uin']; ?>','<?php echo addslashes($rp['fullname']); ?>')">
                                                    <i class="fe fe-log-in me-1"></i>Check In
                                                </button>
                                                <a href="receppatient-details.php?uin=<?php echo $rp['uin']; ?>"
                                                   class="btn btn-sm btn-soft-primary border-0" style="font-size:12px;">Profile</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile;
                                    if ($rc == 0): ?>
                                    <tr><td colspan="5" class="text-center py-4 text-muted" style="font-size:13px;">No patients registered today.</td></tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div><!-- /tab-content -->
                </div>
            </div>
        </div>
    </div>

    <!-- ══ PAYMENTS SECTION ══ -->
    <!-- Pending Payments -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card section-card">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="section-title mb-0">
                        <i class="fe fe-clock me-2 text-warning"></i>
                        Pending Payments
                        <span class="badge ms-2" style="background:var(--ife-warning);font-size:10px;"><?php echo $pending_pay_count; ?></span>
                    </h5>
                    <a href="payment.php" class="btn btn-sm btn-soft-primary border-0">
                        <i class="fe fe-credit-card me-1"></i>Process Payment
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table ife-table mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">Patient</th>
                                    <th>Visit ID</th>
                                    <th>Doctor</th>
                                    <th>Lab Test</th>
                                    <th>Lab Fee</th>
                                    <th>Drugs</th>
                                    <th>Est. Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $ppc = 0;
                            while ($pv = mysqli_fetch_assoc($pending_pay_result)):
                                $ppc++;
                                $vid = $pv['visit_id'];

                                $lab_r      = mysqli_fetch_assoc(mysqli_query($conn,
                                    "SELECT lab_name, status FROM labemr WHERE visit_id='" . mysqli_real_escape_string($conn, $vid) . "' LIMIT 1"));
                                $lab_name   = $lab_r ? $lab_r['lab_name'] : '';
                                $lab_status = $lab_r ? $lab_r['status'] : '';
                                $lab_fee    = ($lab_name && isset($lab_fee_map[$lab_name]))
                                              ? $lab_fee_map[$lab_name] : ($lab_name ? 10 : 0);

                                $med_count  = mysqli_fetch_row(mysqli_query($conn,
                                    "SELECT COUNT(*) FROM prescriptionemr WHERE visit_id='" . mysqli_real_escape_string($conn, $vid) . "'"))[0];

                                $reg_fee = isset($reg_fee_map[$pv['card_type']]) ? $reg_fee_map[$pv['card_type']] : 10;
                                $est     = $reg_fee + 200 + $lab_fee;

                                $has_photo = !empty($pv['passport']) && file_exists("passport/" . $pv['passport']);
                            ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if ($has_photo): ?>
                                            <img src="passport/<?php echo htmlspecialchars($pv['passport']); ?>" class="patient-avatar">
                                        <?php else: ?>
                                            <div class="avatar-placeholder" style="background:var(--ife-danger-light);color:var(--ife-danger);">
                                                <i class="fe fe-user"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div style="font-weight:600;"><?php echo htmlspecialchars($pv['fullname']); ?></div>
                                            <div style="font-size:11px;color:var(--ife-muted);"><?php echo $pv['uin']; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:12px;color:var(--ife-muted);"><?php echo htmlspecialchars($vid); ?></td>
                                <td style="font-size:13px;"><?php echo htmlspecialchars($pv['doctor']); ?></td>
                                <td>
                                    <?php if ($lab_name): ?>
                                        <span class="sbadge bg-info-transparent text-info"><?php echo htmlspecialchars($lab_name); ?></span>
                                        <br><small class="text-muted"><?php echo ucfirst($lab_status); ?></small>
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size:12px;">None</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo $lab_fee > 0
                                        ? '<strong style="color:var(--ife-warning);">₦' . $lab_fee . '</strong>'
                                        : '<span class="text-muted">—</span>'; ?>
                                </td>
                                <td>
                                    <?php echo $med_count > 0
                                        ? '<span class="sbadge bg-danger-transparent text-danger">' . $med_count . ' drug(s)</span>'
                                        : '<span class="text-muted" style="font-size:12px;">None</span>'; ?>
                                </td>
                                <td>
                                    <strong style="color:var(--ife-success);">₦<?php echo number_format($est, 2); ?></strong>
                                    <br><small class="text-muted">excl. drugs</small>
                                </td>
                                <td>
                                    <a href="create_bill.php?visit_id=<?php echo htmlspecialchars($vid); ?>"
                                       class="btn btn-sm btn-danger border-0" style="font-size:12px;">
                                        <i class="fe fe-credit-card me-1"></i>Pay Now
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile;
                            if ($ppc == 0): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted" style="font-size:13px;">
                                    <i class="fe fe-check-circle text-success me-1"></i>All payments settled for today.
                                </td>
                            </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Completed Payments -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card section-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="section-title mb-0">
                        <i class="fe fe-check-circle me-2 text-success"></i>
                        Completed Payments Today
                        <span class="badge ms-2" style="background:var(--ife-success);font-size:10px;"><?php echo $completed_pay_count; ?></span>
                    </h5>
                    <a href="all-payments.php" class="btn btn-sm btn-soft-success border-0">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table ife-table mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">Patient</th>
                                    <th>Ref</th>
                                    <th>Lab Fee</th>
                                    <th>Drug Fee</th>
                                    <th>Grand Total</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $dpc = 0;
                            while ($dp = mysqli_fetch_assoc($done_pay_result)):
                                $dpc++;
                            ?>
                            <tr>
                                <td class="ps-3">
                                    <div style="font-weight:600;font-size:13px;"><?php echo htmlspecialchars($dp['fullname']); ?></div>
                                    <div style="font-size:11px;color:var(--ife-muted);"><?php echo $dp['uin']; ?></div>
                                </td>
                                <td style="font-size:12px;color:var(--ife-primary);"><?php echo htmlspecialchars($dp['payment_ref'] ?? '—'); ?></td>
                                <td>
                                    <?php echo !empty($dp['has_lab'])
                                        ? '₦' . number_format($dp['lab_total'], 2)
                                        : '<span class="text-muted">—</span>'; ?>
                                </td>
                                <td>
                                    <?php echo !empty($dp['has_drugs'])
                                        ? '₦' . number_format($dp['drug_total'], 2)
                                        : '<span class="text-muted">—</span>'; ?>
                                </td>
                                <td><strong style="color:var(--ife-success);">₦<?php echo number_format($dp['grand_total'] ?? 0, 2); ?></strong></td>
                                <td style="font-size:13px;"><?php echo htmlspecialchars($dp['payment_method'] ?? '—'); ?></td>
                                <td><span class="sbadge bg-success-transparent text-success">Paid</span></td>
                            </tr>
                            <?php endwhile;
                            if ($dpc == 0): ?>
                            <tr><td colspan="7" class="text-center py-4 text-muted" style="font-size:13px;">No completed payments today.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div><!-- /main-container -->
</div><!-- /side-app -->
</div><!-- /main-content -->

<!-- ══ CHECK IN MODAL ══ -->
<div class="modal fade" id="checkinModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:none;">
            <div class="modal-header checkin-header">
                <h5 class="modal-title text-white fw-bold">
                    <i class="fe fe-log-in me-2"></i>Check In Patient
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="checkin-label">Patient <span class="text-danger">*</span></label>
                        <select class="form-select checkin-control" name="uin" id="checkin_uin" required>
                            <option value="">-- Select Patient --</option>
                            <?php foreach ($all_patients as $ap): ?>
                            <option value="<?php echo htmlspecialchars($ap['uin']); ?>">
                                <?php echo htmlspecialchars($ap['fullname']); ?> (<?php echo htmlspecialchars($ap['uin']); ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="checkin-label">Doctor <span class="text-danger">*</span></label>
                        <select class="form-select checkin-control" name="doctor" required onchange="autofillDept(this)">
                            <option value="">-- Select Doctor --</option>
                            <?php foreach ($doctors as $doc): ?>
                            <option value="<?php echo htmlspecialchars($doc['fullname']); ?>"
        data-dept="<?php echo htmlspecialchars($doc['role'] ?? 'General'); ?>">
                                <?php echo htmlspecialchars($doc['fullname']); ?>
                                <?php if (!empty($doc['department'])): ?>(<?php echo $doc['department']; ?>)<?php endif; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="checkin-label">Department <span class="text-danger">*</span></label>
                        <input type="text" class="form-control checkin-control" name="department" id="checkin_dept"
       placeholder="Type department (e.g. General, Surgery...)">
                    </div>
                    <div class="mb-1">
                        <label class="checkin-label">Reason for Visit <span class="text-danger">*</span></label>
                        <input type="text" class="form-control checkin-control" name="reason"
                               placeholder="e.g. Fever, Checkup, Follow-up..." required>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--ife-border);">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="checkin" class="btn btn-success px-4">
                        <i class="fe fe-log-in me-1"></i>Check In
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 text-center">
                Copyright © <span id="yr"></span>
                <a href="javascript:void(0)">IFE EMR</a>. Designed with
                <span class="fa fa-heart text-danger"></span> by
                <a href="javascript:void(0)">Ifeoluwa</a>. All rights reserved.
            </div>
        </div>
    </div>
</footer>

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
<script src="assets/switcher/js/switcher.js"></script>

<script>
document.getElementById('yr').textContent = new Date().getFullYear();

// Open check-in modal pre-filled with patient
function openCheckin(uin, name) {
    document.getElementById('checkin_uin').value = uin;
    new bootstrap.Modal(document.getElementById('checkinModal')).show();
}

// Auto-fill department when doctor changes
function autofillDept(sel) {
    const dept = sel.options[sel.selectedIndex].getAttribute('data-dept');
    document.getElementById('checkin_dept').value = dept || '';
}
</script>
</body>
</html>