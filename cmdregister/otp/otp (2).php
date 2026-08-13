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

$session_email=$_SESSION['email'];
$session_fullname=$_SESSION['fullname'];

include('db_conn.php');
  $sql="SELECT * FROM cmdemr WHERE email='$session_email'";
  $result=mysqli_query($conn, $sql);
  $row= mysqli_fetch_array($result);
  $dbotp= $row["otp"];
  $dbemail= $row["email"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
<link href="images/favicon.png" rel="icon">
<title>Member Otp</title>
<meta name="description" content="Otp Form">
<meta name="author" content="harnishdesign.net">

<!-- Web Fonts
========================= -->
<link rel='stylesheet' href='../../css-1.css?family=Rubik:300,300i,400,400i,500,500i,700,700i,900,900i' type='text/css'>

<!-- Stylesheet
========================= -->
<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="vendor/font-awesome/css/all.min.css">
<link rel="stylesheet" type="text/css" href="css/stylesheet.css">
<!-- Colors Css -->
<link id="color-switcher" type="text/css" rel="stylesheet" href="css/color-red.css">
</head>
<body>

<!-- Preloader -->
<div class="preloader preloader-dark">
  <div class="lds-ellipsis">
    <div></div>
    <div></div>
    <div></div>
    <div></div>
  </div>
</div>
<!-- Preloader End -->

<div id="main-wrapper" class="oxyy-login-register">
  <div class="hero-wrap min-vh-100">
    <div class="hero-mask opacity-4 bg-secondary"></div>
    <div class="hero-bg hero-bg-scroll" style="background-image:url('images/login1.jpg');"></div>
    <div class="hero-content d-flex min-vh-100">
      <div class="container my-auto">
        <div class="row">
          <div class="col-md-9 col-lg-7 col-xl-5 mx-auto">
            <div class="hero-wrap rounded shadow-lg p-4 py-sm-5 px-sm-5 my-4">
              <div class="hero-mask opacity-9 bg-dark"></div>
              <div class="hero-content text-center">
                <div class="logo mb-4"> <a class="d-flex justify-content-center" href="../../landingpage/index.html" title="EMR"><img src="images/logo.png" alt="EMR"></a> </div>
                <h4 class="text-white mb-4">Two-Step Verification</h4>
                <p><img class="img-fluid" src="images/otp-icon-light.png" alt="verification"></p>
                <p class="text-light mb-4">Enter the verification code we sent to <br>
                  <span class="text-white text-4"><?php echo $dbemail; ?></span></p>
                <form id="otp-screen" class="form-dark" method="post">
                  <?php
                  include("db_conn.php");
                  if(isset($_REQUEST['submit'])){
                    $n1=$_REQUEST["n1"];
                    $n2=$_REQUEST["n2"];
                    $n3=$_REQUEST["n3"];
                    $n4=$_REQUEST["n4"];
                    $newotp= $n1.$n2.$n3.$n4;
                    if($dbotp != $newotp){
                      echo "<script>alert('OTP is Invalid');</script>";
                    }
                    else{
                       $date = date("Y-m-d");
                      $sql= "UPDATE cmdemr SET `status`='VERIFIED', `date`='$date' WHERE email='$dbemail'";
                      
                      $result= mysqli_query($conn, $sql);
                      if($result){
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
                          	$mail->Subject = "REGISTRATION SUCCESSFUL";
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
                                                              <h1 style='font-size: 35px; color: #84B700; font-weight: 600; margin: 0;'> $rand</h1>

                                                          </td>
                                                      </tr>


                                                  </tbody>
                                              </table>
                                              <table style='width:100%;max-width:620px;margin:0 auto;'>
                                                  <tbody>
                                                      <tr>
                                                          <td style='text-align: center; padding:25px 20px 0;'>
                                                              <p style='font-size: 13px;'>Copyright © 2026 Oxy. All rights reserved. <br> </p>

                                                              <p style='padding-top: 15px; font-size: 12px;'>This email was sent to you as a registered user on IFE EMR <a style='color: #84B700; text-decoration:none;' href='#'>Oxy</a>.</p>
                                                          </td>
                                                      </tr>
                                                  </tbody>
                                              </table>
                                         </td>
                                      </tr>
                                  </table>
                              </center>";
                          //Add recipient
                          	$mail->addAddress("$dbemail");
                          //Finally send email
                          	if ( $mail->send() ) {
                           echo "<script>alert('Dear $session_fullname, $dbemail now verified and your form is submitted successfully')
                       location.href='../../cmdlogin/'</script>";
                    }
                    }
                    }
                  }
                  ?>
                  <div class="row g-3">
                    <div class="col">
                      <input type="text" name="n1" class="form-control text-center text-6 py-2" maxlength="1" required="" autocomplete="off">
                    </div>
                    <div class="col">
                      <input type="text" name="n2" class="form-control text-center text-6 py-2" maxlength="1" required="" autocomplete="off">
                    </div>
                    <div class="col">
                      <input type="text" name="n3" class="form-control text-center text-6 py-2" maxlength="1" required="" autocomplete="off">
                    </div>
                    <div class="col">
                      <input type="text" name="n4" class="form-control text-center text-6 py-2" maxlength="1" required="" autocomplete="off">
                    </div>
                  </div>
                  <div class="d-grid my-4">
					<button name="submit"  class="btn btn-primary shadow-none" type="submit">Verify</button>
				  </div>
                </form>
                <p class="text-muted text-2 mb-0">Not received your code? <a class="text-3 link-light" href="#">Resend code</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Styles Switcher -->
<div id="styles-switcher" class="left">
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