<?php
include('session_check.php');
include('db_conn.php');
?>
<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">
    <title>Lab Results</title>

    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">

    <style>
        .status-pending {
            color: #e67e22;
            font-weight: 600;
            font-size: 13px;
        }

        .status-completed {
            background-color: #28a745;
            color: #fff;
            padding: 2px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .view-result-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #3498db;
            font-size: 12px;
            text-decoration: none;
            margin-top: 3px;
        }

        .view-result-btn:hover {
            text-decoration: underline;
        }

        .result-note {
            font-size: 11px;
            color: #888;
            margin-top: 2px;
        }

        .modal-header {
            border-bottom: 1px solid #e9ecef;
        }

        .modal-footer {
            border-top: 1px solid #e9ecef;
        }

        .form-label {
            font-weight: 500;
            font-size: 14px;
        }
    </style>
</head>

<body class="app sidebar-mini ltr light-mode">
    <?php include("menu.php"); ?>

    <div class="main-content app-content mt-0">
        <div class="side-app">
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Lab Results</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Lab Results</li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                <!-- Success/Error alerts -->
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($_GET['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($_GET['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Row -->
                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">

                                <!-- Total Count -->
                                <div class="mb-3">
                                    <strong>Total Lab Results</strong>
                                    <?php
                                    $count_sql = "SELECT COUNT(*) as total FROM labemr";
                                    $count_result = mysqli_query($conn, $count_sql);
                                    $count_row = mysqli_fetch_array($count_result);
                                    $total = $count_row['total'];
                                    ?>
                                    <span class="badge bg-danger ms-1"><?php echo $total; ?></span>
                                </div>

                                <!-- Table -->
                                <div class="table-responsive">
                                    <table class="table table-bordered text-nowrap border-bottom" id="lab-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Id</th>
                                                <th>Patient Name</th>
                                                <th>Doctor</th>
                                                <th>Department</th>
                                                <th>Test Name</th>
                                                <th>Result Type</th>
                                                <th>Expected Date</th>
                                                <th>Requested Date</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // FIX: use correct column 'date' for requested date, 'lab_name' instead of 'lab_note'
                                            $sql = "SELECT * FROM labemr ORDER BY date DESC";
                                            $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));

                                            if (mysqli_num_rows($result) > 0):
                                                $count = 1; // unused, numbering handled by DataTables
                                                while ($row = mysqli_fetch_assoc($result)):
                                            ?>
                                                    <tr>
                                                        <td class="row-num"></td>
                                                        <td>
                                                            <strong><?php echo htmlspecialchars($row['fullname']); ?></strong><br>
                                                            <small class="text-muted"><?php echo htmlspecialchars($row['uin']); ?></small>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($row['staff_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['staff_role']); ?></td>
                                                        <!-- FIX: was $row['lab_note'] — correct column is lab_name -->
                                                        <td><?php echo htmlspecialchars($row['lab_name']); ?></td>
                                                        <td><?php echo !empty($row['result_type']) ? htmlspecialchars($row['result_type']) : 'Scheduled'; ?></td>
                                                        <!-- FIX: expected_date -->
                                                        <td><?php echo (!empty($row['expected_date']) && $row['expected_date'] != '0000-00-00') ? date('jS M Y', strtotime($row['expected_date'])) : '—'; ?></td>
                                                        <!-- FIX: 'date' is the requested/order date column -->
                                                        <td><?php echo (!empty($row['date']) && $row['date'] != '0000-00-00') ? date('jS M Y', strtotime($row['date'])) : '—'; ?></td>
                                                        <td>
                                                            <?php if ($row['status'] == 'Completed'): ?>
                                                                <span class="status-completed">Completed</span><br>
                                                                <?php if (!empty($row['result_file'])): ?>
                                                                    <a href="view-lab.php?id=<?php echo $row['id']; ?>" class="view-result-btn">
                                                                        <i class="fe fe-file-text"></i> View Result
                                                                    </a>
                                                                <?php endif; ?>
                                                                <?php if (!empty($row['result_notes'])): ?>
                                                                    <div class="result-note"><?php echo htmlspecialchars($row['result_notes']); ?></div>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <span class="status-pending">Pending</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-1"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" href="view-lab.php?id=<?php echo $row['id']; ?>">
                                                                        <i class="fa fa-eye me-2"></i> View Result
                                                                    </a>
                                                                    <?php if ($row['status'] != 'Completed'): ?>
                                                                        <a class="dropdown-item" href="#"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#completeModal"
                                                                            data-id="<?php echo $row['id']; ?>"
                                                                            data-patient="<?php echo htmlspecialchars($row['fullname']); ?>"
                                                                            data-test="<?php echo htmlspecialchars($row['lab_name']); ?>">
                                                                            <i class="fa fa-check me-2"></i> Complete Result
                                                                        </a>
                                                                    <?php endif; ?>
                                                                    <a class="dropdown-item" href="edit-lab.php?id=<?php echo $row['id']; ?>">
                                                                        <i class="fa fa-edit me-2"></i> Edit Lab
                                                                    </a>
                                                                    <a class="dropdown-item text-danger" href="delete-lab.php?id=<?php echo $row['id']; ?>"
                                                                        onclick="return confirm('Are you sure you want to DELETE this lab record?')">
                                                                        <i class="fa fa-trash me-2"></i> Delete
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php
                                                endwhile;
                                            else:
                                                ?>
                                                <tr>
                                                    <td colspan="10" class="text-center text-muted py-4">No lab results found.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- End Table -->

                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Row -->

            </div>
        </div>
    </div>

    <!-- ===================== COMPLETE LAB RESULT MODAL ===================== -->
    <div class="modal fade" id="completeModal" tabindex="-1" aria-labelledby="completeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="completeModalLabel">Complete Lab Result</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="complete-lab-result.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="lab_id" id="modal_lab_id">

                        <div class="mb-3">
                            <label class="form-label text-muted">Patient</label>
                            <p class="fw-semibold mb-0" id="modal_patient_name"></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted">Test Name</label>
                            <p class="fw-semibold mb-0" id="modal_test_name"></p>
                        </div>

                        <div class="mb-3">
                            <!-- FIX: name="completed_date" to match DB column -->
                            <label class="form-label" for="completed_date">Completion Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="completed_date" name="completed_date"
                                value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="result_notes">Result Notes</label>
                            <textarea class="form-control" id="result_notes" name="result_notes" rows="3"
                                placeholder="Enter result notes or findings..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload Result File (PDF, Image)</label>
                            <input type="file" class="form-control" name="result_file" accept=".pdf,.jpg,.jpeg,.png">
                            <div class="form-text text-muted">Accepted: PDF, JPG, PNG — Max 5MB</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-check me-1"></i> Submit &amp; Mark Completed
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- ===================== END MODAL ===================== -->

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center flex-row-reverse">
                <div class="col-md-12 col-sm-12 text-center">
                    Copyright &copy; <span id="year"></span>
                    <a href="javascript:void(0)">IFE EMR</a>. Designed with
                    <span class="fa fa-heart text-danger"></span> by
                    <a href="javascript:void(0)">Ifeoluwa</a> All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/plugins/bootstrap/js/popper.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatable/js/dataTables.bootstrap5.js"></script>
    <script src="assets/plugins/p-scroll/perfect-scrollbar.js"></script>
    <script src="assets/plugins/p-scroll/pscroll.js"></script>
    <script src="assets/plugins/sidemenu/sidemenu.js"></script>
    <script src="assets/plugins/sidebar/sidebar.js"></script>
    <script src="assets/js/themeColors.js"></script>
    <script src="assets/js/sticky.js"></script>
    <script src="assets/js/custom.js"></script>
    <script src="assets/switcher/js/switcher.js"></script>

    <script>
        // Set footer year
        document.getElementById('year').textContent = new Date().getFullYear();

        // Initialize DataTable
        $(document).ready(function() {
            var table = $('#lab-table').DataTable({
                responsive: true,
                pageLength: 25,
                order: [
                    [7, 'desc']
                ],
                columnDefs: [{
                    orderable: false,
                    targets: 0
                }],
                rowCallback: function(row, data, displayIndex) {
                    $('td.row-num', row).html(displayIndex + 1);
                }
            });
        });

        // Populate modal
        var completeModal = document.getElementById('completeModal');
        completeModal.addEventListener('show.bs.modal', function(event) {
            var trigger = event.relatedTarget;
            document.getElementById('modal_lab_id').value = trigger.getAttribute('data-id');
            document.getElementById('modal_patient_name').textContent = trigger.getAttribute('data-patient');
            document.getElementById('modal_test_name').textContent = trigger.getAttribute('data-test');
        });
    </script>
</body>

</html>