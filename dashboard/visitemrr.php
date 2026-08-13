<?php
include('staffsession_check.php');
include('db_conn.php');

$session_fullname = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : '';
$session_role     = isset($_SESSION['role']) ? $_SESSION['role'] : '';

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

// Get patient details
$pat_sql = "SELECT * FROM patientemr WHERE uin='" . mysqli_real_escape_string($conn, $appt['uin']) . "'";
$patient = mysqli_fetch_array(mysqli_query($conn, $pat_sql));

// Get vitals
$vital_sql = "SELECT * FROM vitalemr WHERE uin='" . mysqli_real_escape_string($conn, $appt['uin']) . "'";
$vitals = mysqli_fetch_array(mysqli_query($conn, $vital_sql));

// Get doctor details
$doc_sql = "SELECT * FROM staffemr WHERE fullname='" . mysqli_real_escape_string($conn, $appt['sed']) . "'";
$doctor  = mysqli_fetch_array(mysqli_query($conn, $doc_sql));
// Get doctor details
$doc_sql = "SELECT * FROM staffemr WHERE fullname='" . mysqli_real_escape_string($conn, $appt['doctor']) . "'";
$doctor  = mysqli_fetch_array(mysqli_query($conn, $doc_sql));

// Get medical history
$hist_sql    = "SELECT * FROM prescriptionemr WHERE uin='" . mysqli_real_escape_string($conn, $appt['uin']) . "' ORDER BY id DESC LIMIT 5";
$hist_result = mysqli_query($conn, $hist_sql);

// PROCESS END CONSULTATION
if(isset($_POST['end_consultation'])){
    $date          = date('Y-m-d');
    $patient_uin   = mysqli_real_escape_string($conn, $appt['uin']);
    $fullname      = mysqli_real_escape_string($conn, $appt['fullname']);
    $doctor_name   = mysqli_real_escape_string($conn, $appt['doctor']);

    $temperature   = mysqli_real_escape_string($conn, $_POST['temperature']);
    $pulse         = mysqli_real_escape_string($conn, $_POST['pulse']);
    $respiratory   = mysqli_real_escape_string($conn, $_POST['respiratory']);
    $spo2          = mysqli_real_escape_string($conn, $_POST['spo2']);
    $height        = mysqli_real_escape_string($conn, $_POST['height']);
    $weight        = mysqli_real_escape_string($conn, $_POST['weight']);
    $bmi           = mysqli_real_escape_string($conn, $_POST['bmi']);
    $bgt           = mysqli_real_escape_string($conn, $_POST['bgt']);
    $bsa           = mysqli_real_escape_string($conn, $_POST['bsa']);
    $bloodpressure = mysqli_real_escape_string($conn, $_POST['bloodpressure']);
    $complaint     = mysqli_real_escape_string($conn, $_POST['complaint']);
    $advice        = mysqli_real_escape_string($conn, $_POST['advice']);
    $follow_up     = mysqli_real_escape_string($conn, $_POST['follow_up']);
    $empty_stomach = mysqli_real_escape_string($conn, $_POST['empty_stomach']);

    // Save vitals
     // Save vitals
    $vital_sql = "UPDATE vitalemr  SET`date`='$date', uin='$uin', staff_name='$session_fullname', staff_dept='$session_role', fullname='$fullname', temperature='$temperature', pulse='$pulse', respiratory='$respiratory', spo2='$spo2', height='$height', `weight`='$weight', bmi='$bmi', bsa='$bsa', bgt='$bgt', bloodpressure='$bloodpressure' WHERE uin='$uin'";
    mysqli_query($conn, $vital_sql);

    // Save medications
    $med_names = $_POST['med_name'];
    $med_dos   = $_POST['med_dosage'];
    $med_dur   = $_POST['med_duration'];
    $med_freq  = $_POST['med_frequency'];
    $med_tim   = $_POST['med_timing'];
    $med_ins   = $_POST['med_instruction'];

    foreach($med_names as $k => $mn){
        if(!empty($mn)){
            $mn  = mysqli_real_escape_string($conn, $mn);
            $md  = mysqli_real_escape_string($conn, $med_dos[$k]);
            $mdu = mysqli_real_escape_string($conn, $med_dur[$k]);
            $mf  = mysqli_real_escape_string($conn, $med_freq[$k]);
            $mt  = mysqli_real_escape_string($conn, $med_tim[$k]);
            $mi  = mysqli_real_escape_string($conn, $med_ins[$k]);

            $pres_sql = "INSERT INTO prescriptionemr (`date`, appt_id, uin, fullname, doctor, complaint, advice, follow_up, empty_stomach, med_name, dosage, duration, frequency, timing, instruction)
                         VALUES ('$date','$appt_id','$patient_uin','$fullname','$doctor_name',
                         '" . mysqli_real_escape_string($conn, $_POST['complaint']) . "',
                         '" . mysqli_real_escape_string($conn, $_POST['advice']) . "',
                         '$follow_up','$empty_stomach','$mn','$md','$mdu','$mf','$mt','$mi')";
            mysqli_query($conn, $pres_sql);
        }
    }

    // Mark appointment as Completed
    mysqli_query($conn, "UPDATE appointmentemr SET status='Completed' WHERE id='$appt_id'");

    echo "<script>alert('Consultation completed successfully for $fullname.'); location.href='patient-details-appointments.php?uin=$patient_uin'</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Appointment Consultation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="assets/img/favicon.png">
    <script src="assets/js/theme-script.js"></script>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/plugins/simplebar/simplebar.min.css">
    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">
    <link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="assets/css/style.css" id="app-style">
</head>
<body>
<div class="main-wrapper">
    <?php include("docmenu.php"); ?>

    <div class="page-wrapper">
        <div class="content">

            <!-- Page Header -->
            <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
                <div class="breadcrumb-arrow">
                    <h4 class="mb-1">Consultation</h4>
                    <ol class="breadcrumb m-0 py-0">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="appointments.php">Appointments</a></li>
                        <li class="breadcrumb-item active">Consultation</li>
                    </ol>
                </div>
                <a href="patient-details-appointments.php?uin=<?php echo $appt['uin']; ?>" class="fw-medium d-flex align-items-center">
                    <i class="ti ti-arrow-left me-1"></i>Back to Appointments
                </a>
            </div>

            <!-- Basic Information -->
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Basic Information</h5>
                    <a href="#" class="fw-medium d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#medical_history">
                        View Medical History <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body">
                    <div class="row row-gap-3 align-items-center">
                        <div class="col-xxl-6 col-xl-5">
                            <div class="d-sm-flex align-items-center">
                                <a href="patient-details.php?uin=<?php echo $appt['uin']; ?>" class="avatar avatar-xxxl mb-3 mb-sm-0 me-sm-3 flex-shrink-0">
                                    <img src="patients/passport/<?php echo $patient ? $patient['passport'] : ''; ?>" alt="patient" class="rounded" style="width:80px;height:80px;object-fit:cover;">
                                </a>
                                <div>
                                    <span class="badge badge-soft-primary mb-1"><?php echo $patient ? $patient['type'] : ''; ?></span>
                                    <h6 class="mb-1"><a href="patient-details.php?uin=<?php echo $appt['uin']; ?>"><?php echo $appt['fullname']; ?></a></h6>
                                    <p class="mb-1">Appointment ID: #<?php echo $appt['id']; ?></p>
                                    <p class="mb-0 text-muted"><?php echo $appt['uin']; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-7">
                            <div class="p-3 bg-light rounded">
                                <div class="row row-gap-2">
                                    <div class="col-sm-4">
                                        <h6 class="fs-14 fw-semibold mb-1">Age / Gender</h6>
                                        <p class="fs-13 mb-0"><?php echo $patient ? $patient['age'] . ' Yrs / ' . $patient['gender'] : ''; ?></p>
                                    </div>
                                    <div class="col-sm-4">
                                        <h6 class="fs-14 fw-semibold mb-1">Doctor</h6>
                                        <p class="fs-13 mb-0"><?php echo $appt['doctor']; ?></p>
                                    </div>
                                    <div class="col-sm-4">
                                        <h6 class="fs-14 fw-semibold mb-1">Appointment Date</h6>
                                        <p class="fs-13 mb-0"><?php echo date('jS M Y', strtotime($appt['date'])); ?></p>
                                    </div>
                                    <div class="col-sm-4">
                                        <h6 class="fs-14 fw-semibold mb-1">Consultation Mode</h6>
                                        <p class="fs-13 mb-0"><?php echo $appt['consultation_mode']; ?></p>
                                    </div>
                                    <div class="col-sm-4">
                                        <h6 class="fs-14 fw-semibold mb-1">Blood Group</h6>
                                        <p class="fs-13 mb-0"><?php echo $patient ? $patient['bloodgroup'] : ''; ?></p>
                                    </div>
                                    <div class="col-sm-4">
                                        <h6 class="fs-14 fw-semibold mb-1">Reason</h6>
                                        <p class="fs-13 mb-0"><?php echo $appt['reason']; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <form action="appointment-consultation.php?id=<?php echo $appt_id; ?>&uin=<?php echo $uin; ?>" method="post">

            <!-- Vitals -->
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Vitals</h5></div>
                <div class="card-body">
                    <div class="row gx-3">
                        <div class="col-xl-4 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Temperature<span class="text-danger ms-1">*</span></label>
                                <div class="input-group"><input type="text" value="<?php echo $vitals['temperature'];?>" name="temperature" class="form-control"><span class="input-group-text">F</span></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Pulse<span class="text-danger ms-1">*</span></label>
                                <div class="input-group"><input type="text" value="<?php echo $vitals['pulse'];?>" name="pulse" class="form-control"><span class="input-group-text">mmHg</span></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Respiratory Rate<span class="text-danger ms-1">*</span></label>
                                <div class="input-group"><input type="text" value="<?php echo $vitals['respiratory'];?>" name="respiratory" class="form-control"><span class="input-group-text">rpm</span></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">SPO2<span class="text-danger ms-1">*</span></label>
                                <div class="input-group"><input type="text" value="<?php echo $vitals['spo2'];?>" name="spo2" class="form-control"><span class="input-group-text">%</span></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Height<span class="text-danger ms-1">*</span></label>
                                <div class="input-group"><input type="text" value="<?php echo $vitals['height'];?>" name="height" class="form-control"><span class="input-group-text">cm</span></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Weight<span class="text-danger ms-1">*</span></label>
                                <div class="input-group"><input type="text" value="<?php echo $vitals['weight'];?>" name="weight" class="form-control"><span class="input-group-text">Kg</span></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">BMI<span class="text-danger ms-1">*</span></label>
                                <div class="input-group"><input type="text" value="<?php echo $vitals['bmi'];?>" name="bmi" class="form-control"><span class="input-group-text">kg/cm</span></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">BGT<span class="text-danger ms-1">*</span></label>
                                <div class="input-group"><input type="text" value="<?php echo $vitals['bgt'];?>" name="bgt" class="form-control"><span class="input-group-text">MG</span></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">BSA<span class="text-danger ms-1">*</span></label>
                                <div class="input-group"><input type="text" value="<?php echo $vitals['bsa'];?>" name="bsa" class="form-control"><span class="input-group-text">M</span></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Blood Pressure<span class="text-danger ms-1">*</span></label>
                                <div class="input-group"><input type="text" value="<?php echo $vitals['bloodpressure'];?>" name="bloodpressure" class="form-control"><span class="input-group-text">mmHg</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Complaint -->
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Complaint</h5></div>
                <div class="card-body">
                    <input type="text" name="complaint" class="form-control" placeholder="Enter complaints separated by comma">
                    <p class="mb-0 mt-1 fs-13">Enter value separated by comma</p>
                </div>
            </div>

            <!-- Medications -->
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
                    <div id="med_wrapper">
                        <div class="row med-row mb-2 align-items-center">
                            <div class="col-xl-2 col-md-4 mb-2">
                                <input class="form-control" name="med_name[]" placeholder="Medicine">
                            </div>
                            <div class="col-xl-2 col-md-4 mb-2">
                                <div class="input-group"><input type="text" class="form-control" name="med_dosage[]" placeholder="Dosage"><span class="input-group-text">mg</span></div>
                            </div>
                            <div class="col-xl-2 col-md-4 mb-2">
                                <div class="input-group"><input type="text" class="form-control" name="med_duration[]" placeholder="Duration"><span class="input-group-text">Days</span></div>
                            </div>
                            <div class="col-xl-2 col-md-4 mb-2">
                                <select class="form-select" name="med_frequency[]">
                                    <option value="">Frequency</option>
                                    <option value="1-0-1">1-0-1</option>
                                    <option value="1-0-0">1-0-0</option>
                                    <option value="0-0-1">0-0-1</option>
                                    <option value="1-1-1">1-1-1</option>
                                </select>
                            </div>
                            <div class="col-xl-2 col-md-4 mb-2">
                                <select class="form-select" name="med_timing[]">
                                    <option value="">Timing</option>
                                    <option value="Before Meal">Before Meal</option>
                                    <option value="After Meal">After Meal</option>
                                </select>
                            </div>
                            <div class="col-xl-2 col-md-4 mb-2">
                                <input class="form-control" name="med_instruction[]" placeholder="Instructions">
                            </div>
                        </div>
                    </div>
                    <a href="javascript:void(0);" id="add_med" class="link-primary fw-medium">
                        <i class="ti ti-plus me-1"></i>Add New
                    </a>
                </div>
            </div>

            <!-- Advice -->
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Advice</h5></div>
                <div class="card-body pb-1">
                    <input type="text" name="advice" class="form-control" placeholder="Enter advice for patient">
                </div>
            </div>

            <!-- Follow Up -->
            <div class="card mb-0">
                <div class="card-header"><h5 class="mb-0">Follow Up</h5></div>
                <div class="card-body pb-1">
                    <div class="row gx-3 align-items-center">
                        <div class="col-md-6">
                            <div class="mb-md-3">
                                <label class="form-label mb-md-0">Next Visit Date</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <input type="date" name="follow_up" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-md-3">
                                <label class="form-label mb-md-0">Whether to Come on Empty Stomach?</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <select class="select" name="empty_stomach">
                                    <option value="">Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 mt-4 justify-content-end">
                <a href="patient-details-appointments.php?uin=<?php echo $appt['uin']; ?>" class="btn btn-white">Cancel</a>
                <button type="submit" name="end_consultation" class="btn btn-primary"
                    onclick="return confirm('End this consultation and mark appointment as Completed?')">
                    <i class="ti ti-check me-1"></i>End Consultation
                </button>
            </div>

            </form>

        </div>

        <footer class="footer text-center">
            <p class="mb-0 text-dark"><script>document.write(new Date().getFullYear())</script> &copy; <a href="javascript:void(0);" class="link-primary">FIA EMR</a></p>
        </footer>
    </div>
</div>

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

<!-- Scripts -->
<script src="assets/js/jquery-3.7.1.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/plugins/simplebar/simplebar.min.js"></script>
<script src="assets/js/moment.min.js"></script>
<script src="assets/plugins/flatpickr/flatpickr.min.js"></script>
<script src="assets/plugins/select2/js/select2.min.js"></script>
<script src="assets/js/theme-script.js"></script>
<script src="assets/js/script.js"></script>

<script>
// ADD MEDICATION ROW
$(document).on('click', '#add_med', function(){
    var row = `
    <div class="row med-row mb-2 align-items-center">
        <div class="col-xl-2 col-md-4 mb-2">
            <input class="form-control" name="med_name[]" placeholder="Medicine">
        </div>
        <div class="col-xl-2 col-md-4 mb-2">
            <div class="input-group"><input type="text" class="form-control" name="med_dosage[]" placeholder="Dosage"><span class="input-group-text">mg</span></div>
        </div>
        <div class="col-xl-2 col-md-4 mb-2">
            <div class="input-group"><input type="text" class="form-control" name="med_duration[]" placeholder="Duration"><span class="input-group-text">Days</span></div>
        </div>
        <div class="col-xl-2 col-md-4 mb-2">
            <select class="form-select" name="med_frequency[]">
                <option value="">Frequency</option>
                <option value="1-0-1">1-0-1</option>
                <option value="1-0-0">1-0-0</option>
                <option value="0-0-1">0-0-1</option>
                <option value="1-1-1">1-1-1</option>
            </select>
        </div>
        <div class="col-xl-2 col-md-4 mb-2">
            <select class="form-select" name="med_timing[]">
                <option value="">Timing</option>
                <option value="Before Meal">Before Meal</option>
                <option value="After Meal">After Meal</option>
            </select>
        </div>
        <div class="col-xl-2 col-md-4 mb-2">
            <div class="d-flex gap-2">
                <input class="form-control" name="med_instruction[]" placeholder="Instructions">
                <a href="javascript:void(0);" class="remove-med btn btn-icon btn-soft-danger border-0 rounded-circle flex-shrink-0">
                    <i class="ti ti-trash"></i>
                </a>
            </div>
        </div>
    </div>`;
    $('#med_wrapper').append(row);
});

$(document).on('click', '.remove-med', function(){
    $(this).closest('.med-row').remove();
});
</script>
</body>
</html>