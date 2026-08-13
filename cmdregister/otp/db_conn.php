<?php 
$conn= new mysqli("localhost", "wetinde3_ifeuser", "ife@2026", "wetinde3_ifedb");

if(mysqli_connect_errno()){
   printf("connect failed: %s\n", mysqli_connect_error());
   exit();
}
?>