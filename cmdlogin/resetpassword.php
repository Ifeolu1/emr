<?php
session_start(); 
// Block direct access if no session
if(!isset($_SESSION['reset_email'])){
    header("Location: forgot-password.php");
    exit();
}

$dbemail    = $_SESSION['reset_email'];
$session_fullname = $_SESSION['reset_fullname'];
$error    = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>IFE EMR - Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <link href="assets/img/favicon.png" rel="icon">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="account-page">
<div class="main-wrapper">

    <header class="header">
        <nav class="navbar navbar-expand-lg header-nav">
            <div class="navbar-header">
                <a href="../landingpage/" class="navbar-brand logo">
                    <img src="assets/img/logo.png" class="img-fluid" alt="Logo">
                </a>
            </div>
            <ul class="nav header-navbar-rht">
                <li class="nav-item">
                    <a class="nav-link header-login" href="index.php">Login</a>
                </li>
            </ul>
        </nav>
    </header>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="account-content">
                        <div class="row align-items-center justify-content-center" style="flex-wrap: nowrap; gap: 24px; padding: 40px;">

                            <div class="col-md-7 col-lg-6 login-left" style="padding: 0; flex: 1;">
                                <img src="assets/img/login-banner.jpg" class="img-fluid" alt="Login Banner" style="width: 100%; height: 400px; object-fit: cover; border-radius: 12px; display: block;">
                            </div>

                            <div class="col-xl-6 col-lg-6 login-right" style="flex: 1; min-height: 400px; padding: 48px 40px; display: flex; flex-direction: column; gap: 24px; background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.08);">

                                <div class="login-header" style="margin-bottom: 0;">
                                    <h3 style="margin-bottom: 8px; font-size: 24px; font-weight: 700; color: #1a1a1a;">Reset Password</h3>
                                    <p class="small text-muted" style="margin-bottom: 0; font-size: 14px; color: #6c757d;">Enter your new password below</p>
                                </div>

                                <form method="post" action="" style="display: flex; flex-direction: column; gap: 20px;">
                                    <?php
                                            include("db_conn.php");
                                            error_reporting(E_ALL);




if(isset($_POST['submit'])){
    $password  = $_POST['password'];
    $password2 = $_POST['password2'];

    if(empty($password) || empty($password2)){
        $error = "Please fill in all fields.";
    } elseif($password !== $password2){
        $error = "Passwords do not match.";
    } else {
        $hashed = md5($password);
        $sql= mysqli_query($conn, "UPDATE cmdemr SET `password`='$hashed', otp=NULL WHERE email='$dbemail'");
        if($sql){
            unset($_SESSION['reset_email'], $_SESSION['reset_otp'], $_SESSION['reset_fullname'], $_SESSION['reset_phone']);
            echo "<script>
                alert('Password changed successfully! Please login.');
                window.location.href='../cmdlogin/';
            </script>";
            exit();
        } else {
            $error = "Update failed: " . mysqli_error($conn);
        }
    }
}
                                            ?>

                                    <div class="form-group form-focus" style="margin-bottom: 0;">
                                        <input type="password" id="password" name="password" required class="form-control floating" style="height: 50px; border-radius: 8px; border: 1px solid #e0e0e0; padding: 0 16px; font-size: 14px;"><span class="input-group-text toggle-password" style="cursor:pointer;">
                                                        <i class="ti ti-eye-off"></i>
                                                    </span>
                                        <label class="focus-label">New Password</label>
                                    </div>

                                    <div class="form-group form-focus" style="margin-bottom: 0;">
                                        <input type="password" id="confirm_password" name="password2" required class="form-control floating" style="height: 50px; border-radius: 8px; border: 1px solid #e0e0e0; padding: 0 16px; font-size: 14px;"><span class="input-group-text toggle-password" style="cursor:pointer;">
                                                        <i class="ti ti-eye-off"></i>
                                                    </span>
                                        <label class="focus-label">Confirm Password</label>
                                        <small id="password_message" class="mt-1 d-block"></small>
                                    </div>

                                    <div class="text-right" style="margin-bottom: 0;">
                                        <a href="index.php" style="font-size: 13px; color: #6c757d; text-decoration: none;">Back to Login?</a>
                                    </div>

                                    <button type="submit" name="submit" class="btn btn-primary btn-block btn-lg login-btn" style="height: 50px; border-radius: 8px; background: #0ce0a0; border: none; font-size: 15px; font-weight: 600;">Save Password</button>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer"></footer>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/script.js"></script>

<script>
    // Password match checker
    const password = document.getElementById("password");
    const confirm  = document.getElementById("confirm_password");
    const message  = document.getElementById("password_message");

    confirm.addEventListener("keyup", function(){
        if(password.value === confirm.value){
            message.innerHTML = "Passwords match";
            message.style.color = "green";
        } else {
            message.innerHTML = "Passwords do not match";
            message.style.color = "red";
        }
    });

    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(function(toggle){
        toggle.addEventListener('click', function(){
            const input = this.closest('.pass-group').querySelector('.pass-input');
            const icon  = this.querySelector('i');
            if(input.type === 'password'){
                input.type = 'text';
                icon.classList.replace('ti-eye-off', 'ti-eye');
            } else {
                input.type = 'password';
                icon.classList.replace('ti-eye', 'ti-eye-off');
            }
        });
    });
</script>
</body>
</html>