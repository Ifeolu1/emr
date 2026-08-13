<?php 
include('db_conn.php');

if(isset($_REQUEST['id'])){
    // Fetch the UIN before deleting so we can redirect back correctly
    $id = mysqli_real_escape_string($conn, $_REQUEST['id']);

    $sql = "SELECT uin FROM prescriptionemr WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $uin = $row['uin'] ?? '';

    // Fix 1: correct table name
    $sql = "DELETE FROM prescriptionemr WHERE id='$id'";

    if(mysqli_query($conn, $sql)){
        // Fix 2: semicolon after alert; Fix 3: pass uin back in redirect
        echo "<script>alert('Prescription record successfully DELETED.'); location.href='patient-details-prescription.php?uin=$uin';</script>";
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>