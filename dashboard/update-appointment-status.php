<?php
include('session_check.php');
include('db_conn.php');

$app_id = isset($_GET['id'])     ? mysqli_real_escape_string($conn, $_GET['id'])     : '';
$uin    = isset($_GET['uin'])    ? mysqli_real_escape_string($conn, $_GET['uin'])    : '';
$status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

if(!empty($app_id) && !empty($status)){
    $sql = "UPDATE appemr SET status='$status' WHERE id='$app_id'";
    if(mysqli_query($conn, $sql)){
        header("Location: patprofile.php?uin=$uin");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Missing required parameters.";
}
?>