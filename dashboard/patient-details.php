<?php
include('staffsession_check.php');
include('db_conn.php');
if(isset($_REQUEST['uin'])){
    // Get patient info
    $sql = "SELECT * FROM patientemr WHERE uin='$_REQUEST[uin]'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);

    // Get LATEST vitals separately using ORDER BY id DESC
    $vital_sql = "SELECT * FROM vitalemr WHERE uin='$_REQUEST[uin]' ORDER BY id DESC LIMIT 1";
    $vital_result = mysqli_query($conn, $vital_sql);
    $vital_row = mysqli_fetch_array($vital_result);
}

// PROCESS APPOINTMENT FORM - at top before any HTML output
if (isset($_POST["submit"])) {
    $uin      = mysqli_real_escape_string($conn, $_POST["uin"]);
    $sed      = mysqli_real_escape_string($conn, $_POST["sed"]);
    $fullname = mysqli_real_escape_string($conn, $_POST["fullname"]);
    $pmoc     = mysqli_real_escape_string($conn, $_POST["pmoc"]);
    $appdate  = mysqli_real_escape_string($conn, $_POST["appdate"]);
    $reason   = mysqli_real_escape_string($conn, $_POST["reason"]);
    $note     = mysqli_real_escape_string($conn, $_POST["note"]);

    $check = mysqli_query($conn, "SELECT * FROM appemr WHERE uin='$uin' AND appdate='$appdate' AND sed='$sed'");

    if (mysqli_num_rows($check) > 0) {
        $appt_error = "This appointment already exists.";
    } else {
        $sql = "INSERT INTO appemr (uin, appdate, sed, fullname, pmoc, reason, note, `status`) 
                VALUES ('$uin', '$appdate', '$sed', '$fullname', '$pmoc', '$reason', '$note', 'Upcoming')";
        if (mysqli_query($conn, $sql)) {
            $appt_success = "Dear $fullname, your appointment has been scheduled successfully.";
        } else {
            $appt_error = "Database Error: " . mysqli_error($conn);
        }
    }
}
?>
<!doctype html>
<html lang="en" dir="ltr">

<head>

    <!-- META DATA -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Sash – Bootstrap 5  Admin & Dashboard Template">
    <meta name="author" content="Spruko Technologies Private Limited">
    <meta name="keywords" content="admin,admin dashboard,admin panel,admin template,bootstrap,clean,dashboard,flat,jquery,modern,responsive,premium admin templates,responsive admin,ui,ui kit.">

    <!-- FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">

    <!-- TITLE -->
    <title>PATIENT PROFILE</title>

    <!-- BOOTSTRAP CSS -->
    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- STYLE CSS -->
     <link href="assets/css/style.css" rel="stylesheet">

	<!-- Plugins CSS -->
    <link href="assets/css/plugins.css" rel="stylesheet">

    <!--- FONT-ICONS CSS -->
    <link href="assets/css/icons.css" rel="stylesheet">

<!-- CDN version CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">

    <!-- INTERNAL Switcher css -->
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">

    <style>
/* Appointment Card */
.appointment-card {
    background: #fff;
    border-radius: 12px !important;
    box-shadow: 0 2px 10px rgba(0,0,0,0.07) !important;
    transition: box-shadow 0.2s;
}
.appointment-card:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,0.12) !important;
}

/* Status Badge */
.appt-badge {
    border-radius: 20px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    letter-spacing: 0.5px;
    padding: 6px 14px !important;
}

/* Info rows inside card */
.appt-info-row {
    display: flex;
    flex-direction: column;
    background: #f8f9fa;
    border-radius: 8px;
    padding: 8px 12px;
    margin-bottom: 8px;
}
.appt-info-row small {
    font-size: 11px;
    color: #888;
    margin-bottom: 2px;
}
.appt-info-row span {
    font-size: 13px;
    font-weight: 600;
    color: #333;
}

/* Date highlight */
.appt-date-banner {
    background: #f0f4ff;
    border-radius: 8px;
    padding: 8px 12px;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #4a6cf7;
}

/* Notes */
.appt-notes {
    background: #fffbf0;
    border-left: 3px solid #ffc107;
    border-radius: 0 8px 8px 0;
    padding: 8px 12px;
    font-size: 13px;
    color: #555;
}

/* Mark Complete Button */
.btn-mark-complete {
    border-radius: 20px !important;
    font-size: 12px !important;
    padding: 5px 14px !important;
}
</style>

<style>

.nav-item a:hover {
    background: #eef2ff !important;
    border-color: #7c93f9 !important;
    color: #4a6cf7 !important;
    text-decoration: none;
}

/* Active tab — softer blue */

.nav-item a.active,
.nav-item a[href*="<?php echo basename($_SERVER['PHP_SELF']); ?>"] {
    background: #7c93f9 !important;
    border-color: #7c93f9 !important;
    color: #fff !important;
}

</style>

</head>

<body class="app sidebar-mini ltr light-mode">

<?php
include("docmenu.php");
?>

            <!--app-content open-->
            <div class="main-content app-content mt-0">
                <div class="side-app">

                    <!-- CONTAINER -->
                    <div class="main-container container-fluid">

                        <!-- PAGE-HEADER -->
                        <div class="page-header">
                            <h1 class="page-title"><?php date_default_timezone_set("Africa/Lagos"); // Set your timezone

$hour = date("H"); // Get current hour (24-hour format)

if ($hour >= 5 && $hour < 12) {
    echo "Good Morning, $session_fullname ";
} 
elseif ($hour >= 12 && $hour < 17) {
    echo "Good Afternoon, $session_fullname";
} 
elseif ($hour >= 17 && $hour < 21) {
    echo "Good Evening, $session_fullname";
} 
else {
    echo "Good Night, $session_fullname";
    
    }
    ?></h1>

<!-- tabs start -->
<ul class="nav mb-4 d-flex align-items-center flex-wrap gap-2" style="border-bottom: 2px solid #e9ecef; padding-bottom: 16px;">
    <li class="nav-item">
        <a href="docpatprofiledetail.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Profile
        </a>
    </li>
    <li class="nav-item">
        <a href="docpat-detail-app.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Appointments
        </a>
    </li>
    <li class="nav-item">
        <a href="docpat-detail-vitalsigns.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Vitals
        </a>
    </li>
    <li class="nav-item">
        <a href="patient-details-visit-history.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Visit History
        </a>
    </li>
    <li class="nav-item">
        <a href="docpatient-details-lab-results.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Lab Results
        </a>
    </li>
    <li class="nav-item">
        <a href="docpatient-details-prescription.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Prescription
        </a>
    </li>
    <li class="nav-item">
        <a href="docpatient-details-medical-history.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Medical History
        </a>
    </li>
</ul>
<!-- tabs end -->
                            <div>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Profile</a></li>
                                    <li class="breadcrumb-item active" aria-current="page" href="my-patients.php">Go Back</li>
                                </ol>
                            </div>
                        </div>
                        <!-- PAGE-HEADER END -->

                        <!-- ROW-1 OPEN -->
                        <div class="row">
                     <div class="col-xl-4">
              
    <div class="card mb-4 mb-xl-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center pb-3 mb-3 border-bottom">
    <div class="avatar avatar-xxl me-3" style="width: 80px; height: 80px; overflow: hidden; border-radius: 50%; border: 2px solid #e0eaff; display: flex; justify-content: center; align-items: center;">
        <?php if (!empty($row['passport'])): ?>
            <img src="../dashboard/passport/<?php echo htmlspecialchars($row['passport']); ?>" 
                 alt="patient" 
                 style="width: 100%; height: 100%; object-fit: cover; object-position: center;"
                 onerror="this.src='../dashboard/passport/default.png'">
        <?php else: ?>
            <img src="../dashboard/passport/default.png" 
                 alt="No Image" 
                 style="width: 100%; height: 100%; object-fit: cover; object-position: center;">
        <?php endif; ?>
    </div>
    <div>
        <span class="badge badge-soft-primary" style="font-size: 14px; color: #000; background-color: #e0eaff; padding: 6px 10px;">
    <?php echo !empty($row['uin']) ? htmlspecialchars($row['uin']) : 'N/A'; ?>
</span>
                                    <h5 class="mb-1 mt-2"><b><?php echo $row['fullname'];?></b></h5>
                                </div>
                            </div>
                            <h5 class="mb-2"><b>Basic Information</b></h5>
                            <p class="mb-3">Added On <span class="float-end text-dark"><?php echo date('jS-M-Y', strtotime($row['date']));?></span></p>
                            <p class="mb-3">DOB <span class="float-end text-dark"><?php echo $row['dob'];?></</span></p>
                            <p class="mb-3">Gender <span class="float-end text-dark"><?php echo $row['gender'];?></</span></p>
                            <p class="mb-3">Martial Status <span class="float-end text-dark"><?php echo $row['marital'];?></</span></p>
                            <p class="mb-3">Blood Group <span class="float-end text-dark"><?php echo $row['bg'];?></</span></p>
                            <p class="mb-3">Age <span class="float-end text-dark"><?php echo $row['age'];?></</span></p>
                            <p class="mb-3">Phone Number <span class="float-end text-dark"><?php echo $row['phone'];?></</span></p>
                            <p class="mb-3">Address <span class="float-end text-dark"><?php echo $row['address'];?></</span></p>
     

                            
                            <h5 class="mb-2 mt-3 mb-2 pt-3 border-top"><b>Next Of Kin Information</b></h5>
                                                  <p class="mb-3">Next Of Kin Name <span class="float-end text-dark"><?php echo $row['nfullname'];?></span></p>
                            <p class="mb-3">Next Of Kin Phone <span class="float-end text-dark"><?php echo $row['nphone'];?></span></p>
                            <p class="mb-3"> Next Of Kin Address <span class="float-end text-dark"><?php echo $row['naddress'];?></</span></p>
                            <p class="mb-3"> Next Of Kin Relationship <span class="float-end text-dark"><?php echo $row['relationship'];?></span></p>
                        </div>
                    </div>
                </div>

                    <!-- col start -->
                <div class="col-xl-8">

                  
                                            <!-- card start -->
                    <?php
// Fix 1: Get the patient ID from the URL
$id = isset($_GET['uin']) ? mysqli_real_escape_string($conn, $_GET['uin']) : (isset($row['uin']) ? $row['uin'] : '');

if(empty($id)){
    echo "<p class='text-danger'>No patient ID provided.</p>";
    exit;
}
?>

<div class="card shadow flex-fill w-100">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h5 class="mb-0 d-inline-flex align-items-center"><b>Appointments</b></h5>
        <a href="" 
       data-bs-target="#addappointment" 
       data-bs-toggle="modal" 
       data-uin="<?php echo $row['uin']; ?>" 
       data-fullname="<?php echo htmlspecialchars($row['fullname']); ?>"
       style="background:#4a6cf7; color:#fff; border:none; border-radius:8px; padding:7px 14px; font-size:13px; font-weight:500; cursor:pointer; display:inline-flex; align-items:center; gap:6px; text-decoration:none;">
        <i class="ti ti-plus" style="font-size:14px;" aria-hidden="true"></i>
        Add Appointment
    </a>
    </div>
    <div class="card-body">
        <div class="row row-gap-3">

        <?php
        // Fix 2: Use the correct column name matching your DB (uin or patient_id)
        $app_sql = "SELECT * FROM appemr WHERE uin='$id' ORDER BY id DESC";
        $app_result = mysqli_query($conn, $app_sql);

        if(!$app_result){
            echo "<p class='text-danger'>Query Error: " . mysqli_error($conn) . "</p>";
        } elseif(mysqli_num_rows($app_result) > 0){
            while($app_row = mysqli_fetch_array($app_result)){
                $status = $app_row['status'];

                if($status == 'Completed'){
                    $badge_class = 'badge-soft-success';
                    $btn_class   = 'btn-success';
                    $icon        = 'ti-check';
                } elseif($status == 'Upcoming'){
                    $badge_class = 'badge-soft-purple';
                    $btn_class   = 'btn-secondary';
                    $icon        = 'ti-clock';
                } else {
                    $badge_class = 'badge-soft-warning';
                    $btn_class   = 'btn-warning';
                    $icon        = 'ti-alert-circle';
                }
        ?>

        <div class="col-xl-6 d-flex">
            <div class="p-3 border rounded flex-fill appointment-card">
                <div class="d-flex align-items-center justify-content-between border-bottom mb-3 pb-3">
    
    <span class="badge appt-badge px-3 py-2" style="font-size:13px; color:#fff; background-color: <?php echo ($status == 'Completed') ? '#28a745' : (($status == 'Upcoming') ? '#6f42c1' : '#ffc107'); ?>;">
        <?php echo !empty($status) ? htmlspecialchars($status) : 'Unknown'; ?>
    </span>

    <div class="d-flex align-items-center gap-2">
    <?php if(strtolower(trim($status)) == 'upcoming'){ ?>
<button class="btn btn-sm btn-success btn-mark-complete"
    data-bs-toggle="modal"
    data-bs-target="#markCompleteModal"
    data-id="<?php echo $app_row['id']; ?>"
    data-uin="<?php echo $id; ?>">
    <i class="ti ti-check me-1"></i> Mark Complete
</button>
<?php } ?>
</div>
</div>

                <!-- Date Banner -->
        <div class="appt-date-banner">
            <i class="ti ti-calendar"></i>
            <?php echo !empty($app_row['appdate']) ? date('jS M, Y', strtotime($app_row['appdate'])) : 'No date set'; ?>
        </div>

        <!-- Info rows -->
        <div class="row row-gap-2">
            <div class="col-sm-6">
                <div class="appt-info-row">
                    <small>Doctor</small>
                    <span><?php echo htmlspecialchars(isset($app_row['sed']) ? $app_row['sed'] : 'No doctor assigned'); ?></span>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="appt-info-row">
                    <small>Consultation Mode</small>
                    <span><?php echo htmlspecialchars(isset($app_row['pmoc']) ? $app_row['pmoc'] : 'Not specified'); ?></span>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="appt-info-row">
                    <small>Reason</small>
                    <span><?php echo htmlspecialchars(isset($app_row['reason']) ? $app_row['reason'] : 'No reason provided'); ?></span>
                </div>
            </div>
                                        <div class="col-sm-12">
                <div class="appt-notes">
                    <small class="d-block text-muted mb-1">Notes</small>
                    <?php echo htmlspecialchars(isset($app_row['note']) ? $app_row['note'] : ''); ?>
                </div>
            </div>
                                    </div>

            </div>
        </div>

        <?php 
            } // end while
        } else { 
        ?>
            <div class="col-12">
                <p class="text-muted text-center">No appointments found for this patient.</p>
            </div>
        <?php } ?>
                         </div>
                        </div>
                    </div>

                                 
                    <!-- card end -->

                    <!-- card start -->
                    <div class="card">
                        
                        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <h5 class="mb-0 d-inline-flex align-items-center"><b>Vital Signs</b></h5>
                        </div>
                        <div class="card-body pb-0">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2"><i class="ti ti-heart fs-16"></i></span>
                                        <div>
                                            <h6 class="fs-14 fw-semibold mb-1 text-truncate">Blood Pressure</h6>
                                            <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['bp'];?> mmHg</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="d-flex align-items-center mb-3">
                                    <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2"><i class="ti ti-droplet fs-16"></i></span>
                                    <div>
                                        <h6 class="fs-14 fw-semibold mb-1 text-truncate">Blood Glucose</h6>
                                        <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['bgt'];?> mg/dL</p>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="d-flex align-items-center mb-3">
                                    <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2"><i class="ti ti-lungs fs-16"></i></span>
                                    <div>
                                        <h6 class="fs-14 fw-semibold mb-1">SPO2</h6>
                                        <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['spo2'];?> %</p>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="d-flex align-items-center mb-3">
                                    <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2"><i class="ti ti-temperature fs-16"></i></span>
                                    <div>
                                        <h6 class="fs-14 fw-semibold mb-1 text-truncate">Temperature</h6>
                                        <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['temperature'];?> °C</p>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="d-flex align-items-center mb-3">
                                    <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2"><i class="ti ti-lungs fs-16"></i></span>
                                    <div>
                                        <h6 class="fs-14 fw-semibold mb-1 text-truncate">Respiratory Rate</h6>
                                        <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['respiratory'];?> rpm</p>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="d-flex align-items-center mb-3">
                                    <span class="avatar rounded bg-scale text-dark flex-shrink-0 me-2"><i class="ti ti-scale fs-16"></i></span>
                                    <div>
                                        <h6 class="fs-14 fw-semibold mb-1 text-truncate">Weight</h6>
                                        <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['weight'];?> kg</p>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="d-flex align-items-center mb-3">
                                    <span class="avatar rounded bg-ruler text-dark flex-shrink-0 me-2"><i class="ti ti-arrows-vertical fs-16"></i></span>
                                    <div>
                                        <h6 class="fs-14 fw-semibold mb-1 text-truncate">Height</h6>
                                        <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['height'];?> cm</p>
                                    </div>
                                    </div>
                                </div>
                                <!-- PULSE -->
<div class="col-sm-4">
    <div class="d-flex align-items-center mb-3">
        <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2">
            <i class="ti ti-activity fs-16"></i>
        </span>
        <div>
            <h6 class="fs-14 fw-semibold mb-1 text-truncate">Pulse</h6>
            <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['pulse']; ?> bpm</p>
        </div>
    </div>
</div>

<!-- BMI -->
<div class="col-sm-4">
    <div class="d-flex align-items-center mb-3">
        <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2">
            <i class="ti ti-man fs-16"></i>
        </span>
        <div>
            <h6 class="fs-14 fw-semibold mb-1 text-truncate">BMI</h6>
            <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['bmi']; ?> kg/m²</p>
        </div>
    </div>
</div>

<!-- BSA -->
<div class="col-sm-4">
    <div class="d-flex align-items-center mb-3">
        <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2">
            <i class="ti ti-ruler-measure fs-16"></i>
        </span>
        <div>
            <h6 class="fs-14 fw-semibold mb-1 text-truncate">BSA</h6>
            <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['bsa']; ?> m²</p>
        </div>
    </div>
</div>
                              
                            </div>
                        </div>
                    </div>
                    <!-- card end -->

                    <!-- card start -->
                    <!-- card end -->

                </div>
                <!-- col end -->
                </div>
                            <!-- COL-END -->
                        </div>
                        <!-- ROW-1 CLOSED -->

                    </div>
                    <!-- CONTAINER CLOSED -->

                </div>
            </div>
            <!--app-content closed-->
        </div>

        <!-- Sidebar-right -->
        <div class="sidebar sidebar-right sidebar-animate">
            <div class="panel panel-primary card mb-0 shadow-none border-0">
                <div class="tab-menu-heading border-0 d-flex p-3">
                    <div class="card-title mb-0"><i class="fe fe-bell me-2"></i><span
                            class=" pulse"></span>Notifications</div>
                    <div class="card-options ms-auto">
                        <a href="javascript:void(0);" class="sidebar-icon text-end float-end me-3 mb-1"
                            data-bs-toggle="sidebar-right" data-target=".sidebar-right"><i
                                class="fe fe-x text-white"></i></a>
                    </div>
                </div>
                <div class="panel-body tabs-menu-body latest-tasks p-0 border-0">
                    <div class="tabs-menu border-bottom">
                        <!-- Tabs -->
                        <ul class="nav panel-tabs">
                            <li class=""><a href="#sidebar-side1" class="active" data-bs-toggle="tab"><i
                                        class="fe fe-settings me-1"></i>Feeds</a></li>
                            <li><a href="#sidebar-side2" data-bs-toggle="tab"><i class="fe fe-message-circle me-1"></i> Chat</a></li>
                            <li><a href="#sidebar-side3" data-bs-toggle="tab"><i class="fe fe-anchor me-1"></i>Timeline</a></li>
                        </ul>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane active" id="sidebar-side1">
                            <div class="p-3 fw-semibold ps-5">Feeds</div>
                            <div class="card-body pt-2">
                                <div class="browser-stats">
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span class="feeds avatar-circle brround bg-primary-transparent"><i
                                                    class="fe fe-user text-primary"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">New user registered</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                    <a href="javascript:void(0)"><i class="fe fe-x"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-secondary brround bg-secondary-transparent"><i
                                                    class="fe fe-shopping-cart text-secondary"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">New order delivered</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                    <a href="javascript:void(0)"><i class="fe fe-x"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-danger brround bg-danger-transparent"><i
                                                    class="fe fe-bell text-danger"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">You have pending tasks</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                    <a href="javascript:void(0)"><i class="fe fe-x"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                   
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-pink brround bg-pink-transparent"><i
                                                    class="fe fe-database text-pink"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">Server #1 overloaded</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                    <a href="javascript:void(0)"><i class="fe fe-x"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 fw-semibold ps-5">Settings</div>
                            <div class="card-body pt-2">
                                <div class="browser-stats">
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span class="feeds avatar-circle brround bg-primary-transparent"><i
                                                    class="fe fe-settings text-primary"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">General Settings</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-secondary brround bg-secondary-transparent"><i
                                                    class="fe fe-map-pin text-secondary"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">Map Settings</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-danger brround bg-danger-transparent"><i
                                                    class="fe fe-headphones text-danger"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">Support Settings</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-warning brround bg-warning-transparent"><i
                                                    class="fe fe-credit-card text-warning"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">Payment Settings</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-pink brround bg-pink-transparent"><i
                                                    class="fe fe-bell text-pink"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">Notification Settings</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <!--/Sidebar-right-->

        <!-- ADD APPOINTMENT MODAL -->
    <div class="modal fade" id="addappointment">
        <div class="modal-dialog" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Add Appointment</h6>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">

                    <!-- Show success or error messages -->
                    <?php if (isset($appt_error)): ?>
                        <div class="alert alert-danger"><?php echo $appt_error; ?></div>
                    <?php endif; ?>
                    <?php if (isset($appt_success)): ?>
                        <div class="alert alert-success"><?php echo $appt_success; ?></div>
                    <?php endif; ?>

                    <form method="POST" id="appointmentForm">
                        <input type="hidden" name="uin" id="modal-uin" value="">

                        <div class="form-row">
                            <div class="col-xl-6 mb-3">
                                <label class="form-label float-start">Patient Name</label>
                                <input type="text" class="form-control" id="modal-fullname" name="fullname" readonly>
                            </div>

                            <div class="col-xl-6 mb-3">
    <label class="form-label float-start">Select Doctor</label>
    <select name="sed" class="form-control" required>
        <option disabled selected value="">Select Doctor</option>
        <?php
        $role = "doctor";
        $status = "VERIFIED";
        $doc_sql = "SELECT id, fullname FROM staffemr WHERE role = ? AND status = ?";
        $stmt = mysqli_prepare($conn, $doc_sql);
        mysqli_stmt_bind_param($stmt, "ss", $role, $status);
        mysqli_stmt_execute($stmt);
        $doc_result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($doc_result) > 0) {
            while ($doc = mysqli_fetch_array($doc_result)) {
                echo "<option value='" . htmlspecialchars($doc['fullname']) . "'>" . htmlspecialchars($doc['fullname']) . "</option>";
            }
        } else {
            echo "<option disabled>No doctors available</option>";
        }
        ?>
    </select>
</div>

                            <div class="col-xl-6 mb-3">
                                <label class="form-label float-start">Preferred Mode of Consultation</label>
                                <select name="pmoc" class="form-control" required>
                                    <option disabled selected value="">Select</option>
                                    <option value="In-Person">In-Person</option>
                                    <option value="Video">Video</option>
                                    <option value="Phone">Phone</option>
                                </select>
                            </div>

                            <div class="col-xl-6 mb-3">
                                <label class="form-label float-start">Date</label>
                                <input type="date" class="form-control" name="appdate" required>
                            </div>

                            <div class="col-xl-12 mb-3">
                                <label class="form-label float-start">Reason</label>
                                <input type="text" class="form-control" name="reason" required>
                            </div>

                            <div class="col-xl-12 mb-3">
                                <label class="form-label float-start">Quick Note</label>
                                <textarea rows="4" class="form-control" name="note" placeholder="Additional Information"></textarea>
                            </div>
                        </div>

                        <div class="col-xl-6 mb-3">
                            <button class="btn btn-success btn-block" name="submit" type="submit">Add Appointment</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <!-- END APPOINTMENT MODAL -->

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
    </div>

    <!-- MARK COMPLETE MODAL -->
<div class="modal fade" id="markCompleteModal">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title"><i class="ti ti-check me-2"></i>Mark Appointment as Completed</h6>
                <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <span class="avatar avatar-xl rounded-circle bg-success-transparent">
                        <i class="ti ti-check fs-30 text-success"></i>
                    </span>
                </div>
                <h5 class="mb-2">Confirm Completion</h5>
                <p class="text-muted mb-0">Are you sure you want to mark this appointment as <strong>Completed</strong>? This action cannot be undone.</p>
            </div>
            <div class="modal-footer d-flex justify-content-center gap-2">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="ti ti-x me-1"></i> Cancel
                </button>
                <a href="#" id="confirmComplete" class="btn btn-success">
                    <i class="ti ti-check me-1"></i> Yes, Mark Complete
                </a>
            </div>
        </div>
    </div>
</div>
<!-- END MARK COMPLETE MODAL -->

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
// Populate confirm modal with appointment id and uin
document.getElementById('markCompleteModal').addEventListener('show.bs.modal', function(event){
    var button = event.relatedTarget;
    var id  = button.getAttribute('data-id');
    var uin = button.getAttribute('data-uin');

    // Set the confirm button href dynamically
    document.getElementById('confirmComplete').setAttribute('href', 
        'update-appointment-status.php?id=' + id + '&uin=' + uin + '&status=Completed'
    );
});
</script>

<script>
        // Populate modal fields when opened
        document.getElementById('addappointment').addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            if (!button) return;
            var uin = button.getAttribute('data-uin');
            var fullname = button.getAttribute('data-fullname');
            document.getElementById('modal-uin').value = uin;
            document.getElementById('modal-fullname').value = fullname;
        });

        // Re-open modal and show message if form was just submitted
        <?php if (isset($appt_error)): ?>
        window.addEventListener('load', function () {
            var myModal = new bootstrap.Modal(document.getElementById('addappointment'));
            myModal.show();
        });
        <?php endif; ?>

        <?php if (isset($appt_success)): ?>
        window.addEventListener('load', function () {
            var myModal = new bootstrap.Modal(document.getElementById('addappointment'));
            myModal.show();
            setTimeout(function () {
                window.location.href = 'my-appointments.php';
            }, 2500);
        });
        <?php endif; ?>

        // Set current year in footer
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>

</body>

</html>