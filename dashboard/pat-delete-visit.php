<?php 
include('db_conn.php');

if(isset($_REQUEST['id'])){
    $id  = intval($_REQUEST['id']);
    $uin = isset($_REQUEST['uin']) ? $_REQUEST['uin'] : '';

    // Get uin from the visit record if not passed in URL
    if(empty($uin)){
        $sql    = "SELECT uin FROM visitemr WHERE id='$id'";
        $result = mysqli_query($conn, $sql);
        $row    = mysqli_fetch_array($result);
        $uin    = $row ? $row['uin'] : '';
    }

    $sql = "DELETE FROM visitemr WHERE id='$id'";
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Visit successfully DELETED.'); location.href='patient-details-visit-history.php?uin=$uin';</script>";
    } else {
        echo "Error deleting visit: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>