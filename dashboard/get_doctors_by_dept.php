<?php
include('db_conn.php');

$department = isset($_POST['department']) ? mysqli_real_escape_string($conn, $_POST['department']) : '';

if($department){
    $sql = "SELECT fullname FROM staffemr WHERE role='$department' ORDER BY fullname ASC";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) > 0){
        echo '<option value="">Select Doctor</option>';
        while($row = mysqli_fetch_assoc($res)){
            echo '<option value="' . htmlspecialchars($row['fullname']) . '">' . htmlspecialchars($row['fullname']) . '</option>';
        }
    } else {
        echo '<option value="">No doctors found</option>';
    }
} else {
    echo '<option value="">Select Department First</option>';
}
?>