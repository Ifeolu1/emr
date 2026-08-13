<?php
include('staffsession_check.php');
include('db_conn.php');
$today      = date('Y-m-d');
$staff_name = $session_fullname;
$hour       = date('H');

// Stats
$total_pending   = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM labemr WHERE status='Pending'"))['total'];
$completed_today = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM labemr WHERE status='Completed' AND `date`='$today'"))['total'];
$total_today     = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM labemr WHERE `date`='$today'"))['total'];
$total_all       = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM labemr"))['total'];
$progress_row   = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM labemr WHERE status='inprogress'"));
$total_progress = $progress_row[0];

// Monthly data for chart
$months_labels = []; $months_data = [];
for ($i = 5; $i >= 0; $i--) {
    $m     = date('Y-m', strtotime("-$i months"));
    $label = date('M', strtotime("-$i months"));
    $count = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM labemr WHERE DATE_FORMAT(`date`,'%Y-%m')='$m'"))['total'];
    $months_labels[] = $label;
    $months_data[]   = $count;
}

// Pending lab requests
$pending_result = mysqli_query($conn, "SELECT * FROM labemr WHERE status='Pending' ORDER BY id ASC");

// Completed today
$completed_result = mysqli_query($conn, "SELECT * FROM labemr WHERE status='Completed' AND `date`='$today' ORDER BY id DESC");

// All history
$history_result = mysqli_query($conn, "SELECT * FROM labemr ORDER BY id DESC LIMIT 20");

// HANDLE RESULT SUBMISSION
if (isset($_POST['submit_result'])) {
    $lab_id     = mysqli_real_escape_string($conn, $_POST['lab_id']);
    $result_txt = mysqli_real_escape_string($conn, $_POST['result_notes']);
    $file_name  = '';

    // Handle file upload
    if (!empty($_FILES['result_file']['name'])) {
        $allowed = ['pdf','jpg','jpeg','png'];
        $ext     = strtolower(pathinfo($_FILES['result_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $file_name = 'LAB_' . $lab_id . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['result_file']['tmp_name'], 'lab_results/' . $file_name);
        }
    }

    $update_sql = "UPDATE labemr SET 
        result_notes='$result_txt',
        result_file='$file_name',
        status='Completed',
        staff_name='".mysqli_real_escape_string($conn,$session_fullname)."',
        staff_role='".mysqli_real_escape_string($conn,$session_role)."'
        WHERE id='$lab_id'";

    mysqli_query($conn, $update_sql);
    echo "<script>alert('Lab result submitted successfully.'); location.href='labdash.php';</script>";
    exit;
}
?>
<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">
    <title>Lab Dashboard</title>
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

        /* Lab request card */
        .lab-card { border:1.5px solid #f1f5ff;border-radius:14px;padding:16px;transition:box-shadow .2s; margin-bottom:12px; }
        .lab-card:hover { box-shadow:0 4px 16px rgba(99,102,241,.10);border-color:#c7d2fe; }
        .lab-card .patient-name { font-size:15px;font-weight:700;color:#1a1a2e; }
        .lab-card .lab-note-text { font-size:13px;color:#374151;background:#f8f9ff;border-radius:8px;padding:8px 12px;margin:8px 0; }
        .lab-card .meta { font-size:12px;color:#9ca3af; }

        /* Result modal */
        .result-form label { font-size:13px;font-weight:600;color:#374151; }
        .result-form .form-control { font-size:13px;border-radius:10px; }
        .result-form textarea { resize:vertical;min-height:100px; }

        /* Table */
        .lab-table th { font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;background:#f8f9ff;border:none;padding:10px 14px; }
        .lab-table td { font-size:13px;vertical-align:middle;border-color:#f1f5ff;padding:10px 14px; }
        .lab-table tr:hover td { background:#f8f9ff; }

        .status-badge { font-size:11px;padding:4px 12px;border-radius:20px;font-weight:600; }

        /* Tab nav */
        .lab-tabs .nav-link { font-size:13px;font-weight:600;color:#6b7280;border:none;padding:8px 18px;border-radius:20px; }
        .lab-tabs .nav-link.active { background:#6366f1;color:#fff; }

        /* Profile strip */
        .lab-profile-strip { background:linear-gradient(135deg,#f59e0b 0%,#fbbf24 100%);border-radius:16px;color:#fff;padding:20px 24px; }

        /* File preview */
        .file-preview { display:inline-flex;align-items:center;gap:6px;background:#f1f5ff;border-radius:8px;padding:4px 10px;font-size:12px;color:#6366f1;text-decoration:none;font-weight:600; }
        .file-preview:hover { background:#e0e7ff;color:#4338ca; }
    </style>
</head>
<body class="app sidebar-mini ltr light-mode">
<?php include("labmenu.php"); ?>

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
                echo "$greet, $session_fullname";
            ?>
            </h1>
            <p class="text-muted mb-0" style="font-size:13px;">
                <strong style="color:#f59e0b;"><?php echo $total_pending; ?></strong> pending lab request(s) awaiting results.
            </p>
        </div>
        <div><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="labdash.php">Home</a></li>
            <li class="breadcrumb-item active">Lab Dashboard</li>
        </ol></div>

    <!-- ══ ROW 1 — STAT CARDS ══ -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#fef9c3;color:#f59e0b;"><i class="fe fe-clock"></i></div>
                    <div>
                        <div class="stat-value" style="color:#f59e0b;"><?php echo $total_pending; ?></div>
                        <div class="stat-label">Pending Requests</div>
                    </div>
                </div>
                <?php if ($total_pending > 0): ?>
                <div class="mt-2" style="font-size:12px;color:#f59e0b;font-weight:600;">⚠ Action required</div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#dcfce7;color:#22c55e;"><i class="fe fe-check-circle"></i></div>
                    <div>
                        <div class="stat-value" style="color:#22c55e;"><?php echo $total_progress; ?></div>
                        <div class="stat-label">In Progress</div>
                    </div>
                </div>
                <small class="text-muted">Currently processing</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#dcfce7;color:#22c55e;"><i class="fe fe-check-circle"></i></div>
                    <div>
                        <div class="stat-value" style="color:#22c55e;"><?php echo $completed_today; ?></div>
                        <div class="stat-label">Completed Today</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#e0f2fe;color:#0ea5e9;"><i class="fe fe-calendar"></i></div>
                    <div>
                        <div class="stat-value" style="color:#0ea5e9;"><?php echo $total_today; ?></div>
                        <div class="stat-label">Total Requests Today</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#e0e7ff;color:#6366f1;"><i class="fe fe-activity"></i></div>
                    <div>
                        <div class="stat-value" style="color:#6366f1;"><?php echo $total_all; ?></div>
                        <div class="stat-label">All Time Tests</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ══ ROW 2 — PROFILE + CHART ══ -->
    <div class="row g-3 mb-4">

            <!-- Progress -->
            <div class="card">
                <div class="card-header"><h5 class="section-title mb-0">Today's Progress</h5></div>
                <div class="card-body">
                    <?php
                    $done_pct = $total_today > 0 ? round(($completed_today / $total_today) * 100) : 0;
                    $pend_pct = $total_today > 0 ? round(($total_pending / $total_today) * 100) : 0;
                    ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span style="font-size:13px;font-weight:600;color:#22c55e;">Completed</span>
                            <span style="font-size:13px;font-weight:700;"><?php echo $done_pct; ?>%</span>
                        </div>
                        <div style="height:10px;background:#f1f5ff;border-radius:8px;overflow:hidden;">
                            <div style="height:100%;width:<?php echo $done_pct; ?>%;background:#22c55e;border-radius:8px;"></div>
                        </div>
                        <span style="font-size:11px;color:#9ca3af;"><?php echo $completed_today; ?> of <?php echo $total_today; ?> completed</span>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span style="font-size:13px;font-weight:600;color:#f59e0b;">Pending</span>
                            <span style="font-size:13px;font-weight:700;"><?php echo $pend_pct; ?>%</span>
                        </div>
                        <div style="height:10px;background:#f1f5ff;border-radius:8px;overflow:hidden;">
                            <div style="height:100%;width:<?php echo $pend_pct; ?>%;background:#f59e0b;border-radius:8px;"></div>
                        </div>
                        <span style="font-size:11px;color:#9ca3af;"><?php echo $total_pending; ?> still pending</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Chart -->
        <div class="col-xl-8 col-md-12">
            <div class="card h-100">
                <div class="card-header"><h5 class="section-title mb-0">Monthly Lab Requests (Last 6 Months)</h5></div>
                <div class="card-body d-flex align-items-center">
                    <canvas id="labMonthlyChart" height="140"></canvas>
                </div>
            </div>
        </div>

    </div>

    <!-- ══ ROW 3 — MAIN TABS ══ -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="section-title mb-0">Lab Requests</h5>
                    <ul class="nav lab-tabs" id="labTabs">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#tab-pending">
                                Pending
                                <?php if ($total_pending > 0): ?>
                                <span class="badge bg-danger ms-1" style="font-size:10px;"><?php echo $total_pending; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-today">Completed Today</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab-history">All History</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">

                        <!-- PENDING TAB -->
                        <div class="tab-pane active" id="tab-pending">
                            <?php
                            mysqli_data_seek($pending_result, 0);
                            $pcount = 0;
                            while ($lab = mysqli_fetch_array($pending_result)):
                                $pcount++;
                            ?>
                            <div class="lab-card">
                                <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                                    <div class="flex-grow-1">
                                        <!-- Patient info -->
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <div style="width:36px;height:36px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;color:#6366f1;font-size:14px;flex-shrink:0;">
                                                <i class="fe fe-user"></i>
                                            </div>
                                            <div>
                                                <div class="patient-name"><?php echo htmlspecialchars($lab['fullname']); ?></div>
                                                <div class="meta"><?php echo htmlspecialchars($lab['uin']); ?> · <?php echo date('d M Y', strtotime($lab['date'])); ?></div>
                                            </div>
                                        </div>
                                        <!-- Lab note -->
                                        <div class="lab-note-text">
                                            <strong style="font-size:11px;color:#6366f1;text-transform:uppercase;letter-spacing:.05em;">Test Requested:</strong><br>
                                            <?php echo nl2br(htmlspecialchars($lab['lab_name'])); ?>
                                        </div>
                                        <div class="meta">
                                            Requested by: <strong><?php echo htmlspecialchars($lab['staff_name']); ?></strong>
                                            (<?php echo htmlspecialchars($lab['staff_role']); ?>)
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column align-items-end gap-2">
                                        <span class="status-badge" style="background:#fef9c3;color:#92660a;">Pending</span>
                                        <button class="btn btn-primary btn-sm px-3"
                                            data-bs-toggle="modal"
                                            data-bs-target="#resultModal"
                                            data-lab-id="<?php echo $lab['id']; ?>"
                                            data-patient="<?php echo htmlspecialchars($lab['fullname']); ?>"
                                            data-labname="<?php echo htmlspecialchars($lab['lab_name']); ?>">
                                            <i class="fe fe-upload me-1"></i> Enter Result
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile;
                            if ($pcount == 0): ?>
                            <div class="text-center py-5">
                                <i class="fe fe-check-circle" style="font-size:48px;color:#22c55e;"></i>
                                <h6 class="mt-3" style="color:#374151;">All lab requests completed!</h6>
                                <p class="text-muted" style="font-size:13px;">No pending tests at the moment.</p>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- COMPLETED TODAY TAB -->
                        <div class="tab-pane" id="tab-today">
                            <?php
                            $ccount = 0;
                            while ($lab = mysqli_fetch_array($completed_result)):
                                $ccount++;
                            ?>
                            <div class="lab-card" style="border-color:#dcfce7;">
                                <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <div style="width:36px;height:36px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;color:#22c55e;font-size:14px;flex-shrink:0;">
                                                <i class="fe fe-check"></i>
                                            </div>
                                            <div>
                                                <div class="patient-name"><?php echo htmlspecialchars($lab['fullname']); ?></div>
                                                <div class="meta"><?php echo htmlspecialchars($lab['uin']); ?> · <?php echo date('d M Y', strtotime($lab['date'])); ?></div>
                                            </div>
                                        </div>
                                        <div class="lab-note-text">
                                            <strong style="font-size:11px;color:#6366f1;text-transform:uppercase;letter-spacing:.05em;">Test:</strong><br>
                                            <?php echo nl2br(htmlspecialchars($lab['lab_name'])); ?>
                                        </div>
                                        <?php if (!empty($lab['result'])): ?>
                                        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:8px 12px;font-size:13px;color:#166534;">
                                            <strong style="font-size:11px;text-transform:uppercase;letter-spacing:.05em;">Result:</strong><br>
                                            <?php echo nl2br(htmlspecialchars($lab['result'])); ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex flex-column align-items-end gap-2">
                                        <span class="status-badge" style="background:#dcfce7;color:#166534;">Completed</span>
                                        <?php if (!empty($lab['result_file'])): ?>
                                        <a href="uploads/lab_results/<?php echo htmlspecialchars($lab['result_file']); ?>" target="_blank" class="file-preview">
                                            <i class="fe fe-paperclip"></i> View File
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile;
                            if ($ccount == 0): ?>
                            <div class="text-center py-4 text-muted" style="font-size:13px;">No labs completed today yet.</div>
                            <?php endif; ?>
                        </div>

                        <!-- ALL HISTORY TAB -->
                        <div class="tab-pane" id="tab-history">
                            <div class="table-responsive">
                                <table class="table lab-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Patient</th>
                                            <th>Test Requested</th>
                                            <th>Requested By</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Result</th>
                                            <th>File</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $hnum = 1;
                                    while ($lab = mysqli_fetch_array($history_result)):
                                        $s  = $lab['status'];
                                        $sc = $s=='Completed' ? '#dcfce7;color:#166534' : '#fef9c3;color:#92660a';
                                    ?>
                                    <tr>
                                        <td style="color:#9ca3af;"><?php echo $hnum++; ?></td>
                                        <td>
                                            <div style="font-weight:600;"><?php echo htmlspecialchars($lab['fullname']); ?></div>
                                            <div style="font-size:11px;color:#9ca3af;"><?php echo htmlspecialchars($lab['uin']); ?></div>
                                        </td>
                                        <td style="max-width:200px;">
                                            <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;" title="<?php echo htmlspecialchars($lab['lab_name']); ?>">
                                                <?php echo htmlspecialchars($lab['lab_name']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($lab['staff_name']); ?></td>
                                        <td style="color:#9ca3af;"><?php echo date('d M Y', strtotime($lab['date'])); ?></td>
                                        <td><span class="status-badge" style="background:<?php echo $sc; ?>"><?php echo $s; ?></span></td>
                                        <td style="max-width:150px;">
                                            <?php if (!empty($lab['result'])): ?>
                                            <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:140px;font-size:12px;" title="<?php echo htmlspecialchars($lab['result']); ?>">
                                                <?php echo htmlspecialchars($lab['result']); ?>
                                            </div>
                                            <?php else: ?><span style="color:#d1d5db;">—</span><?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($lab['result_file'])): ?>
                                            <a href="<?php echo htmlspecialchars($lab['result_file']); ?>" target="_blank" class="file-preview">
    <i class="fe fe-file"></i> View
</a>
                                            <?php else: ?><span style="color:#d1d5db;">—</span><?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($s == 'Pending'): ?>
                                            <button class="btn btn-sm btn-primary px-3"
                                                data-bs-toggle="modal"
                                                data-bs-target="#resultModal"
                                                data-lab-id="<?php echo $lab['id']; ?>"
                                                data-patient="<?php echo htmlspecialchars($lab['fullname']); ?>"
                                                data-labname="<?php echo htmlspecialchars($lab['lab_name']); ?>">
                                                <i class="fe fe-upload me-1"></i>Enter
                                            </button>
                                            <?php else: ?>
                                            <span style="font-size:12px;color:#22c55e;font-weight:600;"><i class="fe fe-check me-1"></i>Done</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</div></div></div>

<!-- ══ RESULT MODAL ══ -->
<div class="modal fade" id="resultModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:none;">
            <div class="modal-header" style="background:linear-gradient(135deg,#6366f1,#818cf8);border-radius:16px 16px 0 0;">
                <h5 class="modal-title" style="color:#fff;font-weight:700;"><i class="fe fe-activity me-2"></i>Enter Lab Result</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data" class="result-form">
                <div class="modal-body p-4">
                    <input type="hidden" name="lab_id" id="modal_lab_id">

                    <!-- Patient info display -->
                    <div style="background:#f8f9ff;border-radius:10px;padding:12px 16px;margin-bottom:16px;">
                        <div style="font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;">Patient</div>
                        <div id="modal_patient_name" style="font-size:15px;font-weight:700;color:#1a1a2e;"></div>
                        <div style="font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-top:8px;">Test Requested</div>
                        <div id="modal_lab_name" style="font-size:13px;color:#374151;"></div>
                    </div>

                    <!-- Result text -->
                    <div class="mb-3">
                        <label>Result / Findings <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="result" placeholder="Enter lab result, findings, values..." required></textarea>
                    </div>

                    <!-- File upload -->
                    <div class="mb-2">
                        <label>Attach File <span style="font-size:12px;color:#9ca3af;">(PDF, JPG, PNG — optional)</span></label>
                        <input type="file" class="form-control" name="result_file" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f1f5ff;">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit_result" class="btn btn-primary px-4">
                        <i class="fe fe-check me-1"></i>Submit Result
                    </button>
                </div>
            </form>
        </div>
    </div>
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

// Populate modal with lab data
document.getElementById('resultModal').addEventListener('show.bs.modal', function (e) {
    const btn = e.relatedTarget;
    document.getElementById('modal_lab_id').value      = btn.getAttribute('data-lab-id');
    document.getElementById('modal_patient_name').textContent = btn.getAttribute('data-patient');
    document.getElementById('modal_lab_name').textContent     = btn.getAttribute('data-labname');
});

// Monthly Chart
new Chart(document.getElementById('labMonthlyChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($months_labels); ?>,
        datasets: [
            {
                label: 'Lab Requests',
                data: <?php echo json_encode($months_data); ?>,
                backgroundColor: 'rgba(245,158,11,0.75)',
                borderColor: '#f59e0b',
                borderWidth: 2,
                borderRadius: 8,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: '#f1f5ff' } },
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});
</script>
</body>
</html>