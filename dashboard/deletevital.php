<?php 
include('db_conn.php');
if(isset($_REQUEST['id'])){
    $sql="SELECT * FROM patientemr WHERE id='$_REQUEST[id]'";
    $result=mysqli_query($conn, $sql);
    $row= mysqli_fetch_array($result);

?>
<?php
$sql="DELETE FROM patientemr WHERE id='$_REQUEST[id]'";
if(mysqli_query($conn, $sql)){
    echo "<script>alert('Vital signs successfully DELETED.')
    location.href='vap.php'</script>";
} else{
    echo "Error deleting Vital signs".mysqli_error($conn);
}
mysqli_close($conn);
}
?>