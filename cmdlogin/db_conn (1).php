<?php 
$conn= new mysqli("localhost", "firstoct_ifeuser", "ife@2026", "firstoct_ifedb");

if(mysqli_connect_errno()){
   printf("connect failed: %s\n", mysqli_connect_error());
   exit();
}
?>