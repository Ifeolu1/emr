<?php
include('staffsession_check.php');
include('db_conn.php');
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
    <title>Lab Results</title>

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
    include("labmenu.php");
    ?>

    <!--app-content open-->
    <div class="main-content app-content mt-0">
        <div class="side-app">

            <!-- CONTAINER -->
            <div class="main-container container-fluid">

                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Lab Results</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Lab Results</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="labdash.php" style="color:#077CC0">Home</a></li>
                        </ol>
                    </div>
            </div>
                </div>
                <!-- PAGE-HEADER END -->
                <!-- ROW -->

                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Total Lab Results <span class="badge bg-danger ms-2"><?php
                                                        include("db_conn.php");
                                                        $sql="SELECT COUNT(*) AS TotalLab FROM labemr";
                                                        $result=mysqli_query($conn, $sql);
                                                        while($row=mysqli_fetch_array($result)){
                                                        ?><?php echo $row['TotalLab']; ?></span></h5><?php };?></span></h3>
                            </div>

                             
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">Patient Name</th>
                                                <th class="border-bottom-0">Doctor</th>
                                                <th class="border-bottom-0">Department</th>
                                                <th class="border-bottom-0">Test Name</th>
                                                <th class="border-bottom-0">Result Type</th>
                                                <th class="border-bottom-0">Expected Date</th>
                                                <th class="border-bottom-0">Requested Date</th>
                                                <th class="border-bottom-0">Status</th>
                                                <th class="border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                  <tbody>
    <?php
include("db_conn.php");
$sql    = "SELECT * FROM labemr ORDER BY date DESC";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    $count = 1;
    while($row = mysqli_fetch_array($result)){

        // Status badge
        if($row['status'] == 'pending'){
            $badge = '<span class="badge bg-warning">Pending</span>';
        } elseif($row['status'] == 'inprogress'){
            $badge = '<span class="badge bg-info">In Progress</span>';
        } elseif($row['status'] == 'completed'){
            $badge = '<span class="badge bg-success">Completed</span>';
        } else {
           
        if($row['status'] == 'completed' && !empty($row['result_file'])){
    echo '<br><a href="' . $row['result_file'] . '" target="_blank" class="btn btn-xs btn-sm bg-success mt-1">
        <i class="ti ti-file me-1"></i>View Result
    </a>';
}$badge = '<span class="badge bg-secondary">'.$row['status'].'</span>';
        }
        ?>
        <tr>
            <td><?php echo $count++; ?></td>

            <!-- Patient -->
            <td style="min-width:180px">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="fs-14 mb-0 fw-medium"><?php echo $row['fullname']; ?></h6>
                        <small class="text-muted"><?php echo $row['uin']; ?></small>
                    </div>
                </div>
            </td>

            <td><?php echo htmlspecialchars($row['staff_name']); ?></td>
            <td><?php echo htmlspecialchars($row['staff_role']); ?></td>
            <td><strong><?php echo htmlspecialchars($row['lab_name']); ?></strong></td>
            <td><?php echo $row['result_type'] ;'Instant'; ?></td>

            <td>
                <?php if(!empty($row['expected_date']) && $row ['expected_date'] != '0000-00-00'){
                 echo date('jS M Y', strtotime($row['expected_date']));  } else {
                    echo '<span class="text-muted">Instant</span>';
                }
                ?>
            </td>
            <td><?php echo date('jS M Y', strtotime($row['date'])); ?></td>
            <td>
    <?php echo $badge; ?>
    <?php if($row['status'] == 'completed' && !empty($row['result_file'])): ?>
        <br>
        <a href="<?php echo $row['result_file']; ?>" 
           target="_blank" 
           class="btn btn-sm badge-soft-success mt-1 fs-12">
            <i class="ti ti-file me-1"></i>View Result
        </a>
    <?php endif; ?>
    <?php if(!empty($row['result_notes'])): ?>
        <br><small class="text-muted"><?php echo htmlspecialchars($row['result_notes']); ?></small>
    <?php endif; ?>
</td>

            <!-- Action -->
            <td>
                <div class="dropdown">
                    <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fe fe-calendar me-2"></i> Action
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item update-lab-status" href="#"
                            data-id="<?php echo $row['id']; ?>"
                           data-status="inprogress">
                            <i class="ti ti-loader me-1"></i> Mark In Progress
                        </a>
                        
                        <a class="dropdown-item open-complete-modal" href="#"
                             data-id="<?php echo $row['id']; ?>"
   data-name="<?php echo htmlspecialchars($row['fullname']); ?>"
   data-test="<?php echo htmlspecialchars($row['lab_name']); ?>">
                            <i class="ti ti-check me-1"></i> Mark Completed
                        </a>
                    </div>
                </div>
            </td>
        </tr>
        < <?php
    }
} else {
    echo '<tr><td colspan="10" class="text-center text-muted py-4">No lab results found</td></tr>';
}
?>
</tbody>
                                    </table>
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
    </div>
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

    <!-- Start view Modal -->
    <div id="view_modal" class="modal fade">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header justify-content-between">
                    <h5 class="modal-title">View Report</h5>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="ti ti-circle-x-filled"></i></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-center justify-content-between invoice-logo flex-wrap gap-2 mb-4">
                        <img src="assets/img/logo-dark.svg" class="logo-white" alt="invoice logo">
                        <img src="assets/img/logo.svg" class="logo-dark" alt="invoice logo">
                    </div>
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                        <div>
                            <h6 class="mb-2">Dream’s Medical Center</h6>
                            <p class="mb-1 text-dark fw-medium">Dr. Sandy Maria</p>
                            <p class="fs-13 mb-0">MD Aerologist. MBBS,MS</p>
                        </div>
                        <div class="text-lg-end">
                            <p class="mb-1"><span class="text-dark fw-medium">Test Type : </span>CBC</p>
                            <p class="mb-1"><span class="text-dark fw-medium">Collected On: </span>25 Jan 2024, 10:00 AM</p>
                            <p class="mb-0"><span class="text-dark fw-medium">Reported On: </span>25 Jan 2024, 11:00 AM</p>
                        </div>
                    </div>
                    <h6 class="mb-2">Patient Details</h6>
                    <div class="mb-4 bg-light rounded p-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <h6 class="fs-14 fw-medium mb-0">M. Reyan Verol</h6>
                        <div class="d-flex align-items-center gap-3">
                            <p class="mb-0">28Y /  Male</p>
                            <p class="mb-0">Blood : O+ve</p>
                            <p class="mb-0">Type : Outpatient</p>
                        </div>
                    </div>
                    <h6 class="mb-2">Complete Blood Count(CBC)</h6>
                    <div class="table-responsive table-nowrap mb-4">
                        <table class="table mb-0 rounded border">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-white">Investigation</th>
                                    <th class="text-white">Result</th>
                                    <th class="text-white">Reference Value</th>
                                    <th class="text-white">Unit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4"><h6 class="mb-0 fs-14 fw-semibold">Differntial WBC Count</h6></td>
                                </tr>
                                <tr>
                                    <td>Neutrophils</td>
                                    <td>75</td>
                                    <td>50 - 62</td>
                                    <td>%</td>
                                </tr>
                                <tr>
                                    <td>Lymphocytes</td>
                                    <td>90</td>
                                    <td>20 - 40</td>
                                    <td>%</td>
                                </tr>
                                <tr>
                                    <td>Eosinophils</td>
                                    <td>60</td>
                                    <td>00 - 06</td>
                                    <td>%</td>
                                </tr>
                                <tr>
                                    <td>Monocytes</td>
                                    <td>60</td>
                                    <td>00 - 10</td>
                                    <td>%</td>
                                </tr>
                                <tr>
                                    <td>Basophils</td>
                                    <td>95</td>
                                    <td>00 - 02</td>
                                    <td>%</td>
                                </tr>
                                <tr>
                                    <td colspan="4"><h6 class="mb-0 fs-14 fw-semibold">Platelet Count</h6></td>
                                </tr>
                                <tr>
                                    <td>Platelet Count</td>
                                    <td>150000</td>
                                    <td>150000 - 410000</td>
                                    <td>cumm</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                        <div>
                            <img src="assets/img/icons/qr-code.svg" alt="qr-code">
                        </div>
                        <div class="text-end">
                            <div class="mb-1 signature"><img src="assets/img/icons/signature.svg" alt="sign"></div>
                            <p class="mb-0">Authorized Sign</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End view Modal -->

    

<!-- View Result Modal -->
<div class="modal fade" id="view_result_modal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header justify-content-between">
                <h5 class="modal-title fw-bold">Lab Result Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Header -->
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
                    <div>
                        <h6 class="mb-1 fw-bold">FIA Medical Center</h6>
                        <p class="mb-0 fs-13 text-muted" id="vr_doctor"></p>
                        <p class="mb-0 fs-13 text-muted" id="vr_department"></p>
                    </div>
                    <div class="text-end">
                        <p class="mb-1 fs-13">
                            <span class="text-dark fw-medium">Requested: </span>
                            <span id="vr_requested"></span>
                        </p>
                        <p class="mb-0 fs-13">
                            <span class="text-dark fw-medium">Completed: </span>
                            <span id="vr_completed" class="text-success fw-semibold"></span>
                        </p>
                    </div>
                </div>

                <!-- Patient strip -->
                <div class="bg-light rounded p-3 d-flex align-items-center gap-3 mb-4">
                    <span class="avatar avatar-sm bg-success rounded-circle text-white fw-bold" id="vr_avatar"></span>
                    <div>
                        <h6 class="mb-0 fw-semibold" id="vr_name"></h6>
                        <small class="text-muted" id="vr_uin"></small>
                    </div>
                    <span class="badge badge-soft-success ms-auto">Completed</span>
                </div>

                <!-- Test info -->
                <div class="mb-3">
                    <h6 class="fw-semibold mb-2">Test Name</h6>
                    <div class="bg-light rounded p-3">
                        <p class="mb-0 fw-medium fs-15" id="vr_test"></p>
                    </div>
                </div>

                <!-- Result Notes -->
                <div class="mb-3" id="vr_note_section">
                    <h6 class="fw-semibold mb-2">Result Notes</h6>
                    <div class="bg-light rounded p-3">
                        <p class="mb-0 fs-14" id="vr_note"></p>
                    </div>
                </div>

                <!-- Result File -->
                <div id="vr_file_section">
                    <h6 class="fw-semibold mb-2">Result Document</h6>
                    <a id="vr_file_link" href="#" target="_blank"
                       class="btn btn-outline-success d-inline-flex align-items-center gap-2">
                        <i class="ti ti-file-download"></i>Download / View Result File
                    </a>
                </div>
                <div id="vr_no_file" class="text-muted fs-13" style="display:none;">
                    No result file was uploaded for this test.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

    <!-- Complete Lab Modal -->
<div class="modal fade" id="complete_lab_modal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-check-circle me-2 text-success"></i>Complete Lab Test
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="complete_lab_form" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="lab_id" id="complete_lab_id">

                    <!-- Summary strip -->
                    <div class="p-3 bg-light rounded mb-3 border">
                        <div class="row g-2">
                            <div class="col-sm-4">
                                <small class="text-muted d-block">Patient</small>
                                <p class="fw-semibold mb-0 fs-14" id="complete_lab_patient"></p>
                            </div>
                            <div class="col-sm-4">
                                <small class="text-muted d-block">UIN</small>
                                <p class="fw-semibold mb-0 fs-14" id="complete_lab_uin"></p>
                            </div>
                            <div class="col-sm-4">
                                <small class="text-muted d-block">Test</small>
                                <p class="fw-semibold mb-0 fs-14 text-primary" id="complete_lab_test"></p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Completion Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="completed_date" class="form-control" required
                               value="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Result Notes / Findings</label>
                        <textarea name="result_notes" class="form-control" rows="4"
                                  placeholder="Enter test findings, observations or notes..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Upload Result File
                            <span class="text-muted fs-12 fw-normal">(PDF, JPG, PNG — Max 5MB)</span>
                        </label>
                        <input type="file" name="result_file" class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Leave empty if no file to attach</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="ti ti-check me-1"></i>Submit & Mark Completed
                    </button>
                </div>
            </form>
        </div>
    </div>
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
// View result modal
$(document).on('click', '.view-result-btn', function(){
    var d = $(this).data();
    $('#vr_name').text(d.name);
    $('#vr_avatar').text(d.name.charAt(0).toUpperCase());
    $('#vr_uin').text('UIN: ' + d.uin);
    $('#vr_test').text(d.test);
    $('#vr_doctor').text(d.doctor);
    $('#vr_department').text(d.department);
    $('#vr_requested').text(d.requested);
    $('#vr_completed').text(d.completed);

    if(d.note && d.note.trim() !== ''){
        $('#vr_note').text(d.note);
        $('#vr_note_section').show();
    } else {
        $('#vr_note_section').hide();
    }

    if(d.file && d.file.trim() !== ''){
        $('#vr_file_link').attr('href', d.file);
        $('#vr_file_section').show();
        $('#vr_no_file').hide();
    } else {
        $('#vr_file_section').hide();
        $('#vr_no_file').show();
    }
});

// Open complete modal — populate all fields
$(document).on('click', '.open-complete-modal', function(){
    $('#complete_lab_id').val($(this).data('id'));
    $('#complete_lab_patient').text($(this).data('name'));
    $('#complete_lab_uin').text($(this).data('uin'));
    $('#complete_lab_test').text($(this).data('test'));
});

// Submit complete form
$(document).on('submit', '#complete_lab_form', function(e){
    e.preventDefault();
    var $btn = $(this).find('[type="submit"]');
    $btn.prop('disabled', true).html('<i class="ti ti-loader me-1"></i>Submitting...');
    $.ajax({
        url: 'complete_lab.php',
        type: 'POST',
        data: new FormData(this),
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response){
            $('#complete_lab_modal').modal('hide');
            if(response.success){
                alert('Lab test marked as completed successfully!');
                location.reload();
            } else {
                alert('Error: ' + response.message);
                $btn.prop('disabled', false).html('<i class="ti ti-check me-1"></i>Submit & Mark Completed');
            }
        },
        error: function(xhr){
            alert('Server error: ' + xhr.responseText);
            $btn.prop('disabled', false).html('<i class="ti ti-check me-1"></i>Submit & Mark Completed');
        }
    });
});

// Mark in progress
$(document).on('click', '.mark-inprogress', function(e){
    e.preventDefault();
    var id        = $(this).data('id');
    var $row      = $(this).closest('tr');
    var $startBtn = $(this);

    if(confirm('Mark this test as In Progress?')){
        $.ajax({
            url: 'update_lab_status.php',
            type: 'POST',
            data: { id: id, status: 'inprogress' },
            dataType: 'json',
            success: function(response){
                if(response.success && response.updated > 0){
                    // Replace Start with a static "In Progress" label
                    $startBtn.html('<i class="ti ti-loader-2 me-1"></i> In Progress')
                             .addClass('disabled pe-none text-muted')
                             .removeClass('mark-inprogress');

                    // Add badge on the row
                    $row.find('td:first').append(
                        ' <span class="badge bg-warning text-dark ms-1">In Progress</span>'
                    );
                } else {
                    alert(response.message || 'Already in progress.');
                }
            },
            error: function(xhr){
                alert('Server error: ' + xhr.responseText);
            }
        });
    }
});
</script>
    
</body>

</html>