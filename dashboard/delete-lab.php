<?php 
include('db_conn.php');
if(isset($_REQUEST['id'])){
    $sql="SELECT * FROM labemr WHERE id='$_REQUEST[id]'";
    $result=mysqli_query($conn, $sql);
    $row= mysqli_fetch_array($result);

?>
<?php
$sql="DELETE FROM labemr WHERE id='$_REQUEST[id]'";
if(mysqli_query($conn, $sql)){
    echo "<script>alert('Lab record successfully DELETED.')
    location.href='labresults.php'</script>";
} else{
    echo "Error deleting Lab record".mysqli_error($conn);
}
mysqli_close($conn);
}
?>