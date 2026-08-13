<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);

include('staffsession_check.php');
include('db_conn.php');

$id = isset($_GET['uin']) ? $_GET['uin'] : '';
$sql = "SELECT * FROM patientemr WHERE uin='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
echo "ID: " . $id . " | Rows: " . mysqli_num_rows($result);

$sql2 = "SELECT * FROM vitalemr WHERE uin='$id'";
$result2 = mysqli_query($conn, $sql2);
$vital_row = mysqli_fetch_array($result2);
echo "ID: " . $id . " | Rows: " . mysqli_num_rows($result2);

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
    <title>PATIENT DETAILS</title>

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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.07) !important;
            transition: box-shadow 0.2s;
        }

        .appointment-card:hover {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12) !important;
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
    include("recepmenu.php");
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
                                            } elseif ($hour >= 12 && $hour < 17) {
                                                echo "Good Afternoon, $session_fullname";
                                            } elseif ($hour >= 17 && $hour < 21) {
                                                echo "Good Evening, $session_fullname";
                                            } else {
                                                echo "Good Night, $session_fullname";
                                            }
                                            ?></h1>

                    <!-- tabs start -->
                    <ul class="nav mb-4 d-flex align-items-center flex-wrap gap-2" style="border-bottom: 2px solid #e9ecef; padding-bottom: 16px;">
                        <li class="nav-item">
                            <a href="recepprofiledetail.php?uin=<?php echo $row['uin']; ?>"
                                class="nav-link fw-semibold active"
                                style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
                                Profile
                            </a>
                        </li>
                        <li class="nav-item">
        <a href="receppat-detail-app.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Appointments
        </a>
    </li>
    <li class="nav-item">
        <a href="receppat-detail-vitalsigns.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Vitals
        </a>
    </li>
    <li class="nav-item">
        <a href="receppatient-details-visit-history.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Visit History
        </a>
    </li>
    <li class="nav-item">
        <a href="receppatient-details-lab-results.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Lab Results
        </a>
    </li>
    <li class="nav-item">
        <a href="receppatient-details-prescription.php?uin=<?php echo $row['uin'];?>" 
           class="nav-link fw-semibold active" 
           style="border: 1.5px solid #dee2e6; border-radius: 8px; color: #333; padding: 8px 18px; background: #fff;">
            Prescription
        </a>
    </li>
    <li class="nav-item">
        <a href="receppatient-details-medical-history.php?uin=<?php echo $row['uin'];?>" 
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
                            <li class="breadcrumb-item active"></li><a href="recepdash.php">Home</a></li>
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
                                        <h5 class="mb-1 mt-2"><b><?php echo $row['fullname']; ?></b></h5>
                                    </div>
                                </div>
                                <h5 class="mb-2"><b>Basic Information</b></h5>
                                <p class="mb-3">Added On <span class="float-end text-dark"><?php echo date('jS-M-Y', strtotime($row['date'])); ?></span></p>
                                <p class="mb-3">DOB <span class="float-end text-dark"><?php echo $row['dob']; ?></< /span>
                                </p>
                                <p class="mb-3">Gender <span class="float-end text-dark"><?php echo $row['gender']; ?></< /span>
                                </p>
                                <p class="mb-3">Martial Status <span class="float-end text-dark"><?php echo $row['marital']; ?></< /span>
                                </p>
                                <p class="mb-3">Blood Group <span class="float-end text-dark"><?php echo $row['bg']; ?></< /span>
                                </p>
                                <p class="mb-3">Age <span class="float-end text-dark"><?php echo $row['age']; ?></< /span>
                                </p>
                                <p class="mb-3">Phone Number <span class="float-end text-dark"><?php echo $row['phone']; ?></< /span>
                                </p>
                                <p class="mb-3">Address <span class="float-end text-dark"><?php echo $row['address']; ?></< /span>
                                </p>



                                <h5 class="mb-2 mt-3 mb-2 pt-3 border-top"><b>Next Of Kin Information</b></h5>
                                <p class="mb-3">Next Of Kin Name <span class="float-end text-dark"><?php echo $row['nfullname']; ?></span></p>
                                <p class="mb-3">Next Of Kin Phone <span class="float-end text-dark"><?php echo $row['nphone']; ?></span></p>
                                <p class="mb-3"> Next Of Kin Address <span class="float-end text-dark"><?php echo $row['naddress']; ?></< /span>
                                </p>
                                <p class="mb-3"> Next Of Kin Relationship <span class="float-end text-dark"><?php echo $row['relationship']; ?></span></p>
                            </div>
                        </div>
                    </div>

                    <!-- col start -->
                    <div class="col-xl-8">


                        <!-- card start -->

                        <div class="card shadow flex-fill w-100">
                            <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <h5 class="mb-0 d-inline-flex align-items-center"><b>Appointments</b></h5>
                                <a href="receppat-detail-app.php?uin=<?php echo $id; ?>" class="btn btn-sm btn-white flex-shrink-0">View All</a>
                            </div>
                            <div class="card-body">
                                <div class="row row-gap-3">

                                    <?php
                                    // Fix 2: Use the correct column name matching your DB (uin or patient_id)
                                    $app_sql = "SELECT * FROM appemr WHERE uin='$id' ORDER BY id DESC";
                                    $app_result = mysqli_query($conn, $app_sql);

                                    if (!$app_result) {
                                        echo "<p class='text-danger'>Query Error: " . mysqli_error($conn) . "</p>";
                                    } elseif (mysqli_num_rows($app_result) > 0) {
                                        while ($app_row = mysqli_fetch_array($app_result)) {
                                            $status = $app_row['status'];

                                            $status = $app_row['status'];
                                    
                                    if($status == 'Completed'){
                                        $badge_class = 'bg-success';
                                        $btn_class   = 'btn-primary';
                                        $icon        = 'ti-check';
                                    } else {
                                        $badge_class = 'bg-purple';
                                        $btn_class   = 'btn-secondary';
                                        $icon        = 'ti-clock';
                                    }
                                    ?>

                                            <div class="col-xl-6 d-flex">
                                                <div class="p-3 border rounded flex-fill appointment-card">
                                                    <div class="d-flex align-items-center justify-content-between border-bottom mb-3 pb-3">

                                                        <span class="badge appt-badge px-3 py-2" style="font-size:13px; color:#fff; background-color: <?php echo ($status == 'Completed') ? '#28a745' : (($status == 'Upcoming') ? '#6f42c1' : '#ffc107'); ?>;">
                                                            <?php echo !empty($status) ? htmlspecialchars($status) : 'Unknown'; ?>
                                                        </span>
                                                    </div>

                                                    <!-- Date Banner -->
                                                    <div class="appt-date-banner">
                                                        <i class="ti ti-calendar"></i>
                                                        <?php echo date('jS M, Y', strtotime($app_row['appdate'])); ?>
                                                    </div>

                                                    <!-- Info rows -->
                                                    <div class="row row-gap-2">
                                                        <div class="col-sm-6">
                                                            <div class="appt-info-row">
                                                                <small>Doctor</small>
                                                                <span><?php echo htmlspecialchars($app_row['sed']); ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="appt-info-row">
                                                                <small>Consultation Mode</small>
                                                                <span><?php echo htmlspecialchars($app_row['pmoc']); ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="appt-info-row">
                                                                <small>Reason</small>
                                                                <span><?php echo htmlspecialchars($app_row['reason']); ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="appt-notes">
                                                                <small class="d-block text-muted mb-1">Notes</small>
                                                                <?php echo htmlspecialchars($app_row['note']); ?>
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
                                <h5 class="mb-0 d-inline-flex align-items-center"><b>Vital Signs</b><a href="receppatient-details-vital-signs.php?uin=<?php echo $id;?>" class="btn btn-sm btn-white flex-shrink-0">View All</a></h5>
                            </div>
                            <div class="card-body pb-0">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="d-flex align-items-center mb-3">
                                            <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2"><i class="ti ti-heart fs-16"></i></span>
                                            <div>
                                                <h6 class="fs-14 fw-semibold mb-1 text-truncate">Blood Pressure</h6>
                                                <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['bp']; ?> mmHg</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="d-flex align-items-center mb-3">
                                            <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2"><i class="ti ti-droplet fs-16"></i></span>
                                            <div>
                                                <h6 class="fs-14 fw-semibold mb-1 text-truncate">Blood Glucose</h6>
                                                <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['bgt']; ?> mg/dL</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="d-flex align-items-center mb-3">
                                            <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2"><i class="ti ti-lungs fs-16"></i></span>
                                            <div>
                                                <h6 class="fs-14 fw-semibold mb-1">SPO2</h6>
                                                <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['spo2']; ?> %</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="d-flex align-items-center mb-3">
                                            <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2"><i class="ti ti-temperature fs-16"></i></span>
                                            <div>
                                                <h6 class="fs-14 fw-semibold mb-1 text-truncate">Temperature</h6>
                                                <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['temperature']; ?> °C</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="d-flex align-items-center mb-3">
                                            <span class="avatar rounded bg-light text-dark flex-shrink-0 me-2"><i class="ti ti-lungs fs-16"></i></span>
                                            <div>
                                                <h6 class="fs-14 fw-semibold mb-1 text-truncate">Respiratory Rate</h6>
                                                <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['respiratory']; ?> rpm</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="d-flex align-items-center mb-3">
                                            <span class="avatar rounded bg-scale text-dark flex-shrink-0 me-2"><i class="ti ti-scale fs-16"></i></span>
                                            <div>
                                                <h6 class="fs-14 fw-semibold mb-1 text-truncate">Weight</h6>
                                                <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['weight']; ?> kg</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="d-flex align-items-center mb-3">
                                            <span class="avatar rounded bg-ruler text-dark flex-shrink-0 me-2"><i class="ti ti-arrows-vertical fs-16"></i></span>
                                            <div>
                                                <h6 class="fs-14 fw-semibold mb-1 text-truncate">Height</h6>
                                                <p class="mb-0 fs-13 d-inline-flex align-items-center text-truncate"><?php echo $vital_row['height']; ?> cm</p>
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
                    <div class="card mb-0">
                        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <h5 class="fw-bold mb-0 d-inline-flex align-items-center">Visit History</h5>
                            <a href="receppatient-details-visit-history.php?uin=<?php echo $id;?>" class="btn btn-sm btn-outline-light flex-shrink-0">View All</a>
                        </div>
                        <div class="card-body pb-0">
                          <div class="row row-gap-3">

<?php
$visit_sql = "SELECT * FROM prescriptionemr WHERE uin='$id' ORDER BY id DESC";
$visit_result = mysqli_query($conn, $visit_sql);

if(mysqli_num_rows($visit_result) > 0){

    while($visit_row = mysqli_fetch_array($visit_result)){

        $doctor_name = $visit_row['doctor'];

        // fetch doctor info
        $doctor_sql = "SELECT * FROM staffemr WHERE fullname='$doctor_name'";
        $doctor_result = mysqli_query($conn, $doctor_sql);
        $doctor_row = mysqli_fetch_array($doctor_result);
?>

<div class="col-xl-6">
    <div class="card">
        <div class="card-body">

            <div class="d-flex align-items-center mb-3">

                <a href="" class="avatar flex-shrink-0">

                    <img src="passport/<?php echo $doctor_row['passport']; ?>" 
                         class="rounded" 
                         alt="doctor">

                </a>

                <div class="ms-2">
                    <div>
                        <h6 class="fw-semibold fs-14 text-truncate mb-1">
                            <a href="">
                                <?php echo $visit_row['doctor']; ?>
                            </a>
                        </h6>

                        <p class="fs-13 mb-0">
                            <?php echo $visit_row['department']; ?>
                        </p>
                    </div>
                </div>

            </div>

            <div class="row mb-3 row-gap-2">

                <div class="col-sm-7">
                    <h6 class="fw-semibold mb-1 fs-14">Visited On</h6>

                    <p class="fs-13 mb-0 text-truncate">
                        <?php echo $visit_row['date']; ?>
                    </p>
                </div>

                <div class="col-sm-5">
                    <h6 class="fw-semibold mb-1 fs-14">Follow Up</h6>

                    <p class="fs-13 mb-0">
                        <?php echo $visit_row['follow_up']; ?>
                    </p>
                </div>

            </div>

            <div class="p-3 bg-light rounded">

                <h6 class="fw-semibold mb-1 fs-14">Notes</h6>

                <p class="fs-13 mb-0">
                    <?php echo $visit_row['advice']; ?>
                </p>

            </div>

        </div>
    </div>
</div>

<?php
    }
}else{
    echo "<p>No visit history found.</p>";
}
?>

</div>
                        </div>
                    </div>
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
                                            class="feeds avatar-circle avatar-circle-warning brround bg-warning-transparent"><i
                                                class="fe fe-gitlab text-warning"></i></span>
                                    </div>
                                    <div class="col-sm-10 ps-sm-0">
                                        <div class="d-flex align-items-end justify-content-between ms-2">
                                            <h6 class="">New version arrived</h6>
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
                                <div class="row">
                                    <div class="col-sm-2 mb-sm-0 mb-3">
                                        <span
                                            class="feeds avatar-circle avatar-circle-info brround bg-info-transparent"><i
                                                class="fe fe-check-circle text-info"></i></span>
                                    </div>
                                    <div class="col-sm-10 ps-sm-0">
                                        <div class="d-flex align-items-end justify-content-between ms-2">
                                            <h6 class="">New project launched</h6>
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
                    <div class="tab-pane" id="sidebar-side2">
                        <div class="list-group list-group-flush">
                            <div class="pt-3 fw-semibold ps-5">Today</div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/2.jpg"></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Addie Minstra</div>
                                        <p class="mb-0 fs-12 text-muted"> Hey! there I' am available.... </p>
                                    </a>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/11.jpg"><span
                                            class="avatar-status bg-success"></span></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Rose Bush</div>
                                        <p class="mb-0 fs-12 text-muted"> Okay...I will be waiting for you </p>
                                    </a>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/10.jpg"></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Claude Strophobia</div>
                                        <p class="mb-0 fs-12 text-muted"> Hi we can explain our new project......
                                        </p>
                                    </a>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/13.jpg"></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Eileen Dover</div>
                                        <p class="mb-0 fs-12 text-muted"> New product Launching... </p>
                                    </a>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/12.jpg"><span
                                            class="avatar-status bg-success"></span></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Willie Findit</div>
                                        <p class="mb-0 fs-12 text-muted"> Okay...I will be waiting for you </p>
                                    </a>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/15.jpg"></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Manny Jah</div>
                                        <p class="mb-0 fs-12 text-muted"> Hi we can explain our new project......
                                        </p>
                                    </a>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/4.jpg"></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Cherry Blossom</div>
                                        <p class="mb-0 fs-12 text-muted"> Hey! there I' am available....</p>
                                    </a>
                                </div>
                            </div>
                            <div class="pt-3 fw-semibold ps-5">Yesterday</div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/7.jpg"><span
                                            class="avatar-status bg-success"></span></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Simon Sais</div>
                                        <p class="mb-0 fs-12 text-muted">Schedule Realease...... </p>
                                    </a>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/9.jpg"></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Laura Biding</div>
                                        <p class="mb-0 fs-12 text-muted"> Hi we can explain our new project......
                                        </p>
                                    </a>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/2.jpg"><span
                                            class="avatar-status bg-success"></span></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Addie Minstra</div>
                                        <p class="mb-0 fs-12 text-muted">Contact me for details....</p>
                                    </a>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/9.jpg"></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Ivan Notheridiya</div>
                                        <p class="mb-0 fs-12 text-muted"> Hi we can explain our new project......
                                        </p>
                                    </a>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/14.jpg"></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Dulcie Veeta</div>
                                        <p class="mb-0 fs-12 text-muted"> Okay...I will be waiting for you </p>
                                    </a>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/11.jpg"></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Florinda Carasco</div>
                                        <p class="mb-0 fs-12 text-muted">New product Launching...</p>
                                    </a>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="me-2">
                                    <span class="avatar avatar-md brround cover-image"
                                        data-bs-image-src="assets/images/users/4.jpg"><span
                                            class="avatar-status bg-success"></span></span>
                                </div>
                                <div class="">
                                    <a href="chat.html">
                                        <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                            data-target="#chatmodel">Cherry Blossom</div>
                                        <p class="mb-0 fs-12 text-muted">cherryblossom@gmail.com</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="sidebar-side3">
                        <ul class="task-list timeline-task">
                            <li class="d-sm-flex mt-4">
                                <div>
                                    <i class="task-icon1"></i>
                                    <h6 class="fw-semibold">Task Finished<span
                                            class="text-muted fs-11 mx-2 fw-normal">09 July 2021</span></h6>
                                    <p class="text-muted fs-12">Adam Berry finished task on<a href="javascript:void(0)"
                                            class="fw-semibold"> Project Management</a></p>
                                </div>
                                <div class="ms-auto d-md-flex me-3">
                                    <a href="javascript:void(0)" class="text-muted me-2"><span class="fe fe-edit"></span></a>
                                    <a href="javascript:void(0)" class="text-muted"><span class="fe fe-trash-2"></span></a>
                                </div>
                            </li>
                            <li class="d-sm-flex">
                                <div>
                                    <i class="task-icon1"></i>
                                    <h6 class="fw-semibold">New Comment<span
                                            class="text-muted fs-11 mx-2 fw-normal">05 July 2021</span></h6>
                                    <p class="text-muted fs-12">Victoria commented on Project <a href="javascript:void(0)"
                                            class="fw-semibold"> AngularJS Template</a></p>
                                </div>
                                <div class="ms-auto d-md-flex me-3">
                                    <a href="javascript:void(0)" class="text-muted me-2"><span class="fe fe-edit"></span></a>
                                    <a href="javascript:void(0)" class="text-muted"><span class="fe fe-trash-2"></span></a>
                                </div>
                            </li>
                            <li class="d-sm-flex">
                                <div>
                                    <i class="task-icon1"></i>
                                    <h6 class="fw-semibold">New Comment<span
                                            class="text-muted fs-11 mx-2 fw-normal">25 June 2021</span></h6>
                                    <p class="text-muted fs-12">Victoria commented on Project <a href="javascript:void(0)"
                                            class="fw-semibold"> AngularJS Template</a></p>
                                </div>
                                <div class="ms-auto d-md-flex me-3">
                                    <a href="javascript:void(0)" class="text-muted me-2"><span class="fe fe-edit"></span></a>
                                    <a href="javascript:void(0)" class="text-muted"><span class="fe fe-trash-2"></span></a>
                                </div>
                            </li>
                            <li class="d-sm-flex">
                                <div>
                                    <i class="task-icon1"></i>
                                    <h6 class="fw-semibold">Task Overdue<span
                                            class="text-muted fs-11 mx-2 fw-normal">14 June 2021</span></h6>
                                    <p class="text-muted mb-0 fs-12">Petey Cruiser finished task <a href="javascript:void(0)"
                                            class="fw-semibold"> Integrated management</a></p>
                                </div>
                                <div class="ms-auto d-md-flex me-3">
                                    <a href="javascript:void(0)" class="text-muted me-2"><span class="fe fe-edit"></span></a>
                                    <a href="javascript:void(0)" class="text-muted"><span class="fe fe-trash-2"></span></a>
                                </div>
                            </li>
                            <li class="d-sm-flex">
                                <div>
                                    <i class="task-icon1"></i>
                                    <h6 class="fw-semibold">Task Overdue<span
                                            class="text-muted fs-11 mx-2 fw-normal">29 June 2021</span></h6>
                                    <p class="text-muted mb-0 fs-12">Petey Cruiser finished task <a href="javascript:void(0)"
                                            class="fw-semibold"> Integrated management</a></p>
                                </div>
                                <div class="ms-auto d-md-flex me-3">
                                    <a href="javascript:void(0)" class="text-muted me-2"><span class="fe fe-edit"></span></a>
                                    <a href="javascript:void(0)" class="text-muted"><span class="fe fe-trash-2"></span></a>
                                </div>
                            </li>
                            <li class="d-sm-flex">
                                <div>
                                    <i class="task-icon1"></i>
                                    <h6 class="fw-semibold">Task Finished<span
                                            class="text-muted fs-11 mx-2 fw-normal">09 July 2021</span></h6>
                                    <p class="text-muted fs-12">Adam Berry finished task on<a href="javascript:void(0)"
                                            class="fw-semibold"> Project Management</a></p>
                                </div>
                                <div class="ms-auto d-md-flex me-3">
                                    <a href="javascript:void(0)" class="text-muted me-2"><span class="fe fe-edit"></span></a>
                                    <a href="javascript:void(0)" class="text-muted"><span class="fe fe-trash-2"></span></a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/Sidebar-right-->

    <!-- Country-selector modal-->
    <div class="modal fade" id="country-selector">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content country-select-modal">
                <div class="modal-header">
                    <h6 class="modal-title">Choose Country</h6><button aria-label="Close" class="btn-close"
                        data-bs-dismiss="modal" type="button"><span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                    <ul class="row p-3">
                        <li class="col-lg-6 mb-2">
                            <a href="javascript:void(0)" class="btn btn-country btn-lg btn-block active">
                                <span class="country-selector"><img alt="" src="assets/images/flags-img/us_flag.jpg"
                                        class="me-3 language"></span>USA
                            </a>
                        </li>
                        <li class="col-lg-6 mb-2">
                            <a href="javascript:void(0)" class="btn btn-country btn-lg btn-block">
                                <span class="country-selector"><img alt=""
                                        src="assets/images/flags-img/italy_flag.jpg"
                                        class="me-3 language"></span>Italy
                            </a>
                        </li>
                        <li class="col-lg-6 mb-2">
                            <a href="javascript:void(0)" class="btn btn-country btn-lg btn-block">
                                <span class="country-selector"><img alt=""
                                        src="assets/images/flags-img/spain_flag.jpg"
                                        class="me-3 language"></span>Spain
                            </a>
                        </li>
                        <li class="col-lg-6 mb-2">
                            <a href="javascript:void(0)" class="btn btn-country btn-lg btn-block">
                                <span class="country-selector"><img alt=""
                                        src="assets/images/flags-img/india_flag.jpg"
                                        class="me-3 language"></span>India
                            </a>
                        </li>
                        <li class="col-lg-6 mb-2">
                            <a href="javascript:void(0)" class="btn btn-country btn-lg btn-block">
                                <span class="country-selector"><img alt=""
                                        src="assets/images/flags-img/french_flag.jpg"
                                        class="me-3 language"></span>French
                            </a>
                        </li>
                        <li class="col-lg-6 mb-2">
                            <a href="javascript:void(0)" class="btn btn-country btn-lg btn-block">
                                <span class="country-selector"><img alt=""
                                        src="assets/images/flags-img/russia_flag.jpg"
                                        class="me-3 language"></span>Russia
                            </a>
                        </li>
                        <li class="col-lg-6 mb-2">
                            <a href="javascript:void(0)" class="btn btn-country btn-lg btn-block">
                                <span class="country-selector"><img alt=""
                                        src="assets/images/flags-img/germany_flag.jpg"
                                        class="me-3 language"></span>Germany
                            </a>
                        </li>
                        <li class="col-lg-6 mb-2">
                            <a href="javascript:void(0)" class="btn btn-country btn-lg btn-block">
                                <span class="country-selector"><img alt=""
                                        src="assets/images/flags-img/argentina.jpg"
                                        class="me-3 language"></span>Argentina
                            </a>
                        </li>
                        <li class="col-lg-6 mb-2">
                            <a href="javascript:void(0)" class="btn btn-country btn-lg btn-block">
                                <span class="country-selector"><img alt="" src="assets/images/flags-img/malaysia.jpg"
                                        class="me-3 language"></span>Malaysia
                            </a>
                        </li>
                        <li class="col-lg-6 mb-2">
                            <a href="javascript:void(0)" class="btn btn-country btn-lg btn-block">
                                <span class="country-selector"><img alt="" src="assets/images/flags-img/turkey.jpg"
                                        class="me-3 language"></span>Turkey
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Country-selector modal-->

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
        document.getElementById('markCompleteModal').addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var uin = button.getAttribute('data-uin');

            // Set the confirm button href dynamically
            document.getElementById('confirmComplete').setAttribute('href',
                'update-appointment-status.php?id=' + id + '&uin=' + uin + '&status=Completed'
            );
        });
    </script>

</body>

</html>