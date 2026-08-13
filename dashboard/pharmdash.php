<?php
include('staffsession_check.php');
include('db_conn.php');
$id = 1;
$sql = "SELECT * FROM staffemr WHERE id='$id'";
$result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
$rows = mysqli_fetch_array($result);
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
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favico.png">

    <!-- TITLE -->
    <title>Pharmacist Dashboard</title>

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
    include("pharmmenu.php");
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
                                                echo "Good Morning $session_fullname ";
                                            } elseif ($hour >= 12 && $hour < 17) {
                                                echo "Good Afternoon $session_fullname";
                                            } elseif ($hour >= 17 && $hour < 21) {
                                                echo "Good Evening $session_fullname";
                                            } else {
                                                echo "Good Night $session_fullname";
                                            }
                                            ?></h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Pharmacist Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Pharmacist Profile</li>
                        </ol>
                    </div>
                </div>
                <!-- PAGE-HEADER END -->

                <!-- ROW-1 OPEN -->
                <div class="row">
                    <div class="col-xl-4">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Balance: &#8358;<?php echo number_format($row["wallet"], 2); ?></div>
                            </div>
                            <div class="card-body">
                                <div class="text-center chat-image mb-5">
                                    <div class="avatar avatar-xxl chat-profile mb-3 brround">
                                        <a class="" href="editmemberp.php">
                                            <img alt="avatar" src="../memberregister/passport/<?php echo $row["passport"]; ?>" class="brround"></a>
                                    </div>
                                    <div class="main-chat-msg-name">
                                        <a href="profile.php">
                                            <h5 class="mb-1 text-dark fw-semibold"><?php echo $row["fullname"]; ?></h5>
                                        </a>
                                        <p class="text-muted mt-0 mb-0 pt-0 fs-13"><?php echo $row["uin"]; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card panel-theme">
                            <div class="card-header">
                                <div class="float-start">
                                    <h3 class="card-title">Personal Info</h3>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="card-body no-padding">
                                <ul class="list-group no-margin">
                                    <li class="list-group-item d-flex ps-3">
                                        <div class="social social-profile-buttons me-2">
                                            <a class="social-icon text-primary" href="javascript:void(0)"><i class="fe fe-user"></i></a>
                                        </div>
                                        <a href="javascript:void(0)" class="my-auto"><?php echo $row['fullname']; ?></a>
                                    </li>
                                    <li class="list-group-item d-flex ps-3">
                                        <div class="social social-profile-buttons me-2">
                                            <a class="social-icon text-primary" href="javascript:void(0)"><i class="fe fe-mail"></i></a>
                                        </div>
                                        <a href="javascript:void(0)" class="my-auto"><?php echo $row['email']; ?></a>
                                    </li>
                                    <li class="list-group-item d-flex ps-3">
                                        <div class="social social-profile-buttons me-2">
                                            <a class="social-icon text-primary" href="javascript:void(0)"><i class="fe fe-lock"></i></a>
                                        </div>
                                        <a href="javascript:void(0)" class="my-auto"><?php echo $row['sector']; ?></a>
                                    </li>
                                    <li class="list-group-item d-flex ps-3">
                                        <div class="social social-profile-buttons me-2">
                                            <a class="social-icon text-primary" href="javascript:void(0)"><i class="fe fe-phone"></i></a>
                                        </div>
                                        <a href="javascript:void(0)" class="my-auto"><?php echo $row['phone']; ?></a>
                                    </li>
                                    <li class="list-group-item d-flex ps-3">
                                        <div class="social social-profile-buttons me-2">
                                            <a class="social-icon text-primary" href="javascript:void(0)"><i class="fe fe-globe"></i></a>
                                        </div>
                                        <a href="javascript:void(0)" class="my-auto"><?php echo $row['specialization']; ?></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Quick Actions</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="d-flex gap-2">
                                        <a href="addpayment.php?uin=<?php echo $row['uin'] ?>"
                                            class="btn btn-info"
                                            style="width: 200px;">
                                            Add Payment
                                        </a>

                                        <a href="withdraw.php?uin=<?php echo $row['uin'] ?>"
                                            class="btn btn-secondary"
                                            style="width: 200px;">
                                            Withdraw Request
                                        </a>
                                        <a href="datatable.php?id=<?php echo $row['uin'] ?>"
                                            class="btn btn-warning"
                                            style="width: 200px;">
                                            Transaction History
                                        </a>
                                        <a href="editmemberp.php?id=<?php echo $row['uin'] ?>"
                                            class="btn btn-primary"
                                            style="width: 200px;">
                                            Edit Profile
                                        </a>
                                        <a href="passportupdate.php?uin=<?php echo $row['uin'] ?>"
                                            class="btn btn-primary"
                                            style="width: 200px;">
                                            Update Passport
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Member Transation History</div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="file-datatable" class="table table-bordered text-nowrap key-buttons border-bottom">
                                        <thead>

                                            <tr>
                                                <th class="border-bottom-0">id</th>
                                                <th class="border-bottom-0">date</th>
                                                <th class="border-bottom-0">fullname</th>
                                                <th class="border-bottom-0">email</th>
                                                <th class="border-bottom-0">phone</th>
                                                <th class="border-bottom-0">trans ID</th>
                                                <th class="border-bottom-0">amount</th>
                                                <th class="border-bottom-0">purpose</th>
                                                <th class="border-bottom-0">method</th>
                                                <th class="border-bottom-0">type</th>
                                                <th class="border-bottom-0">reference</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            include("db_conn.php");
                                            $sql = "SELECT * FROM `transnma` WHERE uin='$session_uin'";
                                            $result = mysqli_query($conn, $sql);
                                            if (mysqli_num_rows($result) > 0) {
                                                $count = 1;
                                                while ($row = mysqli_fetch_array($result)) {
                                                    $userid = $row['id'];
                                            ?>

                                                    <tr>
                                                        <td><?php echo $count++; ?></td>
                                                        <td><?php echo date('jS-M-Y', strtotime($row['date'])); ?></td>
                                                        <td><?php echo $session_fullname; ?></td>
                                                        <td><?php echo $row['email']; ?></td>
                                                        <td><?php echo $row['phone']; ?></td>
                                                        <td><?php echo $row['transid']; ?></td>
                                                        <td><?php echo $row['amount']; ?></td>
                                                        <td><?php echo $row['purpose']; ?></td>
                                                        <td><?php echo $row['method']; ?></td>
                                                        <td>
                                                        <?php
                                                        if ($row['type'] == 'credit') {
                                                            echo "<span class='tag tag-rounded tag-icon tag-green'><i class='fa fa-money'></i>" . $row['type'] . " <i class='fe fe text-white m-1'></i></span>";
                                                        } else {
                                                            echo "<span class='tag tag-rounded tag-icon tag-red'><i class='fa fa-money'></i>" . $row['type'] . "<i class='fe fe text-white m-1'></i></span>";
                                                        }
                                                        ?>
                                                        </td>
                                                        <td><?php echo $row['reference']; ?></td>
                                                    </tr>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- ROW-1 CLOSED -->

    </div>
    <!--CONTAINER CLOSED -->

    </div>
    </div>
    <!--app-content open-->
    </div>

    <!-- Sidebar-right -->
    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center flex-row-reverse">
                <div class="col-md-12 col-sm-12 text-center">
                    Copyright © <span id="year"></span> <a href="javascript:void(0)">NMA</a>. Designed with <span class="fa fa-heart text-danger"></span> by <a href="javascript:void(0)"> Ifeoluwa </a> All rights reserved.
                </div>
            </div>
        </div>
    </footer>
    <!-- FOOTER CLOSED -->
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

    <!-- SHOW PASSWORD JS -->
    <script src="assets/js/show-password.min.js"></script>

    <!-- INTERNAL SELECT2 JS -->
    <script src="assets/plugins/select2/select2.full.min.js"></script>
    <script src="assets/js/select2.js"></script>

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

</body>

</html>