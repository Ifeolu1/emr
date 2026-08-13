<?php
include('staffsession_check.php');
include('db_conn.php');
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, trim($_GET['q'])) : '';

$where = "WHERE l.status = 'inprogress'";
if($search) $where .= " AND (l.fullname LIKE '%$search%'
                          OR l.lab_name LIKE '%$search%'
                          OR l.uin LIKE '%$search%'
                          OR l.staff_role LIKE '%$search%')";

$result = mysqli_query($conn,
    "SELECT l.*, p.passport FROM labemr l
     LEFT JOIN patientemr p ON p.uin = l.uin
     $where ORDER BY l.id ASC");
$total = mysqli_num_rows($result);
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
    <title>In Progress Lab Tests</title>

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
                    <h1 class="page-title">In Progress Lab Tests</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">In Progress Tests</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="labdash.php" style="color:#077CC0">Home</a></li>
                        </ol>
                    </div>

                </div>
                <!-- PAGE-HEADER END -->

                 <!-- Search -->
            <form method="GET" class="mb-3">
                <div class="input-group" style="max-width:600px;">
                    <span class="input-group-text bg-white">
                        <i class="ti ti-search text-muted"></i>
                    </span>
                    <input type="text" name="q" class="form-control border-start-0"
                           placeholder="Search patient, test name, UIN, doctor..."
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if($search): ?>
                    <a href="inprogress-tests.php" class="btn btn-outline-secondary">
                        <i class="ti ti-x me-1"></i>Clear
                    </a>
                    <?php endif; ?>
                </div>
            </form>

                <!-- ROW -->

                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">In Progress Tests <span class="badge bg-danger ms-2"><?php echo $total; ?></span><br>
                            <span class="fs-13 text-muted">These tests have been started</span></h3>
                            
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                                <th class="border-bottom-0">ID</th>
                                                <th class="border-bottom-0">Patient</th>
                                                <th class="border-bottom-0">Doctor</th>
                                                <th class="border-bottom-0">Department</th>
                                                <th class="border-bottom-0">Test Name</th>
                                                <th class="border-bottom-0">Result Type</th>
                                                <th class="border-bottom-0">Expected Date</th>
                                                <th class="border-bottom-0">Requested Date</th>
                                                <th class="border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                          <tbody>
    <?php if($total > 0): ?>
        <?php
        $c = 1;
        while($lr = mysqli_fetch_assoc($result)):
            $is_overdue = (!empty($lr['expected_date'])
                && $lr['expected_date'] != '0000-00-00'
                && strtotime($lr['expected_date']) < time());
        ?>
        <tr>
            <td><?php echo $c++; ?></td>
            <td style="min-width:180px">
                <div class="d-flex align-items-center gap-2">
                    <?php if(!empty($lr['passport'])): ?>
                    <img src="passport/<?php echo $lr['passport']; ?>"
                         style="width:36px;height:36px;object-fit:cover;border-radius:50%;flex-shrink:0"
                         onerror="this.style.display='none'">
                    <?php else: ?>
                    <span class="avatar avatar-sm bg-warning rounded-circle text-white fw-bold" style="flex-shrink:0">
                        <?php echo strtoupper(substr($lr['fullname'],0,1)); ?>
                    </span>
                    <?php endif; ?>
                    <div style="min-width:0">
                        <h6 class="mb-0 fs-14 fw-medium text-truncate" style="max-width:140px"
                            title="<?php echo htmlspecialchars($lr['fullname']); ?>">
                            <?php echo htmlspecialchars($lr['fullname']); ?>
                        </h6>
                        <small class="text-muted"><?php echo $lr['uin']; ?></small>
                    </div>
                </div>
            </td>
            <td><?php echo htmlspecialchars($lr['staff_name']); ?></td>
            <td><?php echo htmlspecialchars($lr['staff_role']); ?></td>
            <td>
                <strong><?php echo htmlspecialchars($lr['lab_name']); ?></strong>
                <?php if($is_overdue): ?>
                <br><span class="badge bg-danger fs-11">Overdue</span>
                <?php endif; ?>
            </td>
            <td>
                <?php if($lr['result_type'] == 'Instant'): ?>
                <span class="badge bg-success">Instant</span>
                <?php else: ?>
                <span class="badge bg-info">Scheduled</span>
                <?php endif; ?>
            </td>
            <td>
                <?php if(!empty($lr['expected_date']) && $lr['expected_date'] != '0000-00-00'): ?>
                <span class="<?php echo $is_overdue ? 'text-danger fw-semibold' : ''; ?>">
                    <?php echo date('jS M Y', strtotime($lr['expected_date'])); ?>
                </span>
                <?php else: ?>
                <span class="text-muted">—</span>
                <?php endif; ?>
            </td>
            <td><?php echo date('jS M Y', strtotime($lr['date'])); ?></td>
            <td>
                <div class="dropdown">
                    <button type="button" class="btn btn-warning btn-pill btn-se dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fe fe-calendar me-2"></i> Action
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item mark-pending" href="#" data-id="<?php echo $lr['id']; ?>">
                            <i class="ti ti-arrow-left me-1"></i> Revert
                        </a>
                        <a class="dropdown-item open-complete-modal" href="#"
                            data-id="<?php echo $lr['id']; ?>"
                            data-name="<?php echo htmlspecialchars($lr['fullname']); ?>"
                            data-test="<?php echo htmlspecialchars($lr['lab_name']); ?>"
                            data-uin="<?php echo $lr['uin']; ?>"
                            data-doctor="<?php echo htmlspecialchars($lr['staff_role']); ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#complete_lab_modal">
                            <i class="ti ti-circle-check me-1"></i> Done
                        </a>
                    </div>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>

    <?php else: ?>
        <tr>
            <td colspan="9" class="text-center py-5">
                <span class="avatar avatar-xl bg-info rounded-circle mb-3 d-inline-flex align-items-center justify-content-center">
                    <i class="ti ti-loader fs-32 text-white"></i>
                </span>
                <h5 class="fw-semibold">Nothing In Progress</h5>
                <p class="text-muted mb-0">
                    <?php echo $search ? 'No in-progress tests match your search.' : 'No tests are currently being processed.'; ?>
                </p>
                <a href="pending-tests.php" class="btn btn-warning mt-3">
                    <i class="ti ti-clock me-1"></i> View Pending Tests
                </a>
            </td>
        </tr>
    <?php endif; ?>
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

    <!-- Complete Lab Modal -->
<?php include('complete_modal.php'); ?>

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
            url: 'update_lab_statuss.php',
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

<?php include('lab_scripts.php'); ?>
</script>
    
</body>

</html>