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
<html lang="zxx">
<head>
    <title>CMD Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <!-- External CSS libraries -->
    <link type="text/css" rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link type="text/css" rel="stylesheet" href="assets/fonts/font-awesome/css/font-awesome.min.css">
    <link type="text/css" rel="stylesheet" href="assets/fonts/flaticon/font/flaticon.css">

    <!-- Favicon icon -->
    <link rel="shortcut icon" href="assets/img/favicon.png" type="image/x-icon">

    <!-- Google fonts -->
    <link href="../../../../../css2?family=Jost:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Custom Stylesheet -->
    <link type="text/css" rel="stylesheet" href="assets/css/style.css">

</head>
<body id="top" class="login-27-bodycolor">
<div class="page_loader"></div>

<!-- Login 27 start -->
<div class="login-27">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-section">
                    <div class="form-inner">
                        <div class="logo-3">
                            <a href="../landingpage/index.html">
                                <img src="assets/img/logos/logo-2.png" alt="logo">
                            </a>
                        </div>
                        <div class="details">
                            <h3>Create An Account</h3>
                            <form method="post" enctype="multipart/form-data">

                            <?php 
                            include("db_conn.php");
                      error_reporting(E_ALL);
                      $rand = rand(1000, 9999);
                      $business_name="emr";

                       function generateCustomerID($fullname, $business_name, $length = 4)
                      {
                        $fullname = strtoupper(substr(preg_replace('/\s+/', '', $fullname), 0, 4));
                        $businessname = strtoupper(substr(preg_replace('/\s+/', '', $business_name), 0, 5));
                        $crandom_part = strtoupper(substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length));
                        return $businessname . $fullname . $crandom_part;
                      }

                       if (isset($_REQUEST["submit"])) {
                        $fullname = trim(addslashes($_REQUEST['fullname']));
                      $customerID = generateCustomerID($fullname, $business_name);
                        $phone = $_REQUEST['phone'];
                        $emailreg = $_REQUEST['email'];
                        $passwordreg = $_REQUEST['password'];
                        $address = $_REQUEST['address'];
                        $gender = $_REQUEST['gender'];
                        $role = $_REQUEST['role'];
                        $dob = $_REQUEST['dob'];

                        $_SESSION['email'] = $emailreg;
                        $_SESSION['fullname'] = $fullname;

                         $img = $_POST['image'];
                        $folderPath = "passport/";

                        $image_parts = explode(";base64,", $img);
                                        $image_type_aux = explode("image/", $image_parts[0]);
                                        $image_type = $image_type_aux[1];

                                        $image_base64 = base64_decode($image_parts[1]);
                                        $fileName = uniqid() . '.png';

                                        $file = $folderPath . $fileName;
                                        file_put_contents($file, $image_base64);

                        $check=mysqli_query($conn, "SELECT * FROM cmdemr WHERE uin='$customerID' OR phone='$phone' OR email='$emailreg'");
                        $checkrows=mysqli_num_rows($check);
                        if($checkrows>0){
                          echo "<script>alert('This details already exist in database')</script>";
                        } 
                        else {

//                          $email = "ifeoluwaakingbasote@gmail.com";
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
  
  $sql = "INSERT INTO cmdemr (uin,otp, fullname, email, phone, `address`, gender, `password`, `role`, passport, dob, `status`) VALUES ('$customerID', '$rand', '$fullname', '$emailreg', '$phone', '$address', '$gender', MD5('$passwordreg'), '$role', '$fileName', '$dob', 'PENDING')";
                        $result = mysqli_query($conn, $sql);

                        if ($result) {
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
                          	$mail->addAddress("$emailreg");
                          //Finally send email
                          	if ( $mail->send() ) {
                            echo "<script>alert('OTP has been sent to $emailreg')
                            location.href='otp/otp.php'</script>";
                        }
                        }
                        }
                        }
                            ?>


                             <div class="form-group form-box">
                                         <div id="my_camera"></div>
                        <input class="btn btn-primary" type=button value="Take Snapshot" onClick="take_snapshot()">
                        <input type="hidden" name="image" class="image-tag">
                                </div>

                                <div class="form-group form-box">
                                   <div id="results"> Your captured image will appear here...</div>
                                </div>
                                <script src="js/webcam.min.js" ></script>

                      <script language="JavaScript">
                        Webcam.set({
                          width: 340,
                          height: 380,
                          image_format: 'jpeg',
                          jpeg_quality: 100
                        });

                        Webcam.attach('#my_camera');

                        function take_snapshot() {
                          Webcam.snap(function(data_uri) {
                            $(".image-tag").val(data_uri);
                            document.getElementById('results').innerHTML = '<img src="' + data_uri + '" width="310" height="250"/>';
                          });
                        }
                      </script>

                       <div class="form-group form-box">
                                    <input type="hidden" name="uin" class="form-control">
                                </div>

                                <div class="form-group form-box">
                                    <input type="text" name="fullname" class="form-control" placeholder="Full Name" aria-label="Full Name">
                                </div>

                                <div class="form-group form-box">
                                    <input type="email" name="email" class="form-control" placeholder="Email Address" aria-label="Email Address">
                                </div>

                                  <div class="form-group form-box">
                                    <input type="number" name="phone" class="form-control" placeholder="Phone Number" aria-label="Phone Number">
                                </div>

                                <div class="form-group form-box">
                                    <input type="text" name="address" class="form-control" placeholder="Residential Address" aria-label="Residential Address">
                                </div>

                                <div class="form-group form-box">
                                    <input type="date" name="dob" class="form-control" placeholder="Date of Birth" aria-label="Date of Birth">
                                </div>

                                <div class="form-group form-box">
                                <select name="gender" class="form-control" required="">
                          <option value="">Select Gender</option>
                          <option value="Male">Male</option>
                          <option value="Female">Female</option>
                        </select>
                                </div>

                                <div class="form-group form-box">
                                            <input type="password" class="form-control" id="password"
                                                value="" name="password" required placeholder="Enter Password">
                                </div>

                                <div class="form-group form-box">
                                            <input type="password" class="form-control" id="confirm_password"
                                                value="" name="password2" required placeholder="Confirm password">
                                            <small id="password_message"></small>
                                </div>

                                  <div class="form-group form-box">
                                    <select name="role" class="form-control" required="">
                          <option value="">--Select Role--</option>
                          <option value="CMD">CMD</option>
                                    </select>
                                </div>

                                <div class="checkbox form-group form-box clearfix">
                                    <div class="form-check checkbox-theme">
                                        <input class="form-check-input" type="checkbox" value="" id="termsOfService" required>
                                        <label class="form-check-label" for="termsOfService">
                                            I agree to the<a href="#" class="terms">terms of service</a>
                                        </label>
                                        <div class="invalid-feedback">You must agree before submitting.</div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" name="submit" class="btn-md btn-theme w-100" onclick="return confirm('Are you sure to register member?')">Register</button>
                                </div>
                                <div class="clearfix"></div>
                                <div class="social-list">
                                    <span>Or Login With</span>
                                    <a href="#" class="facebook-bg">
                                        <i class="fa fa-facebook"></i>
                                    </a>
                                    <a href="#" class="twitter-bg">
                                        <i class="fa fa-twitter"></i>
                                    </a>
                                    <a href="#" class="google-bg">
                                        <i class="fa fa-google"></i>
                                    </a>
                                    <a href="#" class="linkedin-bg">
                                        <i class="fa fa-linkedin"></i>
                                    </a>
                                </div>
                            </form>
                            <div class="clearfix"></div>
                        </div>
                        <p>Already a member? <a href="../cmdlogin/index.php">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

                    <script>
                        const password = document.getElementById("password");
                        const confirmPassword = document.getElementById("confirm_password");
                        const message = document.getElementById("password_message");

                        confirmPassword.addEventListener("keyup", function() {
                            if (password.value === "" || confirmPassword.value === "") {
                                message.innerHTML = "";
                            } else if (password.value === confirmPassword.value) {
                                message.innerHTML = "Passwords match correctly";
                                message.style.color = "green";
                            } else {
                                message.innerHTML = "Passwords do not match";
                                message.style.color = "red";
                            }
                        });
                    </script>

<!-- Login 27 end -->

<!-- Ripple background start -->
<div class="ripple-background">
    <div class="circle xxlarge shade1"></div>
    <div class="circle xlarge shade2"></div>
    <div class="circle large shade3"></div>
    <div class="circle mediun shade4"></div>
    <div class="circle small shade5"></div>
</div>
<!-- Ripple background end -->

<!-- External JS libraries -->
<script src="assets/js/jquery-3.6.0.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jquery.validate.min.js"></script>
<script src="assets/js/app.js"></script>
<!-- Custom JS Script -->
</body>
</html>
