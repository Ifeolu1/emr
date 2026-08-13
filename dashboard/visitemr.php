<?php
include('session_check.php');
include('db_conn.php');

$session_fullname = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : '';
$session_role     = isset($_SESSION['role']) ? $_SESSION['role'] : '';

// PROCESS ADD VISIT
if(isset($_POST['add_submit'])){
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

    $sql = "INSERT INTO visitemr (visit_id, uin, fullname, doctor, department, `date`, reason, `status`)
            VALUES ('$visit_id', '$uin', '$fullname', '$doctor', '$department', '$date', '$reason', '$status')";

    $result = mysqli_query($conn, $sql);
    if($result){
        echo "<script>alert('Visit added successfully. Status: Pending.'); location.href='visitemr.php'</script>";
        exit;
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// PROCESS EDIT VISIT
if(isset($_POST['edit_submit'])){
    $visit_db_id = mysqli_real_escape_string($conn, $_POST['visit_db_id']);
    $doctor      = mysqli_real_escape_string($conn, $_POST['doctor']);
    $department  = mysqli_real_escape_string($conn, $_POST['department']);
    $date        = mysqli_real_escape_string($conn, $_POST['date']);
    $reason      = mysqli_real_escape_string($conn, $_POST['reason']);

    $sql = "UPDATE visitemr SET doctor='$doctor', department='$department', `date`='$date', reason='$reason' WHERE id='$visit_db_id'";
    $result = mysqli_query($conn, $sql);
    if($result){
        echo "<script>alert('Visit updated successfully.'); location.href='visitemr.php'</script>";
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
    <title>Visit Page</title>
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

.badge-soft-warning { background: #ff9800 !important; color: #fff !important; }
.badge-soft-success { background: #16a34a !important; color: #fff !important; }
.badge-soft-info    { background: #0284c7 !important; color: #fff !important; }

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
#visits-table tbody tr:hover { background: #f9fafb; }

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

<?php include("menu.php"); ?>

    <div class="main-content app-content mt-0">
        <div class="side-app">
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Visits</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Visits</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <a href="index.php" style="color:#077CC0">Go Back</a>
                            </li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                <!-- TODAY VISITS ROW — shown first -->
                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <h3 class="card-title mb-0">Today Visits
                                    <span class="badge bg-danger ms-2"><?php
                                        $today_date = date('Y-m-d');
                                        $tc = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS t FROM visitemr WHERE `date`='$today_date'"));
                                        echo $tc['t'];
                                    ?></span>
                                </h3>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#add_visit">
                                    <i class="fe fe-plus me-1"></i> Add Visit
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="row row-gap-3">
                                <?php
                                $today_sql    = "SELECT * FROM visitemr WHERE `date`='$today_date' ORDER BY id DESC";
                                $today_result = mysqli_query($conn, $today_sql);
                                if(mysqli_num_rows($today_result) > 0){
                                    while($tv = mysqli_fetch_array($today_result)){
                                        $dp2 = mysqli_query($conn, "SELECT * FROM staffemr WHERE fullname='" . mysqli_real_escape_string($conn, $tv['doctor']) . "'");
                                        $dr2 = mysqli_fetch_array($dp2);
                                        $pp2 = mysqli_query($conn, "SELECT * FROM patientemr WHERE uin='" . mysqli_real_escape_string($conn, $tv['uin']) . "'");
                                        $pr2 = mysqli_fetch_array($pp2);
                                        $st  = $tv['status'];
                                        $sc  = $st=='Completed' ? 'badge-soft-success' : ($st=='Inprogress' ? 'badge-soft-info' : 'badge-soft-warning');
                                        $status_color = $st=='Completed' ? '#16a34a' : ($st=='Inprogress' ? '#0284c7' : '#f97316');
                                        $patient_img  = ($pr2 && !empty($pr2['passport'])) ? 'passport/' . htmlspecialchars($pr2['passport']) : 'assets/images/brand/favicon1.png';
                                        $doctor_img   = ($dr2 && !empty($dr2['passport']))  ? 'passport/' . htmlspecialchars($dr2['passport'])  : 'assets/images/brand/favicon1.png';
                                ?>
                                <div class="col-xl-4 col-md-6">
                                    <div class="card mb-0 border visit-card">
 
                                        <!-- Status colour strip -->
                                        <div style="height:4px;background:<?php echo $status_color; ?>;"></div>
 
                                        <div class="card-body p-3">
 
                                            <!-- Patient row -->
                                            <div class="d-flex align-items-center justify-content-between mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="visit-avatar">
                                                        <img src="<?php echo $patient_img; ?>"
                                                             alt="patient"
                                                             onerror="this.src='assets/images/brand/favicon1.png'">
                                                    </div>
                                                    <div>
                                                        <a href="patprofiledetail.php?uin=<?php echo $tv['uin']; ?>"
                                                           class="fw-semibold text-dark mb-0"
                                                           style="font-size:14px;text-decoration:none;line-height:1.3;display:block;">
                                                            <?php echo htmlspecialchars($tv['fullname']); ?>
                                                        </a>
                                                        <p class="mb-0 text-muted" style="font-size:11px;"><?php echo htmlspecialchars($tv['uin']); ?></p>
                                                    </div>
                                                </div>
                                                <span class="badge <?php echo $sc; ?>"><?php echo $st; ?></span>
                                            </div>
 
                                            <!-- Doctor + Department -->
                                            <div class="d-flex justify-content-between align-items-start pb-2 mb-2"
                                                 style="border-bottom:1px solid #f0f0f0;">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="doctor-avatar">
                                                        <img src="<?php echo $doctor_img; ?>"
                                                             alt="doctor"
                                                             onerror="this.src='assets/images/brand/favicon1.png'">
                                                    </div>
                                                    <div>
                                                        <p class="meta-label">Doctor</p>
                                                        <p class="meta-value"><?php echo htmlspecialchars($tv['doctor']); ?></p>
                                                    </div>
                                                </div>
                                                <div class="text-end">
                                                    <p class="meta-label">Department</p>
                                                    <p class="meta-value"><?php echo htmlspecialchars($tv['department']); ?></p>
                                                </div>
                                            </div>
 
                                            <!-- Reason + Action button -->
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div>
                                                    <p class="meta-label">Reason</p>
                                                    <p class="meta-value" style="color:#4b5563;">
                                                        <?php echo htmlspecialchars($tv['reason'] ?: 'N/A'); ?>
                                                    </p>
                                                </div>
                                                <?php if($st == 'Pending'){ ?>
                                                <a href="start-visits.php?id=<?php echo $tv['id']; ?>"
                                                   class="btn btn-sm btn-primary px-3"
                                                   style="border-radius:20px;"
                                                   onclick="return confirm('Start this visit?')">
                                                    <i class="fa fa-play me-1"></i> Start Visit
                                                </a>
                                                <?php } elseif($st == 'Inprogress'){ ?>
                                                <a href="start-visits.php?id=<?php echo $tv['id']; ?>"
                                                   class="btn btn-sm btn-warning px-3"
                                                   style="border-radius:20px;">
                                                    <i class="fa fa-play me-1"></i> Continue
                                                </a>
                                                <?php } else { ?>
                                                <span class="badge badge-soft-success px-3 py-2" style="border-radius:20px;">&#10003; Done</span>
                                                <?php } ?>
                                            </div>
 
                                        </div>
                                    </div>
                                </div>
                                <?php
                                    }
                                } else {
                                    echo '<div class="col-12"><p class="text-muted text-center py-3">No visits scheduled for today.</p></div>';
                                }
                                ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END TODAY VISITS ROW -->

                <!-- TOTAL VISITS ROW -->
                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <h3 class="card-title mb-0">Total Visits</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">

                                    <form method="GET" action="visitemr.php" class="mb-3">
                                        <div class="input-group">
                                            <input type="text" name="search" class="form-control"
                                                placeholder="Search by patient, doctor, department or visit ID..."
                                                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                            <button class="btn btn-primary" type="submit"><i class="ti ti-search"></i></button>
                                            <?php if(isset($_GET['search']) && $_GET['search'] != ''){ ?>
                                            <a href="visitemr.php" class="btn btn-outline-secondary">Clear</a>
                                            <?php } ?>
                                        </div>
                                    </form>

                                    <!-- Export buttons: always visible, no DataTables dependency -->
                                    <div class="mb-2 d-flex gap-1 flex-wrap">
                                        <button onclick="exportVisitsCSV()" class="btn btn-sm btn-success"><i class="fa fa-file-csv me-1"></i> CSV</button>
                                        <button onclick="exportVisitsExcel()" class="btn btn-sm btn-success"><i class="fa fa-file-excel me-1"></i> Excel</button>
                                        <button onclick="exportVisitsPDF()" class="btn btn-sm btn-danger"><i class="fa fa-file-pdf me-1"></i> PDF</button>
                                        <button onclick="window.print()" class="btn btn-sm btn-secondary"><i class="fa fa-print me-1"></i> Print</button>
                                    </div>

                                    <table id="visits-table" class="table table-bordered text-nowrap border-bottom">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">VISIT ID</th>
                                                <th class="border-bottom-0">PATIENT NAME</th>
                                                <th class="border-bottom-0">DEPARTMENT</th>
                                                <th class="border-bottom-0">DOCTOR NAME</th>
                                                <th class="border-bottom-0">VISIT DATE</th>
                                                <th class="border-bottom-0">STATUS</th>
                                                <th class="border-bottom-0">ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                                        $where  = $search
                                            ? "WHERE fullname LIKE '%$search%' OR visit_id LIKE '%$search%' OR doctor LIKE '%$search%' OR department LIKE '%$search%'"
                                            : '';

                                        $visit_sql    = "SELECT * FROM visitemr $where ORDER BY id DESC";
                                        $visit_result = mysqli_query($conn, $visit_sql);

                                        if(mysqli_num_rows($visit_result) > 0){
                                            $count = 1;
                                            while($vr = mysqli_fetch_array($visit_result)){

                                                $pp = mysqli_query($conn, "SELECT * FROM patientemr WHERE uin='" . mysqli_real_escape_string($conn, $vr['uin']) . "'");
                                                $pr = mysqli_fetch_array($pp);

                                                $dp = mysqli_query($conn, "SELECT * FROM staffemr WHERE fullname='" . mysqli_real_escape_string($conn, $vr['doctor']) . "'");
                                                $dr = mysqli_fetch_array($dp);

                                                $s  = $vr['status'];
                                                $bc = $s=='Completed' ? 'badge-soft-success' : ($s=='Inprogress' ? 'badge-soft-info' : 'badge-soft-warning');
                                        ?>
                                        <tr>
                                            <td><?php echo $count++; ?></td>
                                            <td><span><?php echo htmlspecialchars($vr['visit_id']); ?></span></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="patprofiledetail.php?uin=<?php echo $vr['uin']; ?>" class="avatar avatar-xs me-2">
                                                        <img src="passport/<?php echo $pr ? htmlspecialchars($pr['passport']) : ''; ?>"
                                                            alt="patient" class="rounded" style="width:32px;height:32px;object-fit:cover;border-radius:50%;">
                                                    </a>
                                                    <h6 class="fs-14 mb-0 fw-medium">
                                                        <a href="patprofiledetail.php?uin=<?php echo $vr['uin']; ?>"><?php echo htmlspecialchars($vr['fullname']); ?></a>
                                                    </h6>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($vr['department']); ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if($dr){ ?>
                                                    <a href="vas.php?uin=<?php echo $dr['uin']; ?>" class="avatar avatar-xs me-2">
                                                        <img src="passport/<?php echo htmlspecialchars($dr['passport']); ?>"
                                                            alt="doctor" class="rounded" style="width:32px;height:32px;object-fit:cover;border-radius:50%;">
                                                    </a>
                                                    <?php } ?>
                                                    <h6 class="fs-14 mb-0 fw-medium"><?php echo htmlspecialchars($vr['doctor']); ?></h6>
                                                </div>
                                            </td>
                                            <td><?php echo date('jS-M-Y', strtotime($vr['date'])); ?></td>
                                            <td><span class="badge <?php echo $bc; ?>"><?php echo $s; ?></span></td>
                                            <td>
                                                <div class="dropdown">
                                                                <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                                                                    <i class="fe fe-calendar me-2"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
        <?php if($s == 'Pending'){ ?>
        <a href="start-visits.php?id=<?php echo $vr['id']; ?>"
            class="dropdown-item"
            onclick="return confirm('Start this visit?')">
            <i class="fa fa-play me-1"></i> Start
        </a>
        <?php } elseif($s == 'Inprogress'){ ?>
        <a href="start-visits.php?id=<?php echo $vr['id']; ?>" class="dropdown-item">
            <i class="fa fa-play me-1"></i> Continue
        </a>
        <?php } ?>

        <a href="#" class="dropdown-item edit-visit-btn"
            data-bs-toggle="modal"
            data-bs-target="#edit_visit"
            data-visit-id="<?php echo $vr['id']; ?>"
            data-fullname="<?php echo htmlspecialchars($vr['fullname']); ?>"
            data-doctor="<?php echo htmlspecialchars($vr['doctor']); ?>"
            data-department="<?php echo htmlspecialchars($vr['department']); ?>"
            data-date="<?php echo $vr['date']; ?>"
            data-reason="<?php echo htmlspecialchars($vr['reason']); ?>">
            <i class="fa fa-edit me-1"></i> Edit
        </a>     

        <a href="deletevisit.php?id=<?php echo $vr['id']; ?>"
            class="dropdown-item"
            onclick="return confirm('Are you sure to DELETE this Visit?')">
            <i class="fa fa-trash me-1"></i> Delete
        </a>
    </div>
</td>
                                        </tr>
                                        <?php
                                            }
                                        } else {
                                            // FIX 4: colspan corrected from 7 to 8 to match 8 table columns
                                            echo '<tr><td colspan="8" class="text-center text-muted py-3">No visits found.</td></tr>';
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END TOTAL VISITS ROW -->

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

<!-- ===================== ADD VISIT MODAL ===================== -->
<div id="add_visit" class="modal fade">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="text-dark modal-title fw-bold">Add New Visit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="visitemr.php" method="post">
                <input type="hidden" name="uin" id="add_uin">
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="mb-3 position-relative">
                                <label class="form-label">Search Patient <span class="text-danger ms-1">*</span></label>
                                <input type="text" id="patient_search_input" class="form-control"
                                    placeholder="Type patient name or ID..." autocomplete="off">
                                <input type="hidden" name="fullname" id="add_fullname">
                                <div id="patient_search_results" class="list-group shadow"
                                    style="position:absolute;z-index:9999;width:100%;display:none;max-height:200px;overflow-y:auto;"></div>
                            </div>
                        </div>
                        <div class="col-xl-6 mb-3">
    <label class="form-label float-start">Select Department <span class="text-danger ms-1">*</span></label>
    <select name="department" id="add_department" class="form-control" required>
        <option disabled selected value="">Select Department</option>
        <?php
        $dept_sql = "SELECT DISTINCT `role` FROM staffemr ORDER BY `role` ASC";
        $dept_result = mysqli_query($conn, $dept_sql);
        while($dept = mysqli_fetch_assoc($dept_result)){
            echo '<option value="' . htmlspecialchars($dept['role']) . '">' . htmlspecialchars($dept['role']) . '</option>';
        }
        ?>
    </select>
</div>

<div class="col-xl-6 mb-3">
    <label class="form-label float-start">Select Doctor <span class="text-danger ms-1">*</span></label>
    <select name="doctor" id="add_doctor" class="form-control" required>
        <option disabled selected value="">Select Doctor</option>
    </select>
</div>
                        <div class="col-xl-6">
                            <div class="mb-3">
                                <label class="form-label">Date of Visit <span class="text-danger ms-1">*</span></label>
                                <input type="date" class="form-control" name="date" required>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="mb-3">
                                <label class="form-label">Reason</label>
                                <input class="form-control" type="text" name="reason" placeholder="Reason for visit">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex align-items-center gap-1">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_submit" class="btn btn-primary"
                        onclick="return confirm('Add this visit?')">Add Visit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===================== EDIT VISIT MODAL ===================== -->
<div id="edit_visit" class="modal fade">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="text-dark modal-title fw-bold">Edit Visit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="visitemr.php" method="post">
                <input type="hidden" name="visit_db_id" id="edit_visit_id">
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Patient Name</label>
                                <input type="text" class="form-control" id="edit_fullname" readonly>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Select Department</label>
                                <!-- FIX 5: Query corrected — was selecting 'specializa' but echoing 'role'. Now uses `role` consistently -->
                                <select class="form-control" name="department" id="edit_department">
                                    <option value="">Select</option>
                                    <?php
                                    $dept_sql2    = "SELECT DISTINCT `role` FROM staffemr ORDER BY `role` ASC";
                                    $dept_result2 = mysqli_query($conn, $dept_sql2);
                                    while($d2 = mysqli_fetch_assoc($dept_result2)){
                                        echo '<option value="' . htmlspecialchars($d2['role']) . '">' . htmlspecialchars($d2['role']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Select Doctor</label>
                                <select class="form-control" name="doctor" id="edit_doctor">
                                    <option value="">Select Department First</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Date of Visit</label>
                                <input type="date" class="form-control" name="date" id="edit_date">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Reason</label>
                                <input class="form-control" type="text" name="reason" id="edit_reason">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex align-items-center gap-1">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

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
    // PATIENT LIVE 
    $(document).on('keyup', '#patient_search_input', function(){
        var query = $(this).val();
        if(query.length < 2){ $('#patient_search_results').hide(); return; }
        $.ajax({
            url: 'search-patients.php',
            type: 'POST',
            data: { query: query },
            success: function(response){
                $('#patient_search_results').html(response).show();
            }
        });
    });

    $(document).on('click', '.patient-result-item', function(){
        $('#add_uin').val($(this).data('uin'));
        $('#add_fullname').val($(this).data('fullname'));
        $('#patient_search_input').val($(this).data('fullname'));
        $('#patient_search_results').hide();
    });

    $(document).on('click', function(e){
        if(!$(e.target).closest('#patient_search_input, #patient_search_results').length){
            $('#patient_search_results').hide();
        }
    });

    // LOAD DOCTORS BY DEPARTMENT (Add Visit modal)
$('#add_department').on('change', function () {
    const department = $(this).val();
    const doctorDropdown = $('#add_doctor');
    doctorDropdown.html('<option disabled selected value="">Select Doctor</option>');
    if (department) {
        $.ajax({
            url: 'get_doctors_by_dept.php',
            type: 'POST',
            data: { department: department },
            success: function (response) {
                doctorDropdown.html(response);
            },
            error: function () {
                alert('Failed to load doctors. Please try again.');
            }
        });
    }
});

// LOAD DOCTORS BY DEPARTMENT (Edit Visit modal)
$('#edit_department').on('change', function () {
    const department = $(this).val();
    const doctorDropdown = $('#edit_doctor');
    const currentDoctor = $('#edit_doctor').data('current');

    doctorDropdown.html('<option value="">Loading...</option>');

    if (department) {
        $.ajax({
            url: 'get_doctors_by_dept.php',
            type: 'POST',
            data: { department: department },
            success: function (response) {
                doctorDropdown.html(response);
                // Only set the current doctor if this was triggered by the edit button (not manual change)
                if (currentDoctor) {
                    doctorDropdown.val(currentDoctor);
                    $('#edit_doctor').data('current', ''); // clear after use
                }
            },
            error: function () {
                alert('Failed to load doctors.');
            }
        });
    } else {
        doctorDropdown.html('<option value="">Select Department First</option>');
    }
});

// POPULATE EDIT MODAL
$(document).on('click', '.edit-visit-btn', function(e){
    var dept     = $(this).data('department');
    var doctor   = $(this).data('doctor');
    var visitId  = $(this).data('visit-id');
    var fullname = $(this).data('fullname');
    var date     = $(this).data('date');
    var reason   = $(this).data('reason');

    $('#edit_visit_id').val(visitId);
    $('#edit_fullname').val(fullname);
    $('#edit_date').val(date);
    $('#edit_reason').val(reason);

    // Store current doctor so the change listener can select it after loading
    $('#edit_doctor').data('current', doctor);

    // Trigger department change — this loads doctors AND selects the right one
    $('#edit_department').val(dept).trigger('change');
});

    // Set footer year
    document.getElementById('year').textContent = new Date().getFullYear();
    </script>

    <!-- SheetJS for Excel export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <!-- DATATABLE WITH EXPORT BUTTONS -->
    <script>
    $(window).on('load', function(){
        if($.fn.DataTable.isDataTable('#visits-table')){
            $('#visits-table').DataTable().destroy();
        }
        $('#visits-table').DataTable({
            dom: "<'row'<'col-sm-12'tr>>" +
                 "<'row mt-2'<'col-sm-5'i><'col-sm-7'p>>",
            pageLength: 10,
            language: {
                search: '',
                searchPlaceholder: 'Filter table...'
            }
        });
    });

    // ── Export helpers using SheetJS + pdfmake ──────────────────────────────

    function getVisitsData(){
        var rows = [];
        var headers = ['ID','Visit ID','Patient Name','Department','Doctor Name','Visit Date','Status'];
        rows.push(headers);
        $('#visits-table tbody tr').each(function(){
            var cols = [];
            $(this).find('td').each(function(i){
                if(i < 7) cols.push($(this).text().trim());
            });
            if(cols.length) rows.push(cols);
        });
        return rows;
    }

    function exportVisitsCSV(){
        var data  = getVisitsData();
        var csv   = data.map(function(r){ return r.map(function(c){ return '"'+c.replace(/"/g,'""')+'"'; }).join(','); }).join('\n');
        var blob  = new Blob([csv], {type:'text/csv'});
        var a     = document.createElement('a');
        a.href    = URL.createObjectURL(blob);
        a.download = 'Visits.csv';
        a.click();
    }

    function exportVisitsExcel(){
        if(typeof XLSX === 'undefined'){ alert('Excel library not loaded.'); return; }
        var data = getVisitsData();
        var ws   = XLSX.utils.aoa_to_sheet(data);
        var wb   = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, 'Visits');
        XLSX.writeFile(wb, 'Visits.xlsx');
    }

    function exportVisitsPDF(){
        if(typeof pdfMake === 'undefined'){ alert('PDF library not loaded.'); return; }
        var data  = getVisitsData();
        var body  = data.map(function(r){ return r.map(function(c){ return {text:c, fontSize:8}; }); });
        body[0]   = data[0].map(function(c){ return {text:c, bold:true, fontSize:8, fillColor:'#077CC0', color:'#fff'}; });
        pdfMake.createPdf({
            pageOrientation: 'landscape',
            content: [{table:{headerRows:1, widths:Array(7).fill('*'), body:body}}],
            pageMargins:[10,15,10,15]
        }).download('Visits.pdf');
    }
    </script>
</body>
</html>