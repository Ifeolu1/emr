<?php
include("staffsession_check.php");
include("db_conn.php");

$session_fullname = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : '';
$session_role     = isset($_SESSION['role'])     ? $_SESSION['role']     : '';

$appt_id = isset($_GET['id']) ? $_GET['id'] : '';
$uin     = isset($_GET['uin']) ? $_GET['uin'] : '';

// Get appointment details
$appt_sql    = "SELECT * FROM appemr WHERE id='$appt_id'";
$appt_result = mysqli_query($conn, $appt_sql);
$appt        = mysqli_fetch_array($appt_result);

if(!$appt){
    echo "<script>alert('Appointment not found.'); location.href='my-appointments.php'</script>";
    exit;
}

// Get patient
$pat_sql = "SELECT * FROM patientemr WHERE uin='" . mysqli_real_escape_string($conn, $appt['uin']) . "'";
$patient = mysqli_fetch_array(mysqli_query($conn, $pat_sql));

// Get latest vitals
$vital_sql = "SELECT * FROM vitalemr WHERE uin='" . mysqli_real_escape_string($conn, $appt['uin']) . "'";
$vitals    = mysqli_fetch_array(mysqli_query($conn, $vital_sql));

// Get doctor
$doc_sql = "SELECT * FROM staffemr WHERE fullname='" . mysqli_real_escape_string($conn, $appt['sed']) . "'";
$doctor  = mysqli_fetch_array(mysqli_query($conn, $doc_sql));

// Get medical history
$hist_sql    = "SELECT * FROM prescriptionemr WHERE uin='" . mysqli_real_escape_string($conn, $appt['uin']) . "' ORDER BY id DESC LIMIT 5";
$hist_result = mysqli_query($conn, $hist_sql);

// ─────────────────────────────────────────────────────────────
// PROCESS END CONSULTATION
// ─────────────────────────────────────────────────────────────
if (isset($_POST['end_consultation'])) {

    $date          = date('Y-m-d');
    $patient_uin   = mysqli_real_escape_string($conn, $appt['uin']);
    $fullname      = mysqli_real_escape_string($conn, $appt['fullname']);
    $doctor_name   = mysqli_real_escape_string($conn, $appt['sed']);

    $temperature   = mysqli_real_escape_string($conn, $_POST['temperature']);
    $pulse         = mysqli_real_escape_string($conn, $_POST['pulse']);
    $respiratory   = mysqli_real_escape_string($conn, $_POST['respiratory']);
    $spo2          = mysqli_real_escape_string($conn, $_POST['spo2']);
    $height        = mysqli_real_escape_string($conn, $_POST['height']);
    $weight        = mysqli_real_escape_string($conn, $_POST['weight']);
    $bmi           = mysqli_real_escape_string($conn, $_POST['bmi']);
    $bgt           = mysqli_real_escape_string($conn, $_POST['bgt']);
    $bsa           = mysqli_real_escape_string($conn, $_POST['bsa']);
    $bp            = mysqli_real_escape_string($conn, $_POST['bp']);
    $complaint     = mysqli_real_escape_string($conn, $_POST['complaint']);
    $assessment    = mysqli_real_escape_string($conn, $_POST['assessment']);
    $lab_name      = mysqli_real_escape_string($conn, $_POST['lab_name']);
    $expected_date = !empty($_POST['expected_date']) ? mysqli_real_escape_string($conn, $_POST['expected_date']) : null;
    $advice        = mysqli_real_escape_string($conn, $_POST['advice']);
    $follow_up     = mysqli_real_escape_string($conn, $_POST['next_visit']);
    $empty_stomach = mysqli_real_escape_string($conn, $_POST['empty_stomach']);

    // 1. Save vitals
    $vital_sql = "INSERT INTO vitalemr 
        (`date`, uin, staff_name, staff_role, fullname, temperature, pulse, respiratory, spo2, height, `weight`, bmi, bsa, bp, bgt)
        VALUES ('$date','$uin','$session_fullname','$session_role','$fullname',
        '$temperature','$pulse','$respiratory','$spo2','$height','$weight','$bmi','$bsa','$bp','$bgt')";

    $result = mysqli_query($conn, $vital_sql);
    if (!$result) {
        echo "<script>alert('Vital insert failed: " . addslashes(mysqli_error($conn)) . "'); history.back();</script>";
    exit;
    }

    // 2. Save base clinical note (no medication)
    $note_sql = "INSERT INTO prescriptionemr 
        (`date`, uin, fullname, doctor, department, complaint, assessment, lab_name, advice, follow_up, empty_stomach, med_name, dosage, duration, frequency, timing, instruction)
        VALUES ('$date','$uin','$fullname','$doctor_name','$session_role','$complaint','$assessment','$lab_name','$advice','$follow_up','$empty_stomach','','','','','','')";
    mysqli_query($conn, $note_sql);

    // 3. Save each medication
    $med_names = $_POST['med_name']        ?? [];
    $med_dos   = $_POST['med_dosage']      ?? [];
    $med_dur   = $_POST['med_duration']    ?? [];
    $med_freq  = $_POST['med_frequency']   ?? [];
    $med_tim   = $_POST['med_timing']      ?? [];
    $med_ins   = $_POST['med_instruction'] ?? [];

    foreach ($med_names as $k => $mn) {
        if (!empty($mn)) {
            $mn  = mysqli_real_escape_string($conn, $mn);
            $md  = mysqli_real_escape_string($conn, $med_dos[$k]  ?? '');
            $mdu = mysqli_real_escape_string($conn, $med_dur[$k]  ?? '');
            $mf  = mysqli_real_escape_string($conn, $med_freq[$k] ?? '');
            $mt  = mysqli_real_escape_string($conn, $med_tim[$k]  ?? '');
            $mi  = mysqli_real_escape_string($conn, $med_ins[$k]  ?? '');

            $pres_sql = "INSERT INTO prescriptionemr 
                (`date`, uin, fullname, doctor, department, complaint, assessment, lab_name, advice, follow_up, empty_stomach, med_name, dosage, duration, frequency, timing, instruction)
                VALUES ('$date','$uin','$fullname','$doctor_name','$session_role',
                '$complaint','$assessment','$lab_name','$advice',
                '$follow_up','$empty_stomach','$mn','$md','$mdu','$mf','$mt','$mi')";
            mysqli_query($conn, $pres_sql);

            $pharm_sql = "INSERT INTO pharmemr 
                (`date`, uin, staff_name, staff_role, fullname, med_name, dosage, duration, frequency, timing, instruction)
                VALUES ('$date','$uin','$session_fullname','$session_role','$fullname',
                '$mn','$md','$mdu','$mf','$mt','$mi')";
            mysqli_query($conn, $pharm_sql);
        }
    }

    // 4.  Save lab test only if required
$lab_required = mysqli_real_escape_string($conn, $_POST['lab_required']);

if($lab_required == 'Yes'){
    // Use custom name if "other" was selected
    $lab_name_select = $_POST['lab_name'];
    $lab_name        = $lab_name_select === 'other'
                       ? mysqli_real_escape_string($conn, $_POST['lab_name_custom'])
                       : mysqli_real_escape_string($conn, $lab_name_select);

    $lab_result_type   = mysqli_real_escape_string($conn, $_POST['lab_result_type']);
    $lab_expected_date = mysqli_real_escape_string($conn, $_POST['lab_expected_date']);

    if(!empty($lab_name)){
        $lab_sql = "INSERT INTO labemr (uin, `date`, expected_date, result_type, staff_name, staff_role, fullname, lab_name, `status`)
                    VALUES ('$uin', '$date', '$lab_expected_date', '$lab_result_type', '$session_fullname', '$session_role', '$fullname', '$lab_name', 'Pending')";
        mysqli_query($conn, $lab_sql);
    }
}

    // 5. Mark visit as Completed
    mysqli_query($conn, "UPDATE appemr SET status='Completed' WHERE id='$appt_id'");

    echo "<script>alert('Consultation completed successfully for $fullname.'); location.href='my-appointments.php?uin=$patient_uin'</script>";
    exit;
}
?>
<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favicon1.png">
    <title>Appointment Consultation</title>
    <link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/plugins.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/switcher/css/switcher.css" rel="stylesheet">
    <link href="assets/switcher/demo.css" rel="stylesheet">
    <style>
        .card-header h5,
        #medications_wrapper .form-control,
        #medications_wrapper .form-select,
        #medications_wrapper .input-group-text { color: #1a1a2e !important; }

        .row.mb-2.d-none.d-md-flex small {
            font-size: 13px; font-weight: 600 !important;
            color: #344054 !important; letter-spacing: 0.01em;
        }

        .basic-info-card .card-header {
            background: linear-gradient(135deg, #f8f9ff 0%, #eef2ff 100%);
            border-bottom: 2px solid #e0e7ff; padding: 1rem 1.5rem;
        }
        .basic-info-card .card-header h5 {
            font-size: 16px; font-weight: 700;
            color: #1a1a2e !important; letter-spacing: 0.02em;
        }
        .patient-avatar {
            width: 85px; height: 85px; object-fit: cover;
            object-position: center top; border-radius: 12px !important;
            border: 3px solid #e0e7ff;
            box-shadow: 0 4px 12px rgba(99,102,241,0.15); display: block;
        }
        .patient-avatar-wrap { position: relative; display: inline-block; flex-shrink: 0; }
        .patient-avatar-wrap .patient-type-dot {
            position: absolute; bottom: -4px; right: -4px;
            width: 14px; height: 14px; border-radius: 50%;
            background: #22c55e; border: 2px solid #fff;
        }
        .patient-name-block h6 a {
            font-size: 16px; font-weight: 700; color: #1a1a2e; text-decoration: none;
        }
        .patient-name-block h6 a:hover { color: #6366f1; }
        .patient-name-block p { font-size: 12.5px; color: #6b7280; }
        .info-grid-panel {
            background: linear-gradient(135deg, #f8f9ff 0%, #f1f5ff 100%);
            border: 1px solid #e0e7ff; border-radius: 12px; padding: 1rem 1.25rem;
        }
        .info-grid-panel .info-item h6 {
            font-size: 11px; font-weight: 600; color: #9ca3af;
            text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 3px;
        }
        .info-grid-panel .info-item p {
            font-size: 13.5px; font-weight: 600; color: #1a1a2e; margin: 0;
        }
        .vitals-strip {
            background: #f8faff; border: 1px dashed #c7d2fe;
            border-radius: 10px; padding: 0.75rem 1rem; margin-top: 1rem;
        }
        .vitals-strip .vitals-label {
            font-size: 11px; font-weight: 700; color: #6366f1;
            text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 0.5rem;
        }
        .vitals-strip .badge {
            font-size: 12px; font-weight: 500; background: #fff;
            color: #374151; border: 1px solid #e0e7ff; border-radius: 8px;
            padding: 5px 10px; box-shadow: 0 1px 3px rgba(99,102,241,0.07);
        }
        .vitals-strip .badge .fw-semibold { color: #6366f1; }
    </style>
</head>

<body class="app sidebar-mini ltr light-mode">
    <?php include('docmenu.php'); ?>

    <div class="main-content app-content mt-0">
        <div class="side-app">
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Consultation</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="docdash.php">Home</a></li>
                            <li class="breadcrumb-item active"><a href="docpat-detail-app.php?uin=<?php echo $appt['uin']; ?>">Back to Appointments</a></li>
                        </ol>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <form action="appointment-consultation.php?id=<?php echo $appt_id; ?>&uin=<?php echo $uin; ?>" class="needs-validation" method="post" novalidate>

                            <!-- BASIC INFORMATION CARD -->
                            <div class="card basic-info-card">
                                <div class="card-header d-flex align-items-center justify-content-between">
                                    <h5 class="mb-0">Basic Information</h5>
                                    <a href="#" class="fw-medium d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#medical_history">
                        View Medical History <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="row row-gap-3 align-items-center">
                                        <div class="col-lg-6">
                                            <div class="d-sm-flex align-items-center gap-3">
                                                <div class="patient-avatar-wrap me-3">
                                                    <a href="patient-details.php?uin=<?php echo $appt['uin']; ?>">
                                                        <img src="passport/<?php echo $patient ? htmlspecialchars($patient['passport']) : ''; ?>"
                                                             alt="patient" class="patient-avatar">
                                                    </a>
                                                    <span class="patient-type-dot"></span>
                                                </div>
                                                <div class="patient-name-block">
                                                    <h6 class="mb-1">
                                                        <a href="patient-details.php?uin=<?php echo $appt['uin']; ?>">
                                                            <?php echo htmlspecialchars($appt['fullname']); ?>
                                                        </a>
                                                    </h6>
                                                    <p class="mb-0">Appointment ID: <strong><?php echo htmlspecialchars($appt['id']); ?></strong></p>
                                                    <p class="mb-0"><?php echo htmlspecialchars($appt['uin']); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="info-grid-panel">
                                                <div class="row row-gap-2">
                                                    <div class="col-6 col-md-4 info-item">
                                                        <h6>Age / Gender</h6>
                                                        <p><?php echo $patient ? htmlspecialchars($patient['age']) . ' Yrs / ' . htmlspecialchars($patient['gender']) : '—'; ?></p>
                                                    </div>
                                                    <div class="col-6 col-md-4 info-item">
                                                        <h6>Doctor</h6>
                                                        <p><?php echo htmlspecialchars($appt['sed']); ?></p>
                                                    </div>
                                                    <div class="col-6 col-md-4 info-item">
                                                        <h6>Appointment Date</h6>
                                                        <p><?php echo date('jS M Y', strtotime($appt['appdate'])); ?></p>
                                                    </div>
                                                    <div class="col-6 col-md-4 info-item">
                                                        <h6>Consultation Mode</h6>
                                                        <p><?php echo htmlspecialchars($appt['pmoc']); ?></p>
                                                    </div>
                                                    <div class="col-6 col-md-4 info-item">
                                                        <h6>Blood Group</h6>
                                                        <p><?php echo $patient ? htmlspecialchars($patient['bg']) : '—'; ?></p>
                                                    </div>
                                                    <div class="col-6 col-md-4 info-item">
                                                        <h6>Reason</h6>
                                                        <p><?php echo htmlspecialchars($appt['reason']); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <?php if ($vitals): ?>
                                    <div class="vitals-strip">
                                        <p class="vitals-label mb-2">
                                            Last Recorded Vitals
                                            <span style="font-weight:400;color:#9ca3af;text-transform:none;letter-spacing:0;">
                                                (<?php echo date('jS M Y', strtotime($vitals['date'])); ?>)
                                            </span>
                                        </p>
                                        <div class="d-flex flex-wrap gap-2">
                                            <?php
                                            $vital_items = [
                                                ['label'=>'Temp',   'value'=>$vitals['temperature'], 'unit'=>'°C'],
                                                ['label'=>'Pulse',  'value'=>$vitals['pulse'],       'unit'=>'bpm'],
                                                ['label'=>'BP',     'value'=>$vitals['bp'],          'unit'=>'mmHg'],
                                                ['label'=>'SPO2',   'value'=>$vitals['spo2'],        'unit'=>'%'],
                                                ['label'=>'RR',     'value'=>$vitals['respiratory'], 'unit'=>'rpm'],
                                                ['label'=>'Weight', 'value'=>$vitals['weight'],      'unit'=>'kg'],
                                                ['label'=>'Height', 'value'=>$vitals['height'],      'unit'=>'cm'],
                                                ['label'=>'BMI',    'value'=>$vitals['bmi'],         'unit'=>'kg/m²'],
                                                ['label'=>'BGT',    'value'=>$vitals['bgt'],         'unit'=>'mg/dL'],
                                                ['label'=>'BSA',    'value'=>$vitals['bsa'],         'unit'=>'m²'],
                                            ];
                                            foreach ($vital_items as $v):
                                                if (empty($v['value'])) continue;
                                            ?>
                                            <span class="badge">
                                                <span class="fw-semibold"><?php echo $v['label']; ?>:</span>
                                                <?php echo htmlspecialchars($v['value']); ?> <?php echo $v['unit']; ?>
                                            </span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- VITALS -->
                            <div class="card">
                                <div class="card-header"><h3 class="card-title">Vitals</h3></div>
                                <div class="card-body">
                                    <div class="form-row">
                                        <div class="col-xl-3 mb-3">
                                            <label class="form-label float-start">Temperature</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="temperature" placeholder="e.g. 37.5">
                                                <span class="input-group-text">°C</span>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 mb-3">
                                            <label class="form-label float-start">Pulse</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="pulse" placeholder="e.g. 72">
                                                <span class="input-group-text">bpm</span>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 mb-3">
                                            <label class="form-label float-start">Respiratory Rate</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="respiratory" placeholder="e.g. 16">
                                                <span class="input-group-text">rpm</span>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 mb-3">
                                            <label class="form-label float-start">SPO2</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="spo2" placeholder="e.g. 98">
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-xl-3 mb-3">
                                            <label class="form-label float-start">Height</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="height" placeholder="e.g. 170">
                                                <span class="input-group-text">cm</span>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 mb-3">
                                            <label class="form-label float-start">Weight</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="weight" placeholder="e.g. 70">
                                                <span class="input-group-text">kg</span>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 mb-3">
                                            <label class="form-label float-start">BMI</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="bmi" placeholder="e.g. 24.2">
                                                <span class="input-group-text">kg/m²</span>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 mb-3">
                                            <label class="form-label float-start">BSA</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="bsa" placeholder="e.g. 1.8">
                                                <span class="input-group-text">m²</span>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 mb-3">
                                            <label class="form-label float-start">Blood Pressure</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="bp" placeholder="e.g. 120/80">
                                                <span class="input-group-text">mmHg</span>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 mb-3">
                                            <label class="form-label float-start">Blood Glucose Test</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="bgt" placeholder="e.g. 5.4">
                                                <span class="input-group-text">mg/dL</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- COMPLAINT -->
                            <div class="card">
                                <div class="card-header"><h3 class="card-title">Complaint</h3></div>
                                <div class="card-body">
                                    <input type="text" class="form-control" name="complaint" placeholder="Enter Complaint">
                                </div>
                            </div>

                            <!-- ASSESSMENT -->
                            <div class="card">
                                <div class="card-header"><h3 class="card-title">Assessment</h3></div>
                                <div class="card-body">
                                    <textarea name="assessment" class="form-control" rows="4" placeholder="Enter assessment details"></textarea>
                                </div>
                            </div>

                            <!-- LAB TEST -->
                            <div class="card">
                                <div class="card-header"><h3 class="card-title">Lab Test Required?</h3></div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-8 mb-3 mb-md-0">
                                            <label class="form-label">Lab Test Required?</label>
                                             <select name="lab_required" id="lab_required" class="form-select">
                    <option value="">Select</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
                                        </div>
             <!-- Hidden until Yes selected -->
            <div id="lab_fields_div" style="display:none;" class="col-md-12">
                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Test Name <span class="text-danger">*</span></label>
                        <select name="lab_name" id="lab_name_select" class="form-select">
                            <option value="">Select Test</option>
                            <optgroup label="Blood Tests">
                                <option value="Full Blood Count (FBC)">Full Blood Count (FBC)</option>
                                <option value="Blood Glucose Test">Blood Glucose Test</option>
                                <option value="Fasting Blood Sugar (FBS)">Fasting Blood Sugar (FBS)</option>
                                <option value="HbA1c">HbA1c</option>
                                <option value="Lipid Panel">Lipid Panel</option>
                                <option value="Liver Function Test (LFT)">Liver Function Test (LFT)</option>
                                <option value="Kidney Function Test (KFT)">Kidney Function Test (KFT)</option>
                                <option value="Thyroid Function Test (TFT)">Thyroid Function Test (TFT)</option>
                                <option value="Malaria Parasite Test">Malaria Parasite Test</option>
                                <option value="HIV Test">HIV Test</option>
                                <option value="Hepatitis B Surface Antigen">Hepatitis B Surface Antigen</option>
                                <option value="Hepatitis C Antibody">Hepatitis C Antibody</option>
                                <option value="Widal Test">Widal Test</option>
                                <option value="ESR (Erythrocyte Sedimentation Rate)">ESR (Erythrocyte Sedimentation Rate)</option>
                                <option value="Platelet Count">Platelet Count</option>
                                <option value="Troponin Test">Troponin Test</option>
                                <option value="Iron Panel">Iron Panel</option>
                                <option value="Vitamin D Test">Vitamin D Test</option>
                                <option value="Vitamin B12 Test">Vitamin B12 Test</option>
                            </optgroup>
                            <optgroup label="Urine Tests">
                                <option value="Urinalysis">Urinalysis</option>
                                <option value="Urine Culture">Urine Culture</option>
                                <option value="Pregnancy Test (Urine)">Pregnancy Test (Urine)</option>
                            </optgroup>
                            <optgroup label="Microbiology">
                                <option value="Stool Culture">Stool Culture</option>
                                <option value="Throat Culture">Throat Culture</option>
                                <option value="Sputum Culture">Sputum Culture</option>
                                <option value="Blood Culture">Blood Culture</option>
                                <option value="Wound Swab Culture">Wound Swab Culture</option>
                                <option value="High Vaginal Swab (HVS)">High Vaginal Swab (HVS)</option>
                            </optgroup>
                            <optgroup label="Imaging">
                                <option value="Chest X-Ray">Chest X-Ray</option>
                                <option value="Abdominal Ultrasound">Abdominal Ultrasound</option>
                                <option value="Pelvic Ultrasound">Pelvic Ultrasound</option>
                                <option value="Obstetric Ultrasound">Obstetric Ultrasound</option>
                                <option value="CT Scan">CT Scan</option>
                                <option value="MRI Scan">MRI Scan</option>
                                <option value="Echocardiogram">Echocardiogram</option>
                            </optgroup>
                            <optgroup label="Hormones & Cancer Markers">
                                <option value="HPV Test">HPV Test</option>
                                <option value="PSA (Prostate Specific Antigen)">PSA (Prostate Specific Antigen)</option>
                                <option value="CA-125">CA-125</option>
                                <option value="CEA (Carcinoembryonic Antigen)">CEA (Carcinoembryonic Antigen)</option>
                                <option value="Prolactin">Prolactin</option>
                                <option value="FSH / LH">FSH / LH</option>
                                <option value="Testosterone">Testosterone</option>
                                <option value="Estrogen">Estrogen</option>
                            </optgroup>
                            <optgroup label="Other">
                                <option value="ECG (Electrocardiogram)">ECG (Electrocardiogram)</option>
                                <option value="Peak Flow Test">Peak Flow Test</option>
                                <option value="Pap Smear">Pap Smear</option>
                                <option value="Bone Density Scan (DEXA)">Bone Density Scan (DEXA)</option>
                                <option value="other">Other (Type below)</option>
                            </optgroup>
                        </select>
                    </div>

                    <!-- Custom test name — shown only when "Other" selected -->
                    <div class="col-md-4 mb-3" id="custom_test_div" style="display:none;">
                        <label class="form-label">Enter Test Name <span class="text-danger">*</span></label>
                        <input type="text" name="lab_name_custom" id="lab_name_custom"
                               class="form-control" placeholder="Type your test name here">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Result Type</label>
                        <select name="lab_result_type" id="lab_result_type" class="form-select">
                            <option value="Instant">Instant Result</option>
                            <option value="Scheduled">Scheduled Result</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3" id="lab_expected_date_div" style="display:none;">
                        <label class="form-label">Expected Completion Date</label>
                        <input type="date" name="lab_expected_date" class="form-control">
                    </div>

                </div>
            </div>
        
                                    </div>
                                    
                                </div>
                            </div>

                            <!-- MEDICATIONS -->
                            <div class="card">
                                <div class="card-header"><h5 class="mb-0">Medications</h5></div>
                                <div class="card-body">
                                    <div class="row mb-2 d-none d-md-flex">
                                        <div class="col-xl-2"><small class="fw-semibold">Medicine Name</small></div>
                                        <div class="col-xl-2"><small class="fw-semibold">Dosage</small></div>
                                        <div class="col-xl-2"><small class="fw-semibold">Duration</small></div>
                                        <div class="col-xl-2"><small class="fw-semibold">Frequency</small></div>
                                        <div class="col-xl-2"><small class="fw-semibold">Timing</small></div>
                                        <div class="col-xl-2"><small class="fw-semibold">Instructions</small></div>
                                    </div>
                                    <div id="medications_wrapper">
                                        <div class="row medication-row mb-2 align-items-center">
                                            <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
                                                <input class="form-control" name="med_name[]" placeholder="Medicine name">
                                            </div>
                                            <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="med_dosage[]" placeholder="Dosage">
                                                    <span class="input-group-text">mg</span>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="med_duration[]" placeholder="Duration">
                                                    <span class="input-group-text">days</span>
                                                </div>
                                            </div>
                                            <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
                                                <select class="form-select" name="med_frequency[]">
                                                    <option value="">Frequency</option>
                                                    <option value="1-0-1">1-0-1</option>
                                                    <option value="1-0-0">1-0-0</option>
                                                    <option value="0-0-1">0-0-1</option>
                                                    <option value="1-1-1">1-1-1</option>
                                                </select>
                                            </div>
                                            <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
                                                <select class="form-select" name="med_timing[]">
                                                    <option value="">Timing</option>
                                                    <option value="Before Meal">Before Meal</option>
                                                    <option value="After Meal">After Meal</option>
                                                </select>
                                            </div>
                                            <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
                                                <input class="form-control" name="med_instruction[]" placeholder="Instructions">
                                            </div>
                                        </div>
                                    </div>
                                    <a href="javascript:void(0);" id="add_med_row" class="text-primary fw-medium">
                                        <i class="ti ti-plus"></i> Add More
                                    </a>
                                </div>
                            </div>

                            <!-- ADVICE -->
                            <div class="card">
                                <div class="card-header"><h3 class="card-title">Advice</h3></div>
                                <div class="card-body">
                                    <input type="text" name="advice" class="form-control" placeholder="Enter advice for patient">
                                </div>
                            </div>

                            <!-- FOLLOW UP -->
                            <div class="card">
                                <div class="card-header"><h5 class="mb-0">Follow Up</h5></div>
                                <div class="card-body">
                                    <div class="row align-items-center mb-3">
                                        <div class="col-md-6"><label class="form-label mb-0">Next Visit Date</label></div>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <input type="date" class="form-control" name="next_visit">
                                                <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row align-items-center mb-3">
                                        <div class="col-md-6"><label class="form-label mb-0">Whether to Come on Empty Stomach?</label></div>
                                        <div class="col-md-6">
                                            <select class="form-select" name="empty_stomach" style="width:auto;">
                                                <option value="">Select</option>
                                                <option value="yes">Yes</option>
                                                <option value="no">No</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ACTION BUTTONS -->
                            <div class="d-flex justify-content-end gap-2 mt-3 mb-4">
                                <a href="docpat-detail-app.php?uin=<?php echo $appt['uin']; ?>" class="btn btn-light px-4">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4" name="end_consultation"
                                    onclick="return confirm('End this consultation and mark appointment as Completed?')">
                                    End Consultation
                                </button>
                            </div>

                        </form>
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
                    <a href="javascript:void(0)">IFE EMR</a>. Designed with
                    <span class="fa fa-heart text-danger"></span> by
                    <a href="javascript:void(0)">Ifeoluwa</a> All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    <!-- Medical History Modal -->
<div id="medical_history" class="modal fade">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header justify-content-between">
                <h5 class="modal-title">Medical History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php
                if(mysqli_num_rows($hist_result) > 0){
                    while($hist = mysqli_fetch_array($hist_result)){
                ?>
                <div class="d-flex align-items-start mb-4 pb-4 border-bottom">
                    <div class="avatar flex-shrink-0 bg-primary me-3">
                        <i class="ti ti-history fs-16"></i>
                    </div>
                    <div class="flex-fill">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="fw-semibold fs-14 mb-0"><?php echo $hist['complaint']; ?></h6>
                            <p class="fs-12 mb-0 text-muted"><?php echo date('jS M Y', strtotime($hist['date'])); ?></p>
                        </div>
                        <p class="fs-13 mb-1"><strong>Doctor:</strong> <?php echo $hist['doctor']; ?></p>
                        <p class="fs-13 mb-1"><strong>Medicine:</strong> <?php echo $hist['med_name']; ?> — <?php echo $hist['dosage']; ?>mg — <?php echo $hist['frequency']; ?></p>
                        <p class="fs-13 mb-1"><strong>Advice:</strong> <?php echo $hist['advice']; ?></p>
                        <p class="fs-13 mb-0"><strong>Follow Up:</strong> <?php echo $hist['follow_up'] ? date('jS M Y', strtotime($hist['follow_up'])) : 'N/A'; ?></p>
                    </div>
                </div>
                <?php
                    }
                } else {
                    echo '<p class="text-muted text-center">No previous consultation history found.</p>';
                }
                ?>
            </div>
        </div>
    </div>
</div>


    <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/plugins/bootstrap/js/popper.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/input-mask/jquery.mask.min.js"></script>
    <script src="assets/plugins/bootstrap5-typehead/autocomplete.js"></script>
    <script src="assets/js/typehead.js"></script>
    <script src="assets/plugins/select2/select2.full.min.js"></script>
    <script src="assets/js/form-validation.js"></script>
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
    // ADD MEDICATION ROW
    $(document).on('click', '#add_med_row', function () {
        var row = `
        <div class="row medication-row mb-2 align-items-center">
            <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
                <input class="form-control" name="med_name[]" placeholder="Medicine name">
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
                <div class="input-group">
                    <input type="text" class="form-control" name="med_dosage[]" placeholder="Dosage">
                    <span class="input-group-text">mg</span>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
                <div class="input-group">
                    <input type="text" class="form-control" name="med_duration[]" placeholder="Duration">
                    <span class="input-group-text">Days</span>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
                <select class="form-select" name="med_frequency[]">
                    <option value="">Frequency</option>
                    <option value="1-0-1">1-0-1</option>
                    <option value="1-0-0">1-0-0</option>
                    <option value="0-0-1">0-0-1</option>
                    <option value="1-1-1">1-1-1</option>
                </select>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
                <select class="form-select" name="med_timing[]">
                    <option value="">Timing</option>
                    <option value="Before Meal">Before Meal</option>
                    <option value="After Meal">After Meal</option>
                </select>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6 mb-2">
                <div class="d-flex gap-2">
                    <input class="form-control" name="med_instruction[]" placeholder="Instructions">
                    <a href="javascript:void(0);" class="remove-med btn btn-icon btn-soft-danger border-0 rounded-circle flex-shrink-0">
                        <i class="ti ti-trash"></i>
                    </a>
                </div>
            </div>
        </div>`;
        $('#medications_wrapper').append(row);
    });

    // REMOVE MEDICATION ROW
    $(document).on('click', '.remove-med', function () {
        $(this).closest('.medication-row').remove();
    });

    // Set footer year
    document.getElementById('year').textContent = new Date().getFullYear();

    // Show/hide lab fields based on Yes/No
$('#lab_required').on('change', function(){
    if($(this).val() === 'Yes'){
        $('#lab_name_div').show();
        $('#lab_result_type_div').show();
        $('#lab_expected_date_div').show();
        $('#lab_name').prop('required', true);
    } else {
        $('#lab_name_div').hide();
        $('#lab_result_type_div').hide();
        $('#lab_expected_date_div').hide();
        $('#lab_name').prop('required', false);
    }
});

// Show expected date only for Scheduled results
$(document).on('change', 'select[name="lab_result_type"]', function(){
    if($(this).val() === 'Scheduled'){
        $('#lab_expected_date_div').show();
    } else {
        $('#lab_expected_date_div').hide();
    }
});

// Show/hide lab fields
$('#lab_required').on('change', function(){
    if($(this).val() === 'Yes'){
        $('#lab_fields_div').show();
        $('#lab_name_select').prop('required', true);
    } else {
        $('#lab_fields_div').hide();
        $('#lab_name_select').prop('required', false);
        $('#custom_test_div').hide();
        $('#lab_name_custom').prop('required', false);
    }
});

// Show custom input when "Other" selected
$('#lab_name_select').on('change', function(){
    if($(this).val() === 'other'){
        $('#custom_test_div').show();
        $('#lab_name_custom').prop('required', true);
    } else {
        $('#custom_test_div').hide();
        $('#lab_name_custom').prop('required', false);
    }
});

// Show expected date only for Scheduled
$('#lab_result_type').on('change', function(){
    if($(this).val() === 'Scheduled'){
        $('#lab_expected_date_div').show();
    } else {
        $('#lab_expected_date_div').hide();
    }
});
    </script>
</body>
</html>