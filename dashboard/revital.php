<?php
include("staffsession_check.php");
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
    <meta name="keywords"
        content="admin,admin dashboard,admin panel,admin template,bootstrap,clean,dashboard,flat,jquery,modern,responsive,premium admin templates,responsive admin,ui,ui kit.">

    <!-- FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">

    <!-- TITLE -->
    <title>Vitals</title>

    <!-- BOOTSTRAP CSS -->
    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- STYLE CSS -->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- Plugins CSS -->
    <link href="assets/css/plugins.css" rel="stylesheet">

    <!--- FONT-ICONS CSS -->
    <link href="assets/css/icons.css" rel="stylesheet">

    <!-- INTERNAL Switcher css -->
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">

</head>

<body class="app sidebar-mini ltr light-mode">

    <?php
    include('recepmenu.php');
    ?>

    <!--app-content open-->
    <div class="main-content app-content mt-0">
        <div class="side-app">

            <!-- CONTAINER -->
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Vitals</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Forms</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Vitals</li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                <!-- ROW OPEN -->
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                            </div>
                        </div>

                        <div class="card">
    <div class="card-header">
        <h3 class="card-title">Vitals</h3>
    </div>
    <div class="card-body">
        <form class="needs-validation" method="post" enctype="multipart/form-data" novalidate>
                                    <?php
                                    include("db_conn.php");
                                    error_reporting(E_ALL);
                                    $date = date("Y-m-d");
                                    $today = date("dmy");
                                    $year = date("Y");
                                    $ID = isset($_REQUEST["uin"]) ? mysqli_real_escape_string($conn, $_REQUEST["uin"]) : '';
                                    $fullname = '';
if ($ID != '') {
    $patient = mysqli_query($conn, "SELECT fullname FROM patientemr WHERE uin='$ID'");
    $patientrow = mysqli_fetch_assoc($patient);
    $fullname = $patientrow["fullname"] ?? '';
}

                                    if (isset($_REQUEST["submit"])) {
                                        $temperature = mysqli_real_escape_string($conn, $_REQUEST["temperature"]);
                                        $pulse = mysqli_real_escape_string($conn, $_REQUEST["pulse"]);
                                        $respiratory = mysqli_real_escape_string($conn, $_REQUEST["respiratory"]);
                                        $spo2 = mysqli_real_escape_string($conn, $_REQUEST["spo2"]);
                                        $weight = mysqli_real_escape_string($conn, $_REQUEST["weight"]);
                                        $height = mysqli_real_escape_string($conn, $_REQUEST["height"]);
                                        $bmi = mysqli_real_escape_string($conn, $_REQUEST["bmi"]);
                                        $bsa = mysqli_real_escape_string($conn, $_REQUEST["bsa"]);
                                        $bp = mysqli_real_escape_string($conn, $_REQUEST["bp"]);
                                        $bgt = mysqli_real_escape_string($conn, $_REQUEST["bgt"]);
                                        $ID = mysqli_real_escape_string($conn, $_REQUEST["uin"]);
                                        
                                        $staff_name = mysqli_real_escape_string($conn, $_REQUEST["staff_name"]);
                                        $staff_role = mysqli_real_escape_string($conn, $_REQUEST["staff_role"]);
                                        $_SESSION["fullname"] = $fullname;
 
                                            // if(move_uploaded_file($_FILES["passport"]['tmp_name'], $target)>0){

                                            //SMS API//

                                            //   $email = "ifeoluwaakingbasote@gmail.com";
                                            //   $password = "Hometown2002";
                                            //   $message = "Dear $fullname, your registration on Oxy platform was Successful";
                                            //   $sender_name = "Oxy";
                                            //   $recipients = $phone;
                                            //   $forcednd = "1";

                                            //   $data = array("email" => $email, "password" => $password,"message"=>$message, "sender_name"=>$sender_name,"recipients"=>$recipients,"forcednd"=>$forcednd);
                                            //   $data_string = json_encode($data);
                                            //   $ch = curl_init('https://api.bulksmslive.com/v2/app/sms');
                                            //   curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
                                            //   curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
                                            //   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                            //   curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Content-Length: ' . strlen($data_string)));
                                            //   $result = curl_exec($ch);
                                            //   $res_array = json_decode($result);
                                            //   print_r($res_array);

                                            $sql = "INSERT INTO vitalemr (uin, `date`, staff_name, staff_role, fullname, temperature, pulse, respiratory, spo2, height, `weight`, bmi, bsa, bp, bgt) VALUES ('$ID', '$date', '$staff_name', '$staff_role', '$fullname', '$temperature', '$pulse', '$respiratory', '$spo2', '$height', '$weight', '$bmi', '$bsa', '$bp', '$bgt')";

                                            $result= mysqli_query($conn, $sql);

                                            if ($result) {
                                               
                                                echo "<script>alert('Dear $fullname, VITALS TAKEN SUCCESSFULLY.');
             window.location.href='retoday-patients.php';</script>";
                                            }
                                    }
                                    
                                    ?>
        <div class="form-row">
            <input type="hidden" name="uin" value="<?php echo $ID; ?>">
            <!-- FULLNAME -->
                                        <div class="col-xl-6 mb-3">
                                            <label for="first_field" class="form-label float-start">Fullname</label>
                                            <input type="text" class="form-control" id=""
                                                value="<?php echo $fullname; ?>" name="fullname" readonly>
                                        </div>
                                        
            <!-- DOCNAME -->
                                        <div class="col-xl-6 mb-3">
                                            <label for="first_field" class="form-label float-start">Staff Name</label>
                                            <input type="text" class="form-control" id=""
                                                value="<?php echo $session_fullname; ?>" name="staff_name" readonly>
                                        </div>
                                        
                                        <!-- Role -->
                                        <div class="col-xl-6 mb-3">
                                            <label for="first_field" class="form-label float-start">Staff Department</label>
                                            <input type="text" class="form-control" id=""
                                                value="<?php echo $session_role; ?>" name="staff_role" readonly>
                                        </div>

            <!-- TEMPERATURE -->
            <div class="col-xl-6 mb-3">
                <label class="form-label float-start">Temperature</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="temperature" required placeholder="e.g. 37.5">
                    <span class="input-group-text">°C</span>
                </div>
            </div>

            <!-- PULSE -->
            <div class="col-xl-6 mb-3">
                <label class="form-label float-start">Pulse</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="pulse" required placeholder="e.g. 72">
                    <span class="input-group-text">bpm</span>
                </div>
            </div>

            <!-- RESPIRATORY RATE -->
            <div class="col-xl-6 mb-3">
                <label class="form-label float-start">Respiratory Rate</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="respiratory" required placeholder="e.g. 16">
                    <span class="input-group-text">rpm</span>
                </div>
            </div>

            <!-- SPO2 -->
            <div class="col-xl-3 mb-3">
                <label class="form-label float-start">SPO2</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="spo2" required placeholder="e.g. 98">
                    <span class="input-group-text">%</span>
                </div>
            </div>
        </div>

        <div class="form-row">

            <!-- HEIGHT -->
            <div class="col-xl-3 mb-3">
                <label class="form-label float-start">Height</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="height" placeholder="e.g. 170">
                    <span class="input-group-text">cm</span>
                </div>
            </div>

            <!-- WEIGHT -->
            <div class="col-xl-3 mb-3">
                <label class="form-label float-start">Weight</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="weight" placeholder="e.g. 70">
                    <span class="input-group-text">kg</span>
                </div>
            </div>

            <!-- BMI -->
            <div class="col-xl-3 mb-3">
                <label class="form-label float-start">BMI</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="bmi" required placeholder="e.g. 24.2">
                    <span class="input-group-text">kg/m²</span>
                </div>
            </div>

            <!-- BSA -->
            <div class="col-xl-3 mb-3">
                <label class="form-label float-start">BSA</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="bsa" required placeholder="e.g. 1.8">
                    <span class="input-group-text">m²</span>
                </div>
            </div>

            <!-- BLOOD PRESSURE -->
            <div class="col-xl-3 mb-3">
                <label class="form-label float-start">Blood Pressure</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="bp" required placeholder="e.g. 120/80">
                    <span class="input-group-text">mmHg</span>
                </div>
            </div>

            <!-- BLOOD GLUCOSE TEST -->
            <div class="col-xl-3 mb-3">
                <label class="form-label float-start">Blood Glucose Test</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="bgt" required placeholder="e.g. 5.4">
                    <span class="input-group-text">mg/dL</span>
                </div>
            </div>
            
            <!-- DATE -->
                                        <div class="col-xl-3 mb-3">
                                            <input type="date" class="form-control" id=""
                                                value="" hidden placeholder="date">
                                        </div>

        </div>
    </div>
    <div class="card-body">
         <button class="btn btn-primary" name="submit" type="submit" onclick="return confirm('Are you sure to record Vital?')">Submit Vitals</button>
                                </form>
                            </div>
</div>
                    </div>

                    <!-- ROW CLOSED -->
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
                                </div>
                                <div class="row mb-4">
                                    <div class="col-sm-2 mb-sm-0 mb-3">
                                        <span
                                            class="feeds avatar-circle avatar-circle-secondary brround bg-secondary-transparent"><i
                                                class="fe fe-shopping-cart text-secondary"></i></span>
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <div class="col-sm-2 mb-sm-0 mb-3">
                                        <span
                                            class="feeds avatar-circle avatar-circle-danger brround bg-danger-transparent"><i
                                                class="fe fe-bell text-danger"></i></span>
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

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center flex-row-reverse">
                <div class="col-md-12 col-sm-12 text-center">
                    Copyright © <span id="year"></span> <a href="javascript:void(0)">IFE EMR</a>. Designed with <span
                        class="fa fa-heart text-danger"></span> by <a href="javascript:void(0)"> Ifeoluwa </a> All rights reserved.
                </div>
            </div>
        </div>
    </footer>
    <!-- FOOTER END -->
    </div>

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

    <!-- SELECT2 JS -->
    <script src="assets/plugins/select2/select2.full.min.js"></script>

    <!-- FORMVALIDATION JS -->
    <script src="assets/js/form-validation.js"></script>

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
document.querySelector('input[name="dob"]').addEventListener('change', function () {
    var dob = new Date(this.value);
    if (isNaN(dob)) return;

    var today = new Date();
    var age = today.getFullYear() - dob.getFullYear();
    var m = today.getMonth() - dob.getMonth();

    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
        age--;
    }

    document.querySelector('input[name="age"]').value = age;
});
</script>

</body>

</html>