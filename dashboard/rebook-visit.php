<?php
include('staffsession_check.php');
include('db_conn.php');

$session_fullname = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : '';
$session_role     = isset($_SESSION['role']) ? $_SESSION['role'] : '';

// Pre-fill from URL if coming from search/patient page
$pre_uin  = isset($_GET['uin'])  ? htmlspecialchars($_GET['uin'])  : '';
$pre_name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : '';

// PROCESS ADD VISIT
if (isset($_POST['add_submit'])) {
    $date       = mysqli_real_escape_string($conn, $_POST['date']);
    $fullname   = mysqli_real_escape_string($conn, $_POST['fullname']);
    $uin        = mysqli_real_escape_string($conn, $_POST['uin']);
    $doctor     = mysqli_real_escape_string($conn, $_POST['doctor']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $reason     = mysqli_real_escape_string($conn, $_POST['reason']);
    $status     = 'Pending';

    $rand     = rand(1000, 9999);
    $today    = date("dmy");
    $visit_id = "VS" . $rand . $today;

    $sql = "INSERT INTO visitemr (visit_id, uin, booked_by, fullname, doctor, department, `date`, reason, `status`)
            VALUES ('$visit_id', '$uin', '$session_fullname', '$fullname', '$doctor', '$department', '$date', '$reason', '$status')";

    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "<script>alert('Visit added successfully for $fullname. Visit ID: $visit_id'); location.href='rebook-visit.php?success=1'</script>";
        exit;
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">
    <title>Book Visit</title>
    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">

    <style>
        /* Table header */
        #visits-table thead th {
            font-size: 13px !important;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6b7280;
            padding: 11px 14px;
        }

        /* Table body cells */
        #visits-table tbody td {
            padding: 12px 14px;
            vertical-align: middle;
            font-size: 14px !important;
        }

        /* Patient & Doctor name */
        #visits-table h6.fs-14 {
            font-size: 14px !important;
        }

        /* Status badges */
        .badge-soft-warning,
        .badge-soft-success,
        .badge-soft-info {
            font-size: 15px !important;
            padding: 7px 20px !important;
            border-radius: 25px !important;
            font-weight: 700 !important;
            letter-spacing: .02em !important;
            display: inline-block !important;
        }

        .badge-soft-warning {
            background: #ff9800 !important;
            color: #fff !important;
        }

        .badge-soft-success {
            background: #16a34a !important;
            color: #fff !important;
        }

        .badge-soft-info {
            background: #0284c7 !important;
            color: #fff !important;
        }

        /* Department & date text */
        #visits-table tbody td:nth-child(4),
        #visits-table tbody td:nth-child(6) {
            font-size: 14px !important;
            color: #374151;
        }

        /* Table rows */
        #visits-table thead th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6b7280;
            padding: 10px 12px;
        }

        #visits-table tbody td {
            padding: 10px 12px;
            vertical-align: middle;
        }

        #visits-table tbody tr:hover {
            background: #f9fafb;
        }

        /* Avatar fix */
        .avatar {
            display: inline-flex !important;
            width: 30px !important;
            height: 30px !important;
            border-radius: 50% !important;
            overflow: hidden !important;
            flex-shrink: 0 !important;
        }

        .avatar img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            border-radius: 50% !important;
            display: block !important;
        }

        /* ── Today Visits card avatars ── */
        .visit-avatar,
        .doctor-avatar {
            width: 36px !important;
            height: 36px !important;
            min-width: 36px !important;
            border-radius: 50% !important;
            overflow: hidden !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-shrink: 0 !important;
        }

        .visit-avatar img,
        .doctor-avatar img {
            width: 36px !important;
            height: 36px !important;
            min-width: 36px !important;
            object-fit: cover !important;
            border-radius: 50% !important;
            display: block !important;
        }
    </style>
</head>

<body class="app sidebar-mini ltr light-mode">

    <?php include("recepmenu.php"); ?>

    <div class="main-content app-content mt-0">
        <div class="side-app">
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Book Visit</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Book Visit</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <a href="recepdash.php" style="color:#077CC0">Go Back</a>
                            </li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                 <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="ti ti-circle-check me-2"></i>Visit booked successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
                <!-- TODAY VISITS ROW — shown first -->
                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <h3 class="card-title mb-0">New Visit
                                </h3>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="uin" id="visit_uin" value="<?php echo $pre_uin; ?>">
                                    <div class="row g-3">

                                        <!-- Search Patient -->
                                        <div class="col-lg-6">
                                            <label class="form-label fw-semibold">Search Patient <span class="text-danger">*</span></label>
                                            <div class="position-relative">
                                                <input type="text" id="patient_search" class="form-control"
                                                    placeholder="Type patient name or UIN..."
                                                    value="<?php echo $pre_name; ?>"
                                                    autocomplete="off">
                                                <input type="hidden" name="fullname" id="visit_fullname" value="<?php echo $pre_name; ?>">
                                                <div id="patient_results"
                                                    class="list-group shadow"
                                                    style="position:absolute;z-index:9999;width:100%;display:none;max-height:200px;overflow-y:auto;">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Select Department -->
                                        <div class="col-lg-6">
                                            <label class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                                            <select name="department" id="add_department" class="form-select select" required>
                                                <option value="">Select Department</option>
                                                <?php
                                                $depts = mysqli_query(
                                                    $conn,
                                                    "SELECT DISTINCT `role` FROM staffemr ORDER BY role ASC"
                                                );
                                                while ($d = mysqli_fetch_assoc($depts)) {
                                                    echo '<option value="' . htmlspecialchars($d['role']) . '">'
                                                        . htmlspecialchars($d['role']) . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <!-- Select Doctor -->
                                        <div class="col-lg-6">
                                            <label class="form-label fw-semibold">Doctor <span class="text-danger">*</span></label>
                                            <select name="doctor" id="add_doctor" class="form-select select" required>
                                                <option value="">Select Department First</option>
                                            </select>
                                        </div>

                                        <!-- Date -->
                                        <div class="col-lg-6">
                                            <label class="form-label fw-semibold">Visit Date <span class="text-danger">*</span></label>
                                            <input type="date" name="date" class="form-control"
                                                value="<?php echo date('Y-m-d'); ?>" required>
                                        </div>

                                        <!-- Reason -->
                                        <div class="col-lg-12">
                                            <label class="form-label fw-semibold">Reason for Visit</label>
                                            <input type="text" name="reason" class="form-control"
                                                placeholder="e.g. Fever, Headache, Routine checkup">
                                        </div>

                                        <div class="col-12 d-flex justify-content-end gap-2">
                                            <a href="recepodash.php" class="btn btn-white">Cancel</a>
                                            <button type="submit" name="add_submit" class="btn btn-primary"
                                                onclick="return confirm('Book this visit?')">
                                                <i class="ti ti-calendar me-1"></i>Book Visit
                                            </button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center flex-row-reverse">
                <div class="col-md-12 col-sm-12 text-center">
                    Copyright &copy; <span id="year"></span>
                    <a href="javascript:void(0)">IFE EMR</a>.
                    Designed with <span class="fa fa-heart text-danger"></span> by
                    <a href="javascript:void(0)">Ifeoluwa</a>. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    <!-- BACK-TO-TOP -->
    <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

    <!-- JQUERY JS -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/plugins/bootstrap/js/popper.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/input-mask/jquery.mask.min.js"></script>
    <script src="assets/plugins/bootstrap5-typehead/autocomplete.js"></script>
    <script src="assets/js/typehead.js"></script>
    <script src="assets/plugins/select2/select2.full.min.js"></script>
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
    <!-- table-data.js intentionally removed — DataTable init is at page bottom -->
    <script src="assets/plugins/p-scroll/perfect-scrollbar.js"></script>
    <script src="assets/plugins/p-scroll/pscroll.js"></script>
    <script src="assets/plugins/p-scroll/pscroll-1.js"></script>
    <script src="assets/plugins/sidemenu/sidemenu.js"></script>
    <script src="assets/plugins/sidebar/sidebar.js"></script>
    <script src="assets/js/themeColors.js"></script>
    <script src="assets/js/sticky.js"></script>
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/custom-swicher.js"></script>
    <script src="assets/switcher/js/switcher.js"></script>

    <script>
        // Live patient search
        $(document).on('keyup', '#patient_search', function() {
            var query = $(this).val();
            if (query.length < 2) {
                $('#patient_results').hide();
                return;
            }
            $.ajax({
                url: 'search-patients.php',
                type: 'POST',
                data: {
                    query: query
                },
                success: function(response) {
                    $('#patient_results').html(response).show();
                }
            });
        });

        $(document).on('click', '.patient-result-item', function() {
            $('#visit_uin').val($(this).data('uin'));
            $('#visit_fullname').val($(this).data('fullname'));
            $('#patient_search').val($(this).data('fullname'));
            $('#patient_results').hide();
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('#patient_search, #patient_results').length)
                $('#patient_results').hide()
        });

        // LOAD DOCTORS BY DEPARTMENT (Add Visit modal)
        $('#add_department').on('change', function() {
            const department = $(this).val();
            const doctorDropdown = $('#add_doctor');
            doctorDropdown.html('<option disabled selected value="">Select Doctor</option>');
            if (department) {
                $.ajax({
                    url: 'get_doctors_by_dept.php',
                    type: 'POST',
                    data: {
                        department: department
                    },
                    success: function(response) {
                        doctorDropdown.html(response);
                    },
                    error: function() {
                        alert('Failed to load doctors. Please try again.');
                    }
                });
            }
        });
    </script>
</body>

</html>