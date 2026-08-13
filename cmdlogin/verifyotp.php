<?php
session_start(); 

include('db_conn.php');

// Use reset_email set by forgot-password.php
$reset_email = $_SESSION['reset_email'];

if(empty($reset_email)){
    header("Location: forgot-password.php");
    exit();
}

$sql    = "SELECT * FROM cmdemr WHERE email='$reset_email'";
$result = mysqli_query($conn, $sql);
$row    = mysqli_fetch_array($result);

$dbotp  = $row['otp'];
$dbemail = $row['email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>IFE EMR - Verify OTP</title>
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
                                    <h3 style="margin-bottom: 8px; font-size: 24px; font-weight: 700; color: #1a1a1a;">Enter OTP</h3>
                                    <p class="small text-muted" style="margin-bottom: 0; font-size: 14px; color: #6c757d;">We sent a 4-digit code to <strong><?= htmlspecialchars($dbemail) ?></strong></p>
                                </div>

                                <!-- Timer -->
                                <div style="text-align: center;">
                                    <p style="font-size: 14px; color: #6c757d; margin-bottom: 4px;">Code expires in</p>
                                    <span id="timer" style="font-size: 28px; font-weight: 700; color: #0ce0a0;">02:00</span>
                                </div>

                                <form method="post" action="" style="display: flex; flex-direction: column; gap: 20px;">
                                    <?php
                                    include('db_conn.php');
                                    if(isset($_REQUEST["submit"])){
                                        $n1=$_REQUEST['n1'];
                                        $n2=$_REQUEST['n2'];
                                        $n3=$_REQUEST['n3'];
                                        $n4=$_REQUEST['n4'];

                                        $newotp=$n1.$n2.$n3.$n4;
                                        if($dbotp != $newotp){
                                            echo "<script> alert('OTP is invalid') </script>";
                                        } else { 
                                            $sql="UPDATE cmdemr SET `status`='VERIFIED' WHERE email='$dbemail'";
                                            $result= mysqli_query($conn, $sql);
                                            if($result){
                                                echo "<script>alert('OTP Verified! Now Reset Your Password'); location.href='resetpassword.php'</script>"; 
                                            }
                                        }
                                    }
                                    ?>

                                    <div style="display: flex; gap: 12px; justify-content: center;">
                                        <input type="text" name="n1" maxlength="1" class="otp-box" style="width: 60px; height: 60px; text-align: center; font-size: 22px; font-weight: 700; border: 1.5px solid #e0e0e0; border-radius: 8px; outline: none; color: #1a1a1a;">
                                        <input type="text" name="n2" maxlength="1" class="otp-box" style="width: 60px; height: 60px; text-align: center; font-size: 22px; font-weight: 700; border: 1.5px solid #e0e0e0; border-radius: 8px; outline: none; color: #1a1a1a;">
                                        <input type="text" name="n3" maxlength="1" class="otp-box" style="width: 60px; height: 60px; text-align: center; font-size: 22px; font-weight: 700; border: 1.5px solid #e0e0e0; border-radius: 8px; outline: none; color: #1a1a1a;">
                                        <input type="text" name="n4" maxlength="1" class="otp-box" style="width: 60px; height: 60px; text-align: center; font-size: 22px; font-weight: 700; border: 1.5px solid #e0e0e0; border-radius: 8px; outline: none; color: #1a1a1a;">
                                    </div>

                                    <div class="text-right" style="margin-bottom: 0;">
                                        <a href="forgot-password.php" id="resend-link" style="font-size: 13px; color: #ccc; text-decoration: none; pointer-events: none;">Resend OTP?</a>
                                    </div>

                                    <button type="submit" name="submit" id="verify-btn" class="btn btn-primary btn-block btn-lg login-btn" style="height: 50px; border-radius: 8px; background: #0ce0a0; border: none; font-size: 15px; font-weight: 600;">Verify OTP</button>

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
    // OTP box auto-advance
    const boxes = document.querySelectorAll('.otp-box');
    boxes.forEach((box, index) => {
        box.addEventListener('input', () => {
            box.value = box.value.replace(/[^0-9]/g, '');
            if (box.value && index < boxes.length - 1) boxes[index + 1].focus();
        });
        box.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !box.value && index > 0) boxes[index - 1].focus();
        });
        box.addEventListener('focus', () => { box.style.borderColor = '#0ce0a0'; box.style.boxShadow = '0 0 0 3px rgba(12,224,160,0.15)'; });
        box.addEventListener('blur', () => { box.style.borderColor = '#e0e0e0'; box.style.boxShadow = 'none'; });
    });

    // Countdown timer — 2 minutes
    let seconds = 120;
    const timerEl   = document.getElementById('timer');
    const resendEl  = document.getElementById('resend-link');
    const verifyBtn = document.getElementById('verify-btn');

    const countdown = setInterval(() => {
        seconds--;

        const m = String(Math.floor(seconds / 60)).padStart(2, '0');
        const s = String(seconds % 60).padStart(2, '0');
        timerEl.textContent = `${m}:${s}`;

        // Turn red in last 30 seconds
        if (seconds <= 30) {
            timerEl.style.color = '#e74c3c';
        }

        // Timer expired
        if (seconds <= 0) {
            clearInterval(countdown);
            timerEl.textContent = '00:00';
            timerEl.style.color = '#e74c3c';

            // Disable verify button
            verifyBtn.disabled = true;
            verifyBtn.style.background = '#ccc';
            verifyBtn.style.cursor = 'not-allowed';
            verifyBtn.textContent = 'OTP Expired';

            // Disable OTP boxes
            boxes.forEach(b => { b.disabled = true; b.style.background = '#f5f5f5'; });

            // Enable resend link
            resendEl.style.color = '#0ce0a0';
            resendEl.style.pointerEvents = 'auto';
        }
    }, 1000);
</script>
</body>
</html>