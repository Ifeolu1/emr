<?php 
session_start();
ini_set('display_errors', '1');
	require 'includes/PHPMailer.php';
	require 'includes/SMTP.php';
	require 'includes/Exception.php';
//Define name spaces
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\SMTP;
	use PHPMailer\PHPMailer\Exception;
?>
<!DOCTYPE html> 
<html lang="en">
	
<!-- doccure/forgot-password.html  30 Nov 2019 04:12:20 GMT -->
<head>
		<meta charset="utf-8">
		<title>IFE EMR</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
		
		<!-- Favicons -->
		<link href="assets/img/favicon.png" rel="icon">
		
		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="assets/css/bootstrap.min.css">
		
		<!-- Fontawesome CSS -->
		<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
		<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
		
		<!-- Main CSS -->
		<link rel="stylesheet" href="assets/css/style.css">
		
		<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
		<!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->
	
	</head>
	<body class="account-page">

		<!-- Main Wrapper -->
		<div class="main-wrapper">
		
			<!-- Header -->
			<header class="header">
				<nav class="navbar navbar-expand-lg header-nav">
					<div class="navbar-header">
						<a id="mobile_btn" href="javascript:void(0);">
							<span class="bar-icon">
								<span></span>
								<span></span>
								<span></span>
							</span>
						</a>
						<a href="../landingpage/" class="navbar-brand logo">
							<img src="assets/img/logo.png" class="img-fluid" alt="Logo">
						</a>
					</div>
					<div class="main-menu-wrapper">
						<div class="menu-header">
							<a href="../landingpage/" class="menu-logo">
								<img src="assets/img/logo.png" class="img-fluid" alt="Logo">
							</a>
							<a id="menu_close" class="menu-close" href="javascript:void(0);">
								<i class="fas fa-times"></i>
							</a>
						</div>
						<ul class="main-nav">
							<li>
								<a href="../landingpage/">Home</a>
							</li>
							<li class="login-link">
								<a href="index.php">Login</a>
							</li>
						</ul>	 
					</div>		 
					<ul class="nav header-navbar-rht">
						<li class="nav-item">
							<a class="nav-link header-login" href="index.php">login</a>
						</li>
					</ul>
				</nav>
			</header>
			<!-- /Header -->
			
			<!-- Page Content -->
			<div class="content">
				<div class="container-fluid">
					
					<div class="row">
						<div class="col-md-8 offset-md-2">
							
							<!-- Account Content -->
							<div class="account-content">
    <div class="row align-items-center justify-content-center" style="flex-wrap: nowrap; gap: 24px; padding: 40px;">
        <div class="col-md-7 col-lg-6 login-left" style="padding: 0; flex: 1;">
            <img src="assets/img/login-banner.jpg" class="img-fluid" alt="Login Banner" style="width: 100%; height: 400px; object-fit: cover; border-radius: 12px; display: block;">
        </div>

        <div class="col-xl-6 col-lg-6 login-right" style="flex: 1; min-height: 400px; padding: 48px 40px; display: flex; flex-direction: column; gap: 24px; background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.08);">
            <div class="login-header" style="margin-bottom: 0;">
                <h3 style="margin-bottom: 8px; font-size: 24px; font-weight: 700; color: #1a1a1a;">Forgot Password?</h3>
                <p class="small text-muted" style="margin-bottom: 0; font-size: 14px; color: #6c757d;">Enter your email to receive an OTP</p>
            </div>
<?php if(!empty($error)): ?>
                                            <div class="alert alert-danger fs-14"><?= $error ?></div>
                                        <?php endif; ?>
            <!-- Forgot Password Form -->
            <form method="post" action="" style="display: flex; flex-direction: column; gap: 20px;">
                <?php

                                        include("db_conn.php");
                                        error_reporting(E_ALL);
                                        $error = "";

if(isset($_POST['submit'])){
    $email = trim($_POST['email']);

    $check = mysqli_query($conn, "SELECT * FROM cmdemr WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        $row      = mysqli_fetch_assoc($check);
        $fullname = $row['fullname'];
        $phone    = $row['phone'];

        // Generate 4-digit OTP
        $otp = rand(1000, 9999);
        
        // SMS API
        
        // $email = "ifeoluwaakingbasote@gmail.com";
//   $password = "Hometown2002";
//   $message = "Dear $fullname, your registration on N.M.A platform was Successful";
//   $sender_name = "N.M.A";
//   $recipients = $phone;
//   $forcednd = "1";

//   $data = array("email" => $email, "password" => $password,"message"=>$message, "sender_name"=>$sender_name,"recipients"=>$recipients,"forcednd"=>$forcednd);
//   $data_string = json_encode($data);
//   $ch = curl_init('https://api.bulksmslive.com/v2/app/sms');
//   curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
//   curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
//   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//   curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Content-Length: ' . strlen($data_string)));
//   $result = curl_exec($ch);
//   $res_array = json_decode($result);
//   print_r($res_array); 

// Save OTP to DB
        mysqli_query($conn, "UPDATE cmdemr SET otp='$otp' WHERE email='$email'");

        // Store in session
        $_SESSION['reset_email']    = $email;
        $_SESSION['reset_otp']      = $otp;
        $_SESSION['reset_fullname'] = $fullname;
        $_SESSION['reset_phone']    = $phone;

        //========================================
        // ADD YOUR SMS API HERE
        // Use: $otp, $phone, $fullname, $email
        //========================================
        
        // Create instance of PHPMailer
                          	$mail = new PHPMailer();
                          //Set mailer to use smtp
                          	$mail->isSMTP();
                          //Define smtp host
                          	$mail->Host = "mail.firstoctetmfi.com.ng";
                          //Enable smtp authentication
                          	$mail->SMTPAuth = true;
                          //Set smtp encryption type (ssl/tls)
                          	$mail->SMTPSecure = "tls";
                          //Port to connect smtp
                          	$mail->Port = "587";
                          //Set gmail username
                          	$mail->Username = "ifeoluwaakingbasote@firstoctetmfi.com.ng";
                          //Set gmail password
                          	$mail->Password = "Hometown2002";
                          //Email subject
                          	$mail->Subject = "OTP Verification Code";
                          //Set sender email
                          	$mail->setFrom('ifeoluwaakingbasote@firstoctetmfi.com.ng', 'IFE EMR');
                          //Enable HTML
                          	$mail->isHTML(true);
                          //Attachment


                          //Email body
                          	$mail->Body = "<style>
                                  html,
                                  body {
                                      margin: 0 auto !important;
                                      padding: 0 !important;
                                      height: 100% !important;
                                      width: 100% !important;
                                      font-family: 'Roboto', sans-serif !important;
                                      font-size: 14px;
                                      margin-bottom: 10px;
                                      line-height: 24px;
                                      color: #8094ae;
                                      font-weight: 400;
                                  }
                                  * {
                                      -ms-text-size-adjust: 100%;
                                      -webkit-text-size-adjust: 100%;
                                      margin: 0;
                                      padding: 0;
                                  }
                                  table,
                                  td {
                                      mso-table-lspace: 0pt !important;
                                      mso-table-rspace: 0pt !important;
                                  }
                                  table {
                                      border-spacing: 0 !important;
                                      border-collapse: collapse !important;
                                      table-layout: fixed !important;
                                      margin: 0 auto !important;
                                  }
                                  table table table {
                                      table-layout: auto;
                                  }
                                  a {
                                      text-decoration: none;
                                  }
                                  img {
                                      -ms-interpolation-mode:bicubic;
                                  }
                              </style>

                              <center style='width: 100%; background-color: #f5f6fa;'>
                                  <table width='100%' border='0' cellpadding='0' cellspacing='0' bgcolor='#f5f6fa'>
                                      <tr>
                                         <td style='padding: 40px 0;'>
                                              <table style='width:100%;max-width:620px;margin:0 auto;'>
                                                  <tbody>
                                                      <tr>
                                                          <td style='text-align: center; padding-bottom:25px'>
                                                              <a href='#'><img style='height: 60px' src='https://wetindey.space/logo.png' alt='logo'></a>
                                                          </td>
                                                      </tr>
                                                  </tbody>
                                              </table>
                                              <table style='width:100%;max-width:620px;margin:0 auto;background-color:#ffffff;'>
                                                  <tbody>
                                                      <tr>
                                                          <td style='padding: 30px 30px 15px 30px; text-align: center;'>
                                                              <h2 style='font-size: 18px; color: #84B700; font-weight: 600; margin: 0;'>One Time Password</h2>
                                                          </td>
                                                      </tr>
                                                      <tr>
                                                          <td style='padding: 0 30px 20px; text-align: center;'>
                                                              <p style='margin-bottom: 10px;'>Hi,</p>
                                                              <p style='margin-bottom: 10px;'>Your OTP to complete your registration on Oxy:</p>
                                                              <h1 style='font-size: 35px; color: #84B700; font-weight: 600; margin: 0;'> $otp</h1>

                                                          </td>
                                                      </tr>


                                                  </tbody>
                                              </table>
                                              <table style='width:100%;max-width:620px;margin:0 auto;'>
                                                  <tbody>
                                                      <tr>
                                                          <td style='text-align: center; padding:25px 20px 0;'>
                                                              <p style='font-size: 13px;'>Copyright © 2026 Oxy. All rights reserved. <br> </p>

                                                              <p style='padding-top: 15px; font-size: 12px;'>This email was sent to you as a registered user on Oxy <a style='color: #84B700; text-decoration:none;' href='#'>Oxy</a>.</p>
                                                          </td>
                                                      </tr>
                                                  </tbody>
                                              </table>
                                         </td>
                                      </tr>
                                  </table>
                              </center>";
                          //Add recipient
                          	$mail->addAddress("$email");
                          //Finally send email
                          	if ( $mail->send() ) {
                          	    echo "<script>
            alert('OTP has been sent to your registered email.');
            window.location.href='verifyotp.php';
        </script>";
        exit();

    } else {
        $error = "No account found with that email address.";
    }
}
}
                                        ?>
                
                <div class="form-group form-focus" style="margin-bottom: 0;">
                    <input type="email" name="email" required class="form-control floating" style="height: 50px; border-radius: 8px; border: 1px solid #e0e0e0; padding: 0 16px; font-size: 14px;">
                    <label class="focus-label">Email</label>
                </div>
                <div class="text-right" style="margin-bottom: 0;">
                    <a class="forgot-link" href="index.php" style="font-size: 13px; color: #6c757d; text-decoration: none;">Remember your password?</a>
                </div>
                <button class="btn btn-primary btn-block btn-lg login-btn" type="submit" name="submit" style="height: 50px; border-radius: 8px; background: #0ce0a0; border: none; font-size: 15px; font-weight: 600; letter-spacing: 0.3px;">Send OTP</button>
            </form>
            <!-- /Forgot Password Form -->
        </div>
    </div>
</div>
							<!-- /Account Content -->
							
						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->
   
			<!-- Footer -->
			<footer class="footer">
			</footer>
			<!-- /Footer -->
		   
		</div>
		<!-- /Main Wrapper -->
	  
		<!-- jQuery -->
		<script src="assets/js/jquery.min.js"></script>
		
		<!-- Bootstrap Core JS -->
		<script src="assets/js/popper.min.js"></script>
		<script src="assets/js/bootstrap.min.js"></script>
		
		<!-- Custom JS -->
		<script src="assets/js/script.js"></script>
		
	</body>

<!-- doccure/forgot-password.html  30 Nov 2019 04:12:20 GMT -->
</html>