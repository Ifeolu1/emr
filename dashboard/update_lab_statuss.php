<?php
include('db_conn.php');
$id     = $_POST['id'];
$status = $_POST['status'];
mysqli_query($conn, "UPDATE labemr SET `status`='$status' WHERE id='$id'");
echo "success";
?>