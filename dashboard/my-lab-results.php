<?php
include('staffsession_check.php');
include('db_conn.php');

function h($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// ── Total count ─────────────────────────────────────────────────────────
$count_result = mysqli_query($conn, "SELECT COUNT(*) AS TotalLab FROM labemr");
$count_row    = mysqli_fetch_assoc($count_result);
$total_labs   = (int) ($count_row['TotalLab'] ?? 0);

// ── Lab results ────────────────────────────────────────────────────────
$result = mysqli_query($conn, "SELECT * FROM labemr ORDER BY date DESC");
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

    <?php include("docmenu.php"); ?>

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
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Lab Results</li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                <!-- ROW -->
                <div class="row row-sm">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Lab Results <span class="badge bg-danger ms-2"><?php echo $total_labs; ?></span></h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered key-buttons border-bottom">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0">Id</th>
                                                <th class="border-bottom-0">Patient</th>
                                                <th class="border-bottom-0">Doctor</th>
                                                <th class="border-bottom-0">Department</th>
                                                <th class="border-bottom-0">Test Name</th>
                                                <th class="border-bottom-0">Result Type</th>
                                                <th class="border-bottom-0">Expected Date</th>
                                                <th class="border-bottom-0">Requested Date</th>
                                                <th class="border-bottom-0">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
<?php
if (mysqli_num_rows($result) > 0) {
    $count = 1;
    while ($row = mysqli_fetch_assoc($result)) {

        switch ($row['status']) {
            case 'pending':
                $badge = '<span class="badge text-white px-2 py-1" style="background:#f0ad4e; border-radius:14px;">Pending</span>';
                break;
            case 'inprogress':
                $badge = '<span class="badge text-white px-2 py-1" style="background:#0d6efd; border-radius:14px;">In Progress</span>';
                break;
            case 'completed':
                $badge = '<span class="badge text-white px-2 py-1" style="background:#28a745; border-radius:14px;">Completed</span>';
                break;
            default:
                $badge = '<span class="badge text-white px-2 py-1" style="background:#6c757d; border-radius:14px;">' . h($row['status']) . '</span>';
        }
?>
                                            <tr>
                                                <td><?php echo $count++; ?></td>
                                                <td style="min-width:160px;">
                                                    <h6 class="fs-14 mb-0 fw-medium"><?php echo h($row['fullname']); ?></h6>
                                                    <small class="text-muted"><?php echo h($row['uin']); ?></small>
                                                </td>
                                                <td><?php echo h($row['staff_name']); ?></td>
                                                <td><?php echo h($row['staff_role']); ?></td>
                                                <td><?php echo h($row['lab_name']); ?></td>
                                                <td><?php echo h($row['result_type'] ?: 'Instant'); ?></td>
                                                <td>
                                                    <?php
                                                    if (!empty($row['expected_date']) && $row['expected_date'] != '0000-00-00') {
                                                        echo date('jS M Y', strtotime($row['expected_date']));
                                                    } else {
                                                        echo '<span class="text-muted">Instant</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td><?php echo !empty($row['date']) ? date('jS M Y', strtotime($row['date'])) : '—'; ?></td>
                                                <td>
                                                    <?php echo $badge; ?>
                                                </td>
                                            </tr>
<?php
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
    // Open complete modal
    $(document).on('click', '.open-complete-modal', function(){
        var id   = $(this).data('id');
        var name = $(this).data('name');
        var test = $(this).data('test');
        $('#complete_lab_id').val(id);
        $('#complete_lab_patient').text(name);
        $('#complete_lab_test').text(test);
        $('#complete_lab_modal').modal('show');
    });

    // Submit complete form
    $(document).on('submit', '#complete_lab_form', function(e){
        e.preventDefault();

        var $btn = $(this).find('[type="submit"]');
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i>Submitting...');

        var formData = new FormData(this);

        $.ajax({
            url: 'complete_lab.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response){
                if(response.success){
                    $('#complete_lab_modal').modal('hide');
                    alert('Lab result marked as completed!');
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                    $btn.prop('disabled', false).html('<i class="fa fa-check me-1"></i>Submit & Mark Completed');
                }
            },
            error: function(xhr){
                alert('Server error: ' + xhr.responseText);
                $btn.prop('disabled', false).html('<i class="fa fa-check me-1"></i>Submit & Mark Completed');
            }
        });
    });

    // Mark In Progress
    $(document).on('click', '.update-lab-status', function(){
        var id     = $(this).data('id');
        var status = $(this).data('status');
        if(confirm('Mark as In Progress?')){
            $.ajax({
                url: 'update_lab_status.php',
                type: 'POST',
                data: { id: id, status: status },
                success: function(){ location.reload(); },
                error: function(xhr){ alert('Server error: ' + xhr.responseText); }
            });
        }
    });

    // Delete lab — open confirmation modal first
    $(document).on('click', '.delete-lab', function(){
        $('#delete_lab_id').val($(this).data('id'));
        $('#delete_lab_modal').modal('show');
    });

    $('#confirm_delete_lab').on('click', function(){
        var id = $('#delete_lab_id').val();
        $.ajax({
            url: 'delete_lab.php',
            type: 'POST',
            data: { id: id },
            success: function(){ location.reload(); },
            error: function(xhr){ alert('Server error: ' + xhr.responseText); }
        });
    });
    </script>
</body>

</html>