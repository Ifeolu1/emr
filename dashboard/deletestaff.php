<?php 
include('db_conn.php');
if(isset($_REQUEST['id'])){
    $sql="SELECT * FROM staffemr WHERE id='$_REQUEST[id]'";
    $result=mysqli_query($conn, $sql);
    $row= mysqli_fetch_array($result);

?>
<?php
$sql="DELETE FROM staffemr WHERE id='$_REQUEST[id]'";
if(mysqli_query($conn, $sql)){
    echo "<script>alert('Staff member successfully DELETED.')
    location.href='vas.php'</script>";
} else{
    echo "Error deleting Staff member".mysqli_error($conn);
}
mysqli_close($conn);
}
?>