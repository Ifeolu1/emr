<?php
include 'db_conn.php'; // your database connection file

if (isset($_POST['department'])) {
    $department = mysqli_real_escape_string($conn, $_POST['department']);

    $sql = "SELECT DISTINCT `fullname` FROM staffemr WHERE `role` = '$department' ORDER BY `fullname` ASC";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo '<option disabled selected value="">Select Doctor</option>';
        while ($doctor = mysqli_fetch_assoc($result)) {
            echo '<option value="' . htmlspecialchars($doctor['fullname']) . '">' . htmlspecialchars($doctor['fullname']) . '</option>';
        }
    } else {
        echo '<option disabled selected value="">No doctors found</option>';
    }
}
?>