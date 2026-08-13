<?php
session_start();
require('db_conn.php');

if (isset($_POST['identifier']) && isset($_POST['password'])) {

    $identifier = trim($_POST['identifier']);
    $password   = trim($_POST['password']);

    $stmt = mysqli_prepare($conn, "
        SELECT * FROM staffemr 
        WHERE (email = ? OR phone = ?) 
        AND password = MD5(?) 
        AND status = 'VERIFIED' 
        LIMIT 1
    ");

    if (!$stmt) {
        die("Query prepare failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "sss", $identifier, $identifier, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        $_SESSION['email']    = $user['email'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['fullname'] = $user['fullname'];

        if (isset($_SESSION['redirect_after_login'])) {
            $redirect_url = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirect_url");
            exit();
        }

        switch ($user['role']) {
            case 'Doctor':
                header("Location: ../dashboard/docdash.php"); break;
            case 'Nurse':
                header("Location: ../dashboard/nursedash.php"); break;
            case 'Lab Attendant':
                header("Location: ../dashboard/labdash.php"); break;
            case 'Pharmacist':
                header("Location: ../dashboard/pharmdash.php"); break;
            case 'Receptionist':
                header("Location: ../dashboard/recepdash.php"); break;
            default:
                echo "<script>alert('Unauthorized role.'); location.href='index.php';</script>";
        }
        exit();

    } else {
        // DEBUG: temporarily uncomment to see what's happening
        // $debug = mysqli_query($conn, "SELECT email, role, status, LENGTH(password) as pwd_len FROM staffemr WHERE email='$identifier' OR phone='$identifier' LIMIT 1");
        // print_r(mysqli_fetch_assoc($debug)); die();

        echo "<script>alert('Invalid User Login Credential'); location.href='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
  <link href="images/favicon.png" rel="icon">
  <title>Staff Login</title>
  <meta name="description" content="Login Page">
  <meta name="author" content="harnishdesign.net">

  <!-- Web Fonts
========================= -->
  <link rel='stylesheet' href='../../css.css?family=Poppins:100,200,300,400,500,600,700,800,900' type='text/css'>

  <!-- Stylesheet
========================= -->
  <link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="vendor/font-awesome/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="css/stylesheet.css">
  <!-- Colors Css -->
  <link id="color-switcher" type="text/css" rel="stylesheet" href="#">
</head>

<body>

  <!-- Preloader -->
  <div class="preloader">
    <div class="lds-ellipsis">
      <div></div>
      <div></div>
      <div></div>
      <div></div>     
    </div>
  </div>
  <!-- Preloader End -->

  <div id="main-wrapper" class="oxyy-login-register">
    <div class="container-fluid px-0">
      <div class="row g-0 min-vh-100">
        <!-- Login Form
      ========================= -->
        <div class="col-md-6 d-flex flex-column order-2 order-md-1">
          <div class="container my-auto py-5">
            <div class="row mx-0">
              <div class="col-11 col-lg-9 col-xl-8 mx-auto text-center">
                <div class="logo mb-4"> <a href="../landingpage/index.html" title="IFE EMR"c="images/logo-lg.png" alt="IFE EMR"></a> </div>
                <form id="loginForm" method="post">
                  <div class="vertical-input-group">
                    <div class="input-group">
                      <input type="text" name="identifier" class="form-control"  id="emailAddress" placeholder="Enter Email or Phone No" required="">
                    </div><br>
                    <div class="input-group">
                      <input type="password" name="password" class="form-control" id="loginPassword" required="" placeholder="Password">
                    </div>
                  </div>
                  <div class="d-grid my-4">
                    <button class="btn btn-primary shadow-none" name="submit" type="submit">Login</button>
                  </div>
                </form>
                <!-- <a class="text-2" href="forgot-password-3.html">Forgot Password or Username?</a> -->
                <!-- <div class="d-flex align-items-center my-2">
                  <hr class="flex-grow-1">
                  <span class="mx-2 text-2 text-muted">OR</span>
                  <hr class="flex-grow-1">
                </div> -->
                <!-- <div class="d-flex flex-column align-items-center mb-4">
                  <ul class="social-icons social-icons-rounded">
                    <li class="social-icons-facebook"><a href="#" data-bs-toggle="tooltip" data-bs-original-title="Log In with Facebook"><i class="fab fa-facebook-f"></i></a></li>
                    <li class="social-icons-twitter"><a href="#" data-bs-toggle="tooltip" data-bs-original-title="Log In with Twitter"><i class="fab fa-twitter"></i></a></li>
                    <li class="social-icons-google"><a href="#" data-bs-toggle="tooltip" data-bs-original-title="Log In with Google"><i class="fab fa-google"></i></a></li>
                    <li class="social-icons-linkedin"><a href="#" data-bs-toggle="tooltip" data-bs-original-title="Log In with Linkedin"><i class="fab fa-linkedin-in"></i></a></li>
                  </ul>
                </div> -->
              </div>
            </div>
          </div>
        </div>
        <!-- Login Form End -->

        <!-- Welcome Text
      ========================= -->
        <div class="col-md-6 order-1 order-md-2">
          <div class="hero-wrap d-flex align-items-center h-100">
            <div class="hero-mask opacity-8 bg-secondary"></div>
            <div class="hero-bg hero-bg-scroll" style="background-image:url('images/login-b-2.jpg');"></div>
            <div class="hero-content mx-auto w-100 h-100 d-flex flex-column">
              <div class="row g-0 my-auto py-5">
                <div class="col-10 col-lg-9 mx-auto">
                  <a href="../landingpage/index.html" class="text-4 text-white text-decoration-none">IFE EMR</a>
                  <h1 class="text-10 text-white mb-4">Welcome to IFE Electronic Medical Record System</h1>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Welcome Text End -->
      </div>
    </div>
  </div>

  <!-- Video Modal
========================= -->
  <div class="modal fade" id="videoModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content bg-transparent border-0">
        <button type="button" class="btn-close btn-close-white ms-auto me-n3" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-body p-0">
          <div class="ratio ratio-16x9">
            <iframe id="video" allow="autoplay" allowfullscreen=""></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Video Modal end -->

  <!-- Styles Switcher -->
  <div id="styles-switcher" class="right">
    <h5>Color Switcher</h5>
    <hr>
    <ul class="mb-0">
      <li class="blue" data-bs-toggle="tooltip" title="Blue" data-path="#"></li>
      <li class="indigo" data-bs-toggle="tooltip" title="Indigo" data-path="css/color-indigo.css"></li>
      <li class="purple" data-bs-toggle="tooltip" title="Purple" data-path="css/color-purple.css"></li>
      <li class="pink" data-bs-toggle="tooltip" title="Pink" data-path="css/color-pink.css"></li>
      <li class="red" data-bs-toggle="tooltip" title="Red" data-path="css/color-red.css"></li>
      <li class="orange" data-bs-toggle="tooltip" title="Orange" data-path="css/color-orange.css"></li>
      <li class="yellow" data-bs-toggle="tooltip" title="Yellow" data-path="css/color-yellow.css"></li>
      <li class="teal" data-bs-toggle="tooltip" title="Teal" data-path="css/color-teal.css"></li>
      <li class="green" data-bs-toggle="tooltip" title="Green" data-path="css/color-green.css"></li>
      <li class="cyan" data-bs-toggle="tooltip" title="Cyan" data-path="css/color-cyan.css"></li>
      <li class="brown" data-bs-toggle="tooltip" title="Brown" data-path="css/color-brown.css"></li>
    </ul>
    <button class="btn switcher-toggle"><i class="fas fa-cog"></i></button>
  </div>
  <!-- Styles Switcher End -->

  <!-- Script -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- Style Switcher -->
  <script src="js/switcher.min.js"></script>
  <script src="js/theme.js"></script>
</body>

</html>