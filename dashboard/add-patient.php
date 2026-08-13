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
    <title>Add New Patient</title>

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
    include('nursemenu.php');
    ?>

    <!--app-content open-->
    <div class="main-content app-content mt-0">
        <div class="side-app">

            <!-- CONTAINER -->
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Add New Patient</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Forms</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add New Patient</li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                <!-- ROW OPEN -->
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Personal Information</h3>
                            </div>
                            <div class="card-body">
                                <form class="needs-validation" method="post" enctype="multipart/form-data" novalidate>
                                    <?php
                                    include("db_conn.php");
                                    error_reporting(E_ALL);
                                    $date = date("Y-m-d");
                                    $rand = rand(1000, 9999);
                                    $today = date("dmy");
                                    $ID = "PAT" . $rand . $today;
                                    $year = date("Y");

                                    if (isset($_REQUEST["submit"])) {
                                        $fullname = mysqli_real_escape_string($conn, $_REQUEST["fullname"]);
                                        $email = mysqli_real_escape_string($conn, $_REQUEST["email"]);
                                        $phone = mysqli_real_escape_string($conn, $_REQUEST["phone"]);
                                        $address = mysqli_real_escape_string($conn, $_REQUEST["address"]);
                                        $gender = mysqli_real_escape_string($conn, $_REQUEST["gender"]);
                                        $marital = mysqli_real_escape_string($conn, $_REQUEST["marital"]);
                                        $state = mysqli_real_escape_string($conn, $_REQUEST["state"]);
                                        $lga = mysqli_real_escape_string($conn, $_REQUEST["lga"]);
                                        $occupation = mysqli_real_escape_string($conn, $_REQUEST["occupation"]);
                                        $dob = mysqli_real_escape_string($conn, $_REQUEST["dob"]);
                                        $age = mysqli_real_escape_string($conn, $_REQUEST["age"]);
                                        $bg = mysqli_real_escape_string($conn, $_REQUEST["bg"]);
                                        $genotype = mysqli_real_escape_string($conn, $_REQUEST["genotype"]);
                                        $religion = mysqli_real_escape_string($conn, $_REQUEST["religion"]);
                                        $nfullname = mysqli_real_escape_string($conn, $_REQUEST["nfullname"]);
                                        $nphone = mysqli_real_escape_string($conn, $_REQUEST["nphone"]);
                                        $naddress = mysqli_real_escape_string($conn, $_REQUEST["naddress"]);
                                        $relationship = mysqli_real_escape_string($conn, $_REQUEST["relationship"]);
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
                                        $surgeries = mysqli_real_escape_string($conn, $_REQUEST["surgeries"]);
                                        $allergies = mysqli_real_escape_string($conn, $_REQUEST["allergies"]);
                                        $illness = mysqli_real_escape_string($conn, $_REQUEST["illness"]);
                                        $drugs = mysqli_real_escape_string($conn, $_REQUEST["drugs"]);
                                        $adia = mysqli_real_escape_string($conn, $_REQUEST["adia"]);
                                        $staff_name = mysqli_real_escape_string($conn, $_REQUEST["staff_name"]);
                                        $type = mysqli_real_escape_string($conn, $_REQUEST["type"]);
                                        $staff_role = mysqli_real_escape_string($conn, $_REQUEST["staff_role"]);
                                        $hn = mysqli_real_escape_string($conn, $_REQUEST["hn"]);
                                        $poc = mysqli_real_escape_string($conn, $_REQUEST["poc"]);
                                        $symptoms = mysqli_real_escape_string($conn, $_REQUEST["symptoms"]);
                                        $note = mysqli_real_escape_string($conn, $_REQUEST["note"]);

                                        $_SESSION["fullname"] = $fullname;

                                        $img = $_POST['image'];
                                        $folderPath = "passport/";

                                        $image_parts = explode(";base64,", $img);
                                        $image_type_aux = explode("image/", $image_parts[0]);
                                        $image_type = $image_type_aux[1];

                                        $image_base64 = base64_decode($image_parts[1]);
                                        $fileName = uniqid() . '.png';

                                        $file = $folderPath . $fileName;
                                        file_put_contents($file, $image_base64);

                                        $check = mysqli_query($conn, "SELECT * FROM patientemr WHERE uin='$ID' OR phone='$phone'");
                                        $checkrows = mysqli_num_rows($check);
                                        if ($checkrows > 0) {
                                            echo "<script>alert('This details already exist in database')</script>";
                                        } else {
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

                                            $sql = "INSERT INTO patientemr (uin, `date`, fullname, staff_name, email, phone, `address`, gender, marital, `state`, lga, occupation, passport, dob, `type`, age, bg, genotype, religion, nfullname, naddress, nphone, relationship, surgeries, allergies, illness, drugs, adia, hn, poc, symptoms, note) VALUES ('$ID', '$date', '$fullname', '$staff_name', '$email', '$phone', '$address', '$gender', '$marital', '$state', '$lga', '$occupation', '$fileName', '$dob', '$type', '$age', '$bg', '$genotype', '$religion', '$nfullname', '$naddress', '$nphone', '$relationship', '$surgeries', '$allergies', '$illness', '$drugs', '$adia', '$hn', '$poc', '$symptoms', '$note')";

                                            $sql2 = "INSERT INTO vitalemr (uin, `date`, staff_name, staff_role, fullname, temperature, pulse, respiratory, spo2, height, `weight`, bmi, bsa, bp, bgt) VALUES ('$ID', '$date', '$staff_name', '$staff_role', '$fullname', '$temperature', '$pulse', '$respiratory', '$spo2', '$height', '$weight', '$bmi', '$bsa', '$bp', '$bgt')";

                                            $result= mysqli_query($conn, $sql);
                                            $result2= mysqli_query($conn, $sql2);

                                            if ($result && $result2) {
                                               
                                                echo "<script>alert('Dear $fullname, CONGRATULATIONS YOU ARE REGISTERED.');
             window.location.href='all-patients-list.php';</script>";
                                            }
                                        }
                                    }
                                    
                                    ?>

                                    <div class="form-row">

                                        <!-- FULLNAME -->
                                        <div class="col-xl-6 mb-3">
                                            <label for="first_field" class="form-label float-start">Staff Name</label>
                                            <input type="text" class="form-control" id=""
                                                value="<?php echo $session_fullname; ?>" name="staff_name" readonly>
                                        </div>
                                        <!-- FULLNAME -->
                                        <div class="col-xl-6 mb-3">
                                            <label for="first_field" class="form-label float-start">Staff Department</label>
                                            <input type="text" class="form-control" id=""
                                                value="<?php echo $session_role; ?>" name="staff_role" readonly>
                                        </div>
                                        <!-- FULLNAME -->
                                        <div class="col-xl-6 mb-3">
                                            <label for="first_field" class="form-label float-start">Full Name</label>
                                            <input type="text" class="form-control" id=""
                                                value="" name="fullname" required placeholder="Enter Fullname">
                                        </div>

                                        <!-- EMAIL -->
                                        <div class="col-xl-6 mb-3">
                                            <label for="first_field" class="form-label float-start">Email Address</label>
                                            <input type="email" class="form-control" id=""
                                                value="" name="email" required placeholder="Enter Email">
                                        </div>

                                        <!-- ADDRESS -->
                                        <div class="col-xl-6 mb-3">
                                            <label for="first_field" class="form-label float-start">Residential Address</label>
                                            <input type="text" class="form-control" id=""
                                                value="" name="address" required placeholder="Enter Address">
                                        </div>

                                        <!-- PHONE NUMBER -->
                                        <div class="col-xl-6 mb-3">
                                            <label for="first_field" class="form-label float-start">Phone Number</label>
                                            <input type="tel" class="form-control" name="phone" required placeholder="Enter Phone Number" 
       maxlength="11" oninput="this.value=this.value.replace(/\D/g,'').slice(0,11)">
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <!-- DATE OF BIRTH -->
                                        <div class="col-xl-3 mb-3">
                                            <label for="first_field" class="form-label float-start">Date of Birth</label>
                                            <input type="date" class="form-control" id=""
                                                value="" name="dob" required placeholder="Enter Date of Birth">
                                        </div>

                                        <!-- AGE -->
                                        <div class="col-xl-3 mb-3">
                                            <label for="first_field" class="form-label float-start">Age</label>
                                            <input type="text" class="form-control" id=""
                                                value="" name="age" readonly placeholder="Age">
                                        </div>

                                        <!-- GENDER -->
                                        <div class="col-xl-3 mb-3">
                                            <label for="first_field" class="form-label float-start">Gender</label>
                                            <select name="gender" class="form-control select2" id=""
                                                required>
                                                <option selected disabled value="">Select Gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                        </div>

                                        <!-- RELIGION -->
                                        <div class="col-xl-3 mb-3">
                                            <label for="first_field" class="form-label float-start">Religion</label>
                                            <select name="religion" class="form-control select2" id=""
                                                required>
                                                <option selected disabled value="">Select Religion</option>
                                                <option value="Christian">Christian</option>
                                                <option value="Muslim">Muslim</option>
                                                <option value="Traditional">Traditional</option>
                                            </select>
                                        </div>

                                        <!-- MARITAL STATUS -->
                                        <div class="col-xl-3 mb-3">
                                            <label for="first_field" class="form-label float-start">Marital Status</label>
                                            <select name="marital" class="form-control select2" id="" required>
                                                <option selected disabled value="">Select Marital Status</option>
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Divorced">Divorced</option>
                                                <option value="Widow">Widow</option>
                                            </select>
                                        </div>

                                        <!-- CARD TYPE -->
                                        <div class="col-xl-3 mb-3">
                                            <label for="first_field" class="form-label float-start">Card Type</label>
                                            <select name="type" class="form-control select2" id="" required>
                                                <option selected disabled value="">Select Card Type</option>
                                                <option value="Family">Family</option>
                                                <option value="Private">Private</option>
                                                <option value="Antenatal/Maternity">Antenatal/Maternity</option>
                                                <option value="Emergency">Emergency</option>
                                            </select>
                                        </div>

                                        <!-- BLOOD GROUP -->
                                        <div class="col-xl-3 mb-3">
                                            <label for="first_field" class="form-label float-start">Blood Group</label>
                                            <select name="bg" class="form-control select2" id="">
                                                <option selected disabled value="">Select Blood Group</option>
                                                <option value="O+">O+</option>
                                                <option value="O-">O-</option>
                                                <option value="A+">A+</option>
                                                <option value="A-">A-</option>
                                                <option value="B+">B+</option>
                                                <option value="B-">B-</option>
                                            </select>
                                        </div>

                                        <!-- GENOTYPE -->
                                        <div class="col-xl-3 mb-3">
                                            <label for="first_field" class="form-label float-start">Genotype</label>
                                            <select name="genotype" class="form-control select2" id="">
                                                <option selected disabled value="">Select Genotype</option>
                                                <option value="AA">AA</option>
                                                <option value="AS">AS</option>
                                                <option value="SS">SS</option>
                                                <option value="SS">SC</option>
                                            </select>
                                        </div>

                                        <!-- OCCUPATION -->
                                        <div class="col-xl-3 mb-3">
                                            <label for="first_field" class="form-label float-start">Occupation</label>
                                            <input type="text" class="form-control" id=""
                                                value="" name="occupation" required placeholder="Enter Occupation">
                                        </div>

                                        <!-- STATE -->
                                        <div class="col-xl-3 mb-3">
                                            <label for="first_field" class="form-label float-start">State of Origin</label>
                                            <select name="state" class="form-control select2" id="state" onchange="showLGA()" required>
                                                <option selected disabled value="">--Select State--</option>
                                            </select>
                                        </div>

                                        <!-- LGA -->
                                        <div class="col-xl-3 mb-3">
                                            <label for="first_field" class="form-label float-start">Local Government</label>
                                            <select name="lga" class="form-control select2" id="lga" required>
                                                <option selected disabled value="">--Select LGA--</option>
                                            </select>
                                        </div>

                                        <!-- DATE -->
                                        <div class="col-xl-3 mb-3">
                                            <input type="date" class="form-control" id=""
                                                value="" hidden placeholder="date">
                                        </div>
                                    </div>

                                    <!-- WEBCAM -->
                                    <div class="col-xl-6 mb3">
                                        <div id="my_camera"></div>
                                        <input class="btn btn-primary" type=button value="Take Snapshot" onClick="take_snapshot()">
                                        <input type="hidden" name="image" class="image-tag">
                                    </div>

                                    <div class="col-xl-6 mb3">
                                        <div id="results"> Your captured image will appear here...</div>
                                    </div>

                                    <script src="js/webcam.min.js"></script>

                                    <script language="JavaScript">
                                        Webcam.set({
                                            width: 200,
                                            height: 150,
                                            image_format: 'jpeg',
                                            jpeg_quality: 100
                                        });

                                        Webcam.attach('#my_camera');

                                        function take_snapshot() {
                                            Webcam.snap(function(data_uri) {
                                                $(".image-tag").val(data_uri);
                                                document.getElementById('results').innerHTML = '<img src="' + data_uri + '"/>';
                                            });
                                        }
                                    </script>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Next of Kin</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-row">

                                    <!-- NEXT OF KIN FULLNAME -->
                                    <div class="col-xl-6 mb-3">
                                        <label for="first_field" class="form-label float-start">Next of Kin Fullname</label>
                                        <input type="text" class="form-control" id=""
                                            value="" name="nfullname" required placeholder="Enter Fullname">
                                    </div>

                                    <!-- NEXT OF KIN ADDRESS -->
                                    <div class="col-xl-6 mb-3">
                                        <label for="first_field" class="form-label float-start">Next of Kin Residential Address</label>
                                        <input type="text" class="form-control" id=""
                                            value="" name="naddress" required placeholder="Enter Address">
                                    </div>

                                    <!-- NEXT OF KIN PHONE NUMBER -->
                                    <div class="col-xl-6 mb-3">
                                        <label for="first_field" class="form-label float-start">Next of Kin Phone Number</label>
                                        <input type="tel" class="form-control" name="nphone" required placeholder="Enter Phone Number" 
       maxlength="11" oninput="this.value=this.value.replace(/\D/g,'').slice(0,11)">
                                    </div>

                                    <!-- RELATIONSHIP -->
                                    <div class="col-xl-6 mb-3">
                                        <label for="first_field" class="form-label float-start">Relationship</label>
                                        <input type="text" class="form-control" id=""
                                            value="" name="relationship" required placeholder="Enter Relationship">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
    <div class="card-header">
        <h3 class="card-title">Vitals</h3>
    </div>
    <div class="card-body">
        <div class="form-row">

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
            <div class="col-xl-6 mb-3">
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

        </div>
    </div>
</div>

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Medical History</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-row">

                                    <!-- SURGERIES -->
                                    <div class="col-xl-6 mb-3">
                                        <label for="first_field" class="form-label float-start">Surgeries</label>
                                        <input type="text" class="form-control" id=""
                                            value="" name="surgeries" required placeholder="Enter the Surgery">
                                    </div>

                                    <!-- ALLERGIES -->
                                    <div class="col-xl-6 mb-3">
                                        <label for="first_field" class="form-label float-start">Allergies</label>
                                        <input type="text" class="form-control" id=""
                                            value="" name="allergies" required placeholder="Enter Allergies">
                                    </div>

                                    <!-- ILLNESS -->
                                    <div class="col-xl-6 mb-3">
                                        <label for="first_field" class="form-label float-start">Illness</label>
                                        <input type="text" class="form-control" id=""
                                            value="" name="illness" required placeholder="Enter Illness">
                                    </div>

                                    <!-- DRUGS -->
                                    <div class="col-xl-6 mb-3">
                                        <label for="first_field" class="form-label float-start">Drugs</label>
                                        <input type="text" class="form-control" id=""
                                            value="" name="drugs" required placeholder="Enter Drug">
                                    </div>
                                </div>

                                <!-- ASSESSMENT DONE IF ANY -->
                                <div class="form-row">
                                    <div class="col-xl-6 mb-3">
                                        <label for="first_field" class="form-label float-start">Assessment Done If Any</label>
                                        <input type="text" class="form-control" id=""
                                            value="" name="adia" required placeholder="Enter Assessment">
                                    </div>

                                    <!-- HOSPITAL NAME -->
                                    <div class="col-xl-6 mb-3">
                                        <label for="first_field" class="form-label float-start">Hospital Name</label>
                                        <input type="text" class="form-control" id=""
                                            value="" name="hn" required placeholder="Enter Hospital Name">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Complaints</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-row">

                                    <!-- PATIENTS OVERALL CONDITION -->
                                    <div class="col-xl-12 mb-3">
                                        <label for="first_field" class="form-label float-start">Patients Overall Health Condition</label>
                                        <select name="poc" class="form-control select2" id="" required>
                                            <option selected disabled value="">Select</option>
                                            <option value="Very Poor">Very Poor</option>
                                            <option value="Poor">Poor</option>
                                            <option value="Fair">Fair</option>
                                            <option value="Good">Good</option>
                                        </select>
                                    </div>

                                    <!-- SYMPTOMS IF ANY -->
                                    <div class="col-xl-12 mb-3">
                                        <label for="first_field" class="form-label float-start">Symptoms if any?</label>
                                        <input type="text" class="form-control" id=""
                                            value="" name="symptoms" required placeholder="Enter Symptoms" required> 
                                    </div>

                                    <!-- NOTE -->
                                    <div class="col-xl-12 mb-3">
                                        <label for="first_field" class="form-label float-start">Note</label>
                                        <textarea rows="4" class="form-control" name="note" placeholder="Add Notes" required></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value=""
                                            id="invalidCheck" required>
                                        <label class="form-check-label" for="invalidCheck">Agree to terms and conditions</label>
                                        <div class="invalid-feedback">You must agree before submitting.</div>
                                    </div>
                                </div>
                                <button class="btn btn-primary" name="submit" type="submit" onclick="return confirm('Are you sure to register patient?')">Submit form</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <script>
                        const password = document.getElementById("password");
                        const confirmPassword = document.getElementById("confirm_password");
                        const message = document.getElementById("password_message");

                        confirmPassword.addEventListener("keyup", function() {
                            if (password.value === "" || confirmPassword.value === "") {
                                message.innerHTML = "";
                            } else if (password.value === confirmPassword.value) {
                                message.innerHTML = "Passwords match correctly";
                                message.style.color = "green";
                            } else {
                                message.innerHTML = "Passwords do not match";
                                message.style.color = "red";
                            }
                        });
                    </script>

                    <script>
                        const data = {

                            Abia: ["Aba North", "Aba South", "Arochukwu", "Bende", "Ikwuano", "Isiala Ngwa North", "Isiala Ngwa South", "Isuikwuato", "Obi Ngwa", "Ohafia", "Osisioma", "Ugwunagbo", "Ukwa East", "Ukwa West", "Umuahia North", "Umuahia South", "Umu Nneochi"],
                            Adamawa: ["Demsa", "Fufore", "Ganye", "Girei", "Gombi", "Guyuk", "Hong", "Jada", "Lamurde", "Madagali", "Maiha", "Mayo-Belwa", "Michika", "Mubi North", "Mubi South", "Numan", "Shelleng", "Song", "Toungo", "Yola North", "Yola South"],
                            AkwaIbom: ["Abak", "Eastern Obolo", "Eket", "Essien Udim", "Etim Ekpo", "Etinan", "Ibeno", "Ibesikpo Asutan", "Ibiono Ibom", "Ika", "Ikono", "Ikot Abasi", "Ikot Ekpene", "Ini", "Itu", "Mbo", "Mkpat Enin", "Nsit Atai", "Nsit Ibom", "Nsit Ubium", "Obot Akara", "Okobo", "Onna", "Oron", "Oruk Anam", "Oron", "Udung Uko", "Ukanafun", "Uruan", "Urue Offong/Oruko", "Uyo"],
                            Anambra: ["Aguata", "Anambra East", "Anambra West", "Anaocha", "Awka North", "Awka South", "Ayamelum", "Dunukofia", "Ekwusigo", "Idemili North", "Idemili South", "Ihiala", "Njikoka", "Nnewi North", "Nnewi South", "Ogbaru", "Onitsha North", "Onitsha South", "Orumba North", "Orumba South", "Oyi"],
                            Bauchi: ["Alkaleri", "Bauchi", "Bogoro", "Damban", "Darazo", "Dass", "Gamawa", "Ganjuwa", "Giade", "Itas/Gadau", "Jama'are", "Katagum", "Kirfi", "Misau", "Ningi", "Shira", "Tafawa Balewa", "Toro", "Warji", "Zaki"],
                            Bayelsa: ["Brass", "Ekeremor", "Kolokuma/Opokuma", "Nembe", "Ogbia", "Sagbama", "Southern Ijaw", "Yenagoa"],
                            Benue: ["Ado", "Agatu", "Apa", "Buruku", "Gboko", "Guma", "Gwer East", "Gwer West", "Katsina-Ala", "Konshisha", "Kwande", "Logo", "Makurdi", "Obi", "Ogbadibo", "Ohimini", "Oju", "Okpokwu", "Otukpo", "Tarka", "Ukum", "Ushongo", "Vandeikya"],
                            Borno: ["Abadam", "Askira/Uba", "Bama", "Bayo", "Biu", "Chibok", "Damboa", "Dikwa", "Gubio", "Guzamala", "Gwoza", "Hawul", "Jere", "Kaga", "Kala/Balge", "Konduga", "Kukawa", "Kwaya Kusar", "Mafa", "Magumeri", "Maiduguri", "Marte", "Mobbar", "Monguno", "Ngala", "Nganzai", "Shani"],
                            CrossRiver: ["Abi", "Akamkpa", "Akpabuyo", "Bakassi", "Bekwarra", "Biase", "Boki", "Calabar Municipal", "Calabar South", "Etung", "Ikom", "Obanliku", "Obubra", "Obudu", "Odukpani", "Ogoja", "Yakurr", "Yala"],
                            Delta: ["Aniocha North", "Aniocha South", "Bomadi", "Burutu", "Ethiope East", "Ethiope West", "Ika North East", "Ika South", "Isoko North", "Isoko South", "Ndokwa East", "Ndokwa West", "Okpe", "Oshimili North", "Oshimili South", "Patani", "Sapele", "Udu", "Ughelli North", "Ughelli South", "Ukwuani", "Uvwie", "Warri North", "Warri South", "Warri South West"],
                            Ebonyi: ["Abakaliki", "Afikpo North", "Afikpo South (Edda)", "Ebonyi", "Ezza North", "Ezza South", "Ikwo", "Ishielu", "Ivo", "Izzi", "Ohaozara", "Ohaukwu", "Onicha"],
                            Edo: ["Akoko-Edo", "Egor", "Esan Central", "Esan North-East", "Esan South-East", "Esan West", "Etsako Central", "Etsako East", "Etsako West", "Igueben", "Ikpoba Okha", "Oredo", "Orhionmwon", "Ovia North-East", "Ovia South-West", "Owan East", "Owan West", "Uhunmwonde"],
                            Ekiti: ["Ado Ekiti", "Efon", "Ekiti East", "Ekiti South-West", "Ekiti West", "Emure", "Gbonyin", "Ido Osi", "Ijero", "Ikere", "Ikole", "Ilejemeje", "Irepodun/Ifelodun", "Ise/Orun", "Moba", "Oye"],
                            Enugu: ["Aninri", "Awgu", "Enugu East", "Enugu North", "Enugu South", "Ezeagu", "Igbo Etiti", "Igbo Eze North", "Igbo Eze South", "Isi Uzo", "Nkanu East", "Nkanu West", "Nsukka", "Oji River", "Udenu", "Udi", "Uzo Uwani"],
                            FCT: ["Abaji", "Bwari", "Gwagwalada", "Kuje", "Kwali", "Abu"],
                            Gombe: ["Akko", "Balanga", "Billiri", "Dukku", "Funakaye", "Gombe", "Kaltungo", "Kwami", "Nafada", "Shongom", "Yamaltu/Deba"],
                            Imo: ["Aboh Mbaise", "Ahiazu Mbaise", "Ehime Mbano", "Ezinihitte Mbaise", "Ideato North", "Ideato South", "Ihitte/Uboma", "Ikeduru", "Isiala Mbano", "Isu", "Mbaitoli", "Ngor Okpala", "Njaba", "Nkwerre", "Nwangele", "Obowo", "Oguta", "Ohaji/Egbema", "Okigwe", "Onuimo", "Orlu", "Orsu", "Oru East", "Oru West", "Owerri Municipal", "Owerri North", "Owerri West"],
                            Jigawa: ["Auyo", "Babura", "Biriniwa", "Birnin Kudu", "Buji", "Dutse", "Gagarawa", "Garki", "Gumel", "Guri", "Gwaram", "Gwiwa", "Hadejia", "Jahun", "Kafin Hausas", "Kaugama", "Kazaure", "Kirikasamma", "Kiyawa", "Maigatari", "Malam Madori", "Miga", "Ringim", "Roni", "Sule Tankarkar", "Taura", "Yankwashi"],
                            Kaduna: ["Birnin Gwari", "Chikun", "Giwa", "Igabi", "Ikara", "Jaba", "Jema'a", "Kachia", "Kaduna North", "Kaduna South", "Kagarko", "Kajuru", "Kaura", "Kauru", "Kubau", "Kudan", "Lere", "Makarfi", "Sabon Gari", "Sanga", "Soba", "Zangon Kataf", "Zaria"],
                            Kano: ["Ajingi", "Albasu", "Bagwai", "Bebeji", "Bichi", "Bunkure", "Dala", "Dambatta", "Dawakin Kudu", "Dawakin Tofa", "Doguwa", "Fagge", "Gabasawa", "Garko", "Garun Mallam", "Gaya", "Gezawa", "Gwale", "Gwarzo", "Kabo", "Kano Municipal", "Karaye", "Kibiya", "Kiru", "Kumbotso", "Kunchi", "Kura", "Madobi", "Makoda", "Minjibir", "Nasarawa", "Rano", "Rimin Gado", "Rogo", "Shanono", "Sumaila", "Takai", "Tarauni", "Tofa", "Tsanyawa", "Tudun Wada", "Ungogo", "Warawa", "Wudil"],
                            Katsina: ["Bakori", "Batagarawa", "Batsari", "Baure", "Bindawa", "Charanchi", "Dandume", "Danja", "Dan Musa", "Daura", "Dutsi", "Dutsin Ma", "Faskari", "Funtua", "Ingawa", "Jibia", "Kafur", "Kaita", "Kankara", "Kankia", "Katsina", "Kurfi", "Kusada", "Mai'Adua", "Malumfashi", "Mani", "Mashi", "Matazu", "Musawa", "Rimi", "Sabuwa", "Safana", "Sandamu", "Zango"],
                            Kebbi: ["Aleiro", "Arewa Dandi", "Argungu", "Augie", "Bagudo", "Birnin Kebbi", "Bunza", "Dandi", "Fakai", "Gwandu", "Jega", "Kalgo", "Koko/Besse", "Maiyama", "Ngaski", "Sakaba", "Shanga", "Suru", "Wasagu/Danko", "Yauri", "Zuru"],
                            Kogi: ["Adavi", "Ajaokuta", "Ankpa", "Bassa", "Dekina", "Ibaji", "Idah", "Igalamela-Odolu", "Ijumu", "Kabba/Bunu", "Kogi", "Lokoja", "Mopa-Muro", "Ofu", "Ogori/Magongo", "Okehi", "Okene", "Olamaboro", "Omala", "Yagba East", "Yagba West"],
                            Kwara: ["Asa", "Baruten", "Edu", "Ekiti", "Ifelodun", "Ilorin East", "Ilorin South", "Ilorin West", "Irepodun", "Isin", "Kaiama", "Moro", "Offa", "Oke Ero", "Oyun", "Pategi"],
                            Lagos: ["Agege", "Ajeromi-Ifelodun", "Alimosho", "Amuwo-Odofin", "Apapa", "Badagry", "Epe", "Eti Osa", "Ibeju-Lekki", "Ifako-Ijaiye", "Ikeja", "Ikorodu", "Kosofe", "Lagos Island", "Lagos Mainland", "Mushin", "Ojo", "Oshodi-Isolo", "Shomolu", "Surulere"],
                            Nasarawa: ["Akwanga", "Awe", "Doma", "Karu", "Keana", "Keffi", "Kokona", "Lafia", "Nasarawa", "Nasarawa Egon", "Obi", "Toto", "Wamba"],
                            Niger: ["Agaie", "Agwara", "Bida", "Borgu", "Bosso", "Chanchaga", "Edati", "Gbako", "Gurara", "Katcha", "Kontagora", "Lapai", "Lavun", "Magama", "Mariga", "Mashegu", "Mokwa", "Munya", "Paikoro", "Rafi", "Rijau", "Shiroro", "Suleja", "Tafa", "Wushishi"],
                            Ogun: ["Abeokuta North", "Abeokuta South", "Ado-Odo/Ota", "Egbado North", "Egbado South", "Ewekoro", "Ifo", "Ijebu East", "Ijebu North", "Ijebu North East", "Ijebu Ode", "Ikenne", "Imeko Afon", "Ipokia", "Obafemi Owode", "Odogbolu", "Ogun Waterside", "Odeda", "Remu North", "Sagamu"],
                            Ondo: ["Akoko North-East", "Akoko North-West", "Akoko South-Akure East", "Akoko South-West", "Akure North", "Akure South", "Ese Odo", "Idanre", "Ifedore", "Ilaje", "Ile Oluji/Okeigbo", "Irele", "Odigbo", "Okitipupa", "Ondo East", "Ondo West", "Ose", "Owo"],
                            Osun: ["Atakunmosa East", "Atakunmosa West", "Aiyedaade", "Aiyedire", "Boluwaduro", "Boripe", "Ede North", "Ede South", "Egbedore", "Ejigbo", "Ife Central", "Ife East", "Ife North", "Ife South", "Ifedayo", "Ifelodun", "Ila", "Ilesa East", "Ilesa West", "Irepodun", "Irewole", "Isokan", "Iwo", "Obokun", "Odo Otin", "Ola Oluwa", "Olorunda", "Oriade", "Orolu", "Osogbo"],
                            Oyo: ["Afijio", "Akinyele", "Atiba", "Atisbo", "Egbeda", "Ibadan North", "Ibadan North-East", "Ibadan North-West", "Ibadan South-East", "Ibadan South-West", "Ibarapa Central", "Ibarapa East", "Ibarapa North", "Ido", "Irepo", "Iseyin", "Itesiwaju", "Iwajowa", "Kajola", "Lagelu", "Ogbomosho North", "Ogbomosho South", "Ogo Oluwa", "Olorunsogo", "Oluyole", "Ona Ara", "Oorelope", "Ogbomosho North", "Ogbomosho South", "Oyo East", "Oyo West", "Saki East", "Saki West", "Surulere"],
                            Plateau: ["Barkin Ladi", "Bassa", "Bokkos", "Jos East", "Jos North", "Jos South", "Kanam", "Kanke", "Langtang North", "Langtang South", "Mangu", "Mikang", "Pankshin", "Qua'an Pan", "Riyom", "Shendam", "Wase"],
                            Rivers: ["Abua/Odual", "Ahoada East", "Ahoada West", "Akuku-Toru", "Andoni", "Asari-Toru", "Bonny", "Degema", "Eleme", "Emohua", "Etche", "Gokana", "Ikwerre", "Khana", "Obio/Akpor", "Ogba/Egbema/Ndoni", "Ogu/Bolo", "Okrika", "Omuma", "Opobo/Nkoro", "Oyigbo", "Port Harcourt", "Tai"],
                            Sokoto: ["Binji", "Bodinga", "Dange Shuni", "Gada", "Goronyo", "Gudu", "Gwadabawa", "Illela", "Kebbe", "Kware", "Rabah", "Sabon Birni", "Shagari", "Silame", "Sokoto North", "Sokoto South", "Tambuwal", "Tangaza", "Tureta", "Wamako", "Wurno", "Yabo"],
                            Taraba: ["Ardo Kola", "Bali", "Donga", "Gashaka", "Gassol", "Ibi", "Jalingo", "Karim Lamido", "Kurmi", "Lau", "Sardauna", "Takum", "Ussa", "Wukari", "Yorro", "Zing"],
                            Yobe: ["Bade", "Bursari", "Damaturu", "Fika", "Fune", "Geidam", "Gujba", "Gulani", "Jakusko", "Karasuwa", "Machina", "Nangere", "Nguru", "Potiskum", "Tarmuwa", "Yunusari", "Yusufari"],
                            Zamfara: ["Anka", "Bakura", "Birnin Magaji/Kiyaw", "Bukkuyum", "Bungudu", "Gummi", "Gusau", "Kaura Namoda", "Maradun", "Maru", "Shinkafi", "Talata Mafara", "Tsafe", "Zurmi"]

                        };

                        // LOAD STATES
                        for (let state in data) {
                            document.getElementById("state").innerHTML +=
                                `<option value="${state}">${state}</option>`;
                        }

                        // SHOW LGA
                        function showLGA() {
                            let state = document.getElementById("state").value;
                            let lga = document.getElementById("lga");

                            lga.innerHTML = '<option>Select LGA</option>';

                            data[state].forEach(function(item) {
                                lga.innerHTML += `<option>${item}</option>`;
                            });
                        }
                    </script>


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