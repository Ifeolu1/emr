<?php 
include('db_conn.php');

if(isset($_REQUEST['visit_id'])){
    $visit_id = mysqli_real_escape_string($conn, $_REQUEST['visit_id']);

    // Fetch the UIN before deleting so we can redirect back correctly
    $sql    = "SELECT uin FROM prescriptionemr WHERE visit_id='$visit_id' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $row    = mysqli_fetch_assoc($result);
    $uin    = $row['uin'] ?? '';

    // Delete all prescription rows belonging to this visit
    $sql = "DELETE FROM prescriptionemr WHERE visit_id='$visit_id'";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Medical history record successfully DELETED.'); location.href='patient-details-medical-history.php?uin=$uin';</script>";
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>