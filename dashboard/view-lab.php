<?php
include('session_check.php');
include('db_conn.php');

$id     = isset($_GET['id']) ? intval($_GET['id']) : 0;
$lab    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM labemr WHERE id = $id"));

if (!$lab) {
    echo "<script>alert('Lab record not found.'); location.href='labresults.php'</script>";
    exit;
}

$patient = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM patientemr WHERE uin='" . mysqli_real_escape_string($conn, $lab['uin']) . "'"));

// FIX: correct column names from DB
$requested   = (!empty($lab['date'])          && $lab['date']          != '0000-00-00') ? date('jS M Y', strtotime($lab['date']))          : '—';
$expected    = (!empty($lab['expected_date']) && $lab['expected_date'] != '0000-00-00') ? date('jS M Y', strtotime($lab['expected_date'])) : '—';
$completed   = (!empty($lab['completed_date'])&& $lab['completed_date']!= '0000-00-00') ? date('jS M Y', strtotime($lab['completed_date'])): '—';
$result_type = !empty($lab['result_type']) ? $lab['result_type'] : 'Scheduled';
$status      = $lab['status'];
?>
<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>View Lab Result</title>
    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">
    <style>
        .badge-pending   { background:#fff3cd; color:#856404; border:1px solid #ffc107; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600; }
        .badge-completed { background:#d1fae5; color:#065f46; border:1px solid #34d399; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600; }
        .info-cell .lbl  { font-size:11px; font-weight:700; color:#9ca3af; text-transform:uppercase; letter-spacing:.05em; margin-bottom:3px; }
        .info-cell .val  { font-size:14px; font-weight:600; color:#1a1a2e; }
        .notes-box       { background:#f8faff; border:1px dashed #c7d2fe; border-radius:8px; padding:1rem 1.25rem; font-size:14px; color:#374151; white-space:pre-wrap; }
        .no-result-box   { text-align:center; padding:2.5rem 1rem; background:#fafafa; border:2px dashed #e5e7eb; border-radius:10px; color:#9ca3af; font-size:14px; }
        .file-wrap       { border:1px solid #e0e7ff; border-radius:10px; overflow:hidden; }
        .file-wrap img   { width:100%; max-height:480px; object-fit:contain; display:block; }
        .file-wrap iframe{ width:100%; height:580px; border:none; display:block; }
        @media print { .no-print { display:none !important; } }
    </style>
</head>

<body class="app sidebar-mini ltr light-mode">
    <?php include('menu.php'); ?>

    <div class="main-content app-content mt-0">
        <div class="side-app">
            <div class="main-container container-fluid">

                <div class="page-header">
                    <h1 class="page-title">View Lab Result</h1>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="labresults.php">Lab Results</a></li>
                        <li class="breadcrumb-item active">View</li>
                    </ol>
                </div>

                <!-- Action bar -->
                <div class="d-flex align-items-center justify-content-between mb-3 no-print">
                    <a href="labresults.php" class="btn btn-light btn-sm">
                        <i class="fe fe-arrow-left me-1"></i> Back
                    </a>
                    <div class="d-flex gap-2">
                        <?php if ($status != 'Completed'): ?>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#completeModal"
                            data-id="<?php echo $lab['id']; ?>"
                            data-patient="<?php echo htmlspecialchars($lab['fullname']); ?>"
                            data-test="<?php echo htmlspecialchars($lab['lab_name']); ?>">
                            <i class="fe fe-check me-1"></i> Mark Completed
                        </button>
                        <?php endif; ?>
                        <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                            <i class="fe fe-printer me-1"></i> Print
                        </button>
                    </div>
                </div>

                <div class="row row-sm">
                    <div class="col-lg-12">

                        <!-- Patient + Status -->
                        <div class="card mb-3">
                            <div class="card-body py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <?php if ($patient && !empty($patient['passport'])): ?>
                                        <img src="passport/<?php echo htmlspecialchars($patient['passport']); ?>"
                                             style="width:52px;height:52px;border-radius:10px;object-fit:cover;border:2px solid #e0e7ff;">
                                    <?php else: ?>
                                        <div style="width:52px;height:52px;border-radius:10px;background:#eef2ff;display:flex;align-items:center;justify-content:center;">
                                            <i class="fe fe-user" style="color:#6366f1;font-size:22px;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <div style="font-size:15px;font-weight:700;color:#1a1a2e;"><?php echo htmlspecialchars($lab['fullname']); ?></div>
                                        <div style="font-size:12px;color:#6b7280;">
                                            UIN: <?php echo htmlspecialchars($lab['uin']); ?>
                                            <?php if ($patient): ?>
                                                &nbsp;·&nbsp; <?php echo htmlspecialchars($patient['age']); ?> Yrs
                                                &nbsp;·&nbsp; <?php echo htmlspecialchars($patient['gender']); ?>
                                                <?php if (!empty($patient['bg'])): ?>&nbsp;·&nbsp; <?php echo htmlspecialchars($patient['bg']); ?><?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if ($status == 'Completed'): ?>
                                            <span class="badge-completed"><i class="fe fe-check-circle me-1"></i>Completed</span>
                                        <?php else: ?>
                                            <span class="badge-pending"><i class="fe fe-clock me-1"></i>Pending</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Lab Details -->
                        <div class="card mb-3">
                            <div class="card-header"><h5 class="mb-0">Lab Request Details</h5></div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4 info-cell">
                                        <div class="lbl">Test Name</div>
                                        <!-- FIX: was lab['lab_note'] → correct column is lab_name -->
                                        <div class="val"><?php echo htmlspecialchars($lab['lab_name']); ?></div>
                                    </div>
                                    <div class="col-md-4 info-cell">
                                        <div class="lbl">Requested By</div>
                                        <div class="val"><?php echo htmlspecialchars($lab['staff_name']); ?></div>
                                    </div>
                                    <div class="col-md-4 info-cell">
                                        <div class="lbl">Department</div>
                                        <div class="val"><?php echo htmlspecialchars($lab['staff_role']); ?></div>
                                    </div>
                                    <div class="col-md-4 info-cell">
                                        <div class="lbl">Result Type</div>
                                        <div class="val"><?php echo htmlspecialchars($result_type); ?></div>
                                    </div>
                                    <div class="col-md-4 info-cell">
                                        <!-- FIX: was requested_date → correct column is date -->
                                        <div class="lbl">Requested Date</div>
                                        <div class="val"><?php echo $requested; ?></div>
                                    </div>
                                    <div class="col-md-4 info-cell">
                                        <div class="lbl">Expected Date</div>
                                        <div class="val"><?php echo $expected; ?></div>
                                    </div>
                                    <?php if ($status == 'Completed'): ?>
                                    <div class="col-md-4 info-cell">
                                        <div class="lbl">Completed Date</div>
                                        <div class="val"><?php echo $completed; ?></div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Result Notes -->
                        <div class="card mb-3">
                            <div class="card-header"><h5 class="mb-0"><i class="fe fe-file-text me-2" style="color:#6366f1;"></i>Result Notes</h5></div>
                            <div class="card-body">
                                <?php if (!empty($lab['result_notes'])): ?>
                                    <div class="notes-box"><?php echo htmlspecialchars($lab['result_notes']); ?></div>
                                <?php else: ?>
                                    <div class="no-result-box"><i class="fe fe-edit-2 d-block mb-2" style="font-size:32px;"></i>No result notes yet.</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Result File -->
                        <div class="card mb-4">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <h5 class="mb-0"><i class="fe fe-paperclip me-2" style="color:#6366f1;"></i>Result File</h5>
                                <?php if (!empty($lab['result_file'])): ?>
                                <a href="<?php echo htmlspecialchars($lab['result_file']); ?>"
                                   download class="btn btn-sm btn-outline-primary no-print">
                                    <i class="fe fe-download me-1"></i> Download
                                </a>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($lab['result_file'])):
                                    $ext = strtolower(pathinfo($lab['result_file'], PATHINFO_EXTENSION));
                                ?>
                                    <div class="file-wrap">
                                        <?php if ($ext === 'pdf'): ?>
                                            <iframe src="<?php echo htmlspecialchars($lab['result_file']); ?>"></iframe>
                                        <?php else: ?>
                                            <img src="<?php echo htmlspecialchars($lab['result_file']); ?>" alt="Lab Result">
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="no-result-box"><i class="fe fe-upload d-block mb-2" style="font-size:32px;"></i>No file uploaded yet.</div>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Complete Modal -->
    <div class="modal fade" id="completeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Complete Lab Result</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="complete-lab-result.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="lab_id" id="modal_lab_id">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Patient</label>
                            <p class="fw-semibold mb-0" id="modal_patient_name"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Test</label>
                            <p class="fw-semibold mb-0" id="modal_test_name"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Completion Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="completed_date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Result Notes</label>
                            <textarea class="form-control" name="result_notes" rows="3" placeholder="Enter findings..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Result File</label>
                            <input type="file" class="form-control" name="result_file" accept=".pdf,.jpg,.jpeg,.png">
                            <div class="form-text text-muted">PDF, JPG, PNG — Max 5MB</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fe fe-check me-1"></i> Submit & Mark Completed</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    Copyright &copy; <span id="year"></span> <a href="javascript:void(0)">IFE EMR</a>.
                    Designed with <span class="fa fa-heart text-danger"></span> by <a href="javascript:void(0)">Ifeoluwa</a>
                </div>
            </div>
        </div>
    </footer>
    <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/plugins/bootstrap/js/popper.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/p-scroll/perfect-scrollbar.js"></script>
    <script src="assets/plugins/p-scroll/pscroll.js"></script>
    <script src="assets/plugins/sidemenu/sidemenu.js"></script>
    <script src="assets/plugins/sidebar/sidebar.js"></script>
    <script src="assets/js/themeColors.js"></script>
    <script src="assets/js/sticky.js"></script>
    <script src="assets/js/custom.js"></script>
    <script src="assets/switcher/js/switcher.js"></script>
    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
        var cm = document.getElementById('completeModal');
        if (cm) {
            cm.addEventListener('show.bs.modal', function(e) {
                var t = e.relatedTarget;
                document.getElementById('modal_lab_id').value          = t.getAttribute('data-id');
                document.getElementById('modal_patient_name').textContent = t.getAttribute('data-patient');
                document.getElementById('modal_test_name').textContent    = t.getAttribute('data-test');
            });
        }
    </script>
</body>
</html>