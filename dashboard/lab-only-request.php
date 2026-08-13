<?php
include('staffsession_check.php');
include('db_conn.php');

if(isset($_POST['submit_lab_request'])){

    $date       = date('Y-m-d');
    $fullname   = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);
    $gender     = mysqli_real_escape_string($conn, $_POST['gender']);
    $bg     = mysqli_real_escape_string($conn, $_POST['bg']);
    $age        = mysqli_real_escape_string($conn, $_POST['age']);

    // Check if existing patient by phone
    $check = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT uin FROM patientemr WHERE phone = '$phone' LIMIT 1"));

    if($check){
        $uin = $check['uin'];
    } else {
        // Register as walk-in patient
        $rand = rand(1000, 9999);
        $uin  = "WALK" . $rand . date("dmy");
        mysqli_query($conn,
            "INSERT INTO patientemr (uin, `date`, fullname, phone, gender, bg, age, `type`, note)
             VALUES ('$uin','$date','$fullname','$phone','$gender','$bg','$age','Walk-In','Lab Only Walk-In')");
    }

    // Lab test selection
    $lab_name_select = mysqli_real_escape_string($conn, $_POST['lab_name']);
    $lab_name        = $lab_name_select === 'other'
                       ? mysqli_real_escape_string($conn, $_POST['lab_name_custom'])
                       : $lab_name_select;
    $result_type     = mysqli_real_escape_string($conn, $_POST['result_type']);
    $expected_date   = mysqli_real_escape_string($conn, $_POST['expected_date']);
    $rec_note        = mysqli_real_escape_string($conn, $_POST['notes']);

    // Generate visit_id for the lab request
    $visit_id = "LAB" . rand(1000,9999) . date("dmy");

    $sql = "INSERT INTO labemr
        (`date`, visit_id, uin, fullname, staff_name, staff_role, lab_name,
         result_type, expected_date, `status`, result_notes)
        VALUES
        ('$date','$visit_id','$uin','$fullname',
         'Reception','Walk-In Request','$lab_name',
         '$result_type','$expected_date','pending','$rec_note')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
            alert('Lab test request submitted!\\n\\nPatient: $fullname\\nTest: $lab_name\\n\\nPatient should proceed to the Lab.');
            location.href='lab-only-request.php?success=1';
        </script>";
        exit;
    } else {
        $error = mysqli_error($conn);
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
    <title>Lab-Only Request</title>
    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">
</head>

<body class="app sidebar-mini ltr light-mode">
    <?php include("recepmenu.php"); ?>

    <!--app-content open-->
    <div class="main-content app-content mt-0">
        <div class="side-app">

            <!-- CONTAINER -->
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Lab-Only Request</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="recepdash.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Lab-Only Request</li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="ti ti-circle-check me-2"></i>
                    Lab request submitted! Direct patient to the lab.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="alert alert-warning d-flex align-items-center gap-2 mb-4">
                    <i class="ti ti-test-pipe fs-20"></i>
                    <div>
                        <strong>Lab-Only Walk-In</strong> — For patients who are
                        <strong>not registered</strong> and only need a lab test.
                        They will be registered as a Walk-In and sent directly to the lab.
                    </div>
                </div>

                <!-- Row -->
                <div class="row row-sm">

                    <!-- Left: Patient Info -->
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="ti ti-user me-2"></i>Patient Information
                                </h3>
                            </div>
                            <div class="card-body">
                                <form method="POST" id="lab_form">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Full Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="fullname" class="form-control"
                                               placeholder="Patient full name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Phone Number <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="phone" class="form-control"
                                               placeholder="Phone number" required>
                                        <small class="text-muted">
                                            If registered, existing patient record will be used.
                                        </small>
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <div class="col-6">
                                            <label class="form-label fw-semibold">Gender</label>
                                            <select name="gender" class="form-select">
                                                <option value="">Select</option>
                                                <option>Male</option>
                                                <option>Female</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-semibold">Blood Group</label>
                                            <select name="bg" class="form-select">
                                                <option value="">Select</option>
                                                <option>A+</option>
                                                <option>A-</option>
                                                <option>B+</option>
                                                <option>B-</option>
                                                <option>AB+</option>
                                                <option>AB-</option>
                                                <option>O+</option>
                                                <option>O-</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-semibold">Age</label>
                                            <input type="text" name="age" class="form-control"
                                                   placeholder="Age">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Notes</label>
                                        <textarea name="notes" class="form-control" rows="2"
                                                  placeholder="Any additional notes for lab staff..."></textarea>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Lab Test Selection -->
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="ti ti-test-pipe me-2 text-danger"></i>Select Lab Test
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Test Name <span class="text-danger">*</span>
                                    </label>
                                    <select name="lab_name" id="lab_name_select"
                                            class="form-select" form="lab_form" required>
                                        <option value="">— Select Test —</option>
                                        <optgroup label="Blood Tests">
                                            <option>Full Blood Count (FBC)</option>
                                            <option>Blood Glucose Test</option>
                                            <option>Fasting Blood Sugar (FBS)</option>
                                            <option>HbA1c</option>
                                            <option>Lipid Panel</option>
                                            <option>Liver Function Test (LFT)</option>
                                            <option>Kidney Function Test (KFT)</option>
                                            <option>Thyroid Function Test (TFT)</option>
                                            <option>Malaria Parasite Test</option>
                                            <option>HIV Test</option>
                                            <option>Hepatitis B Surface Antigen</option>
                                            <option>Hepatitis C Antibody</option>
                                            <option>Widal Test</option>
                                            <option>ESR (Erythrocyte Sedimentation Rate)</option>
                                            <option>Platelet Count</option>
                                            <option>Troponin Test</option>
                                            <option>Iron Panel</option>
                                            <option>Vitamin D Test</option>
                                            <option>Vitamin B12 Test</option>
                                            <option>Blood Group</option>
                                        </optgroup>
                                        <optgroup label="Urine Tests">
                                            <option>Urinalysis</option>
                                            <option>Urine Culture</option>
                                            <option>Pregnancy Test (Urine)</option>
                                        </optgroup>
                                        <optgroup label="Microbiology">
                                            <option>Stool Culture</option>
                                            <option>Throat Culture</option>
                                            <option>Sputum Culture</option>
                                            <option>Blood Culture</option>
                                            <option>Wound Swab Culture</option>
                                            <option>High Vaginal Swab (HVS)</option>
                                        </optgroup>
                                        <optgroup label="Imaging">
                                            <option>Chest X-Ray</option>
                                            <option>Abdominal Ultrasound</option>
                                            <option>Pelvic Ultrasound</option>
                                            <option>Obstetric Ultrasound</option>
                                            <option>CT Scan</option>
                                            <option>MRI Scan</option>
                                            <option>Echocardiogram</option>
                                        </optgroup>
                                        <optgroup label="Hormones & Cancer Markers">
                                            <option>HPV Test</option>
                                            <option>PSA (Prostate Specific Antigen)</option>
                                            <option>CA-125</option>
                                            <option>Prolactin</option>
                                            <option>FSH / LH</option>
                                            <option>Testosterone</option>
                                            <option>Estrogen</option>
                                        </optgroup>
                                        <optgroup label="Other">
                                            <option>ECG (Electrocardiogram)</option>
                                            <option>Peak Flow Test</option>
                                            <option>Pap Smear</option>
                                            <option>Bone Density Scan (DEXA)</option>
                                            <option value="other">Other (Type below)</option>
                                        </optgroup>
                                    </select>
                                </div>

                                <!-- Custom test -->
                                <div class="mb-3" id="custom_test_div" style="display:none;">
                                    <label class="form-label fw-semibold">
                                        Enter Test Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="lab_name_custom" id="lab_name_custom"
                                           class="form-control" form="lab_form"
                                           placeholder="Type test name...">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Result Type</label>
                                    <select name="result_type" id="result_type"
                                            class="form-select" form="lab_form">
                                        <option value="Instant">Instant Result</option>
                                        <option value="Scheduled">Scheduled Result</option>
                                    </select>
                                </div>

                                <div class="mb-3" id="expected_date_div" style="display:none;">
                                    <label class="form-label fw-semibold">Expected Date</label>
                                    <input type="date" name="expected_date" class="form-control"
                                           form="lab_form"
                                           value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                                </div>

                                <div class="d-flex gap-2">
                                    <a href="recepdash.php" class="btn btn-white flex-fill">Cancel</a>
                                    <button type="submit" name="submit_lab_request"
                                            form="lab_form"
                                            class="btn btn-danger flex-fill"
                                            onclick="return confirm('Submit lab request and send patient to lab?')">
                                        <i class="ti ti-test-pipe me-1"></i>Submit Lab Request
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- End Row -->

            </div>
            <!-- CONTAINER CLOSED -->

        </div>
    </div>
    <!--app-content closed-->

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

    <!-- INTERNAL SELECT2 JS -->
    <script src="assets/plugins/select2/select2.full.min.js"></script>

    <!-- DATA TABLE JS-->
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
    <script src="assets/js/table-data.js"></script>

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
        // Set current year in footer
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>

    <script>
    // Show custom test input
    $('#lab_name_select').on('change', function(){
        if($(this).val() === 'other'){
            $('#custom_test_div').show();
            $('#lab_name_custom').prop('required', true);
        } else {
            $('#custom_test_div').hide();
            $('#lab_name_custom').prop('required', false);
        }
    });

    // Show expected date for scheduled results
    $('#result_type').on('change', function(){
        if($(this).val() === 'Scheduled'){
            $('#expected_date_div').show();
        } else {
            $('#expected_date_div').hide();
        }
    });
    </script>

</body>

</html>