<?php 
include('db_conn.php');
if(isset($_REQUEST['id'])){
    $sql="SELECT * FROM appemr WHERE id='$_REQUEST[id]'";
    $result=mysqli_query($conn, $sql);
    $row= mysqli_fetch_array($result);

?>
<?php
$sql="DELETE FROM appemr WHERE id='$_REQUEST[id]'";
if(mysqli_query($conn, $sql)){
    echo "<script>alert('Appointment successfully DELETED.')
    location.href='vaa.php'</script>";
} else{
    echo "Error deleting Appointment".mysqli_error($conn);
}
mysqli_close($conn);
}
?>