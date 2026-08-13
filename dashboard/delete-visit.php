<?php 
include('db_conn.php');
if(isset($_REQUEST['id'])){
    $sql="SELECT * FROM visitemr WHERE id='$_REQUEST[id]'";
    $result=mysqli_query($conn, $sql);
    $row= mysqli_fetch_array($result);

?>
<?php
$sql="DELETE FROM visitemr WHERE id='$_REQUEST[id]'";
if(mysqli_query($conn, $sql)){
    echo "<script>alert('Visit successfully DELETED.')
    location.href='visitemr.php'</script>";
} else{
    echo "Error deleting Staff member".mysqli_error($conn);
}
mysqli_close($conn);
}
?>