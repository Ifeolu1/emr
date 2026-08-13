<?php
include('db_conn.php');
$visit_id = isset($_POST['visit_id']) ? intval($_POST['visit_id']) : 0;
$sql = "SELECT * FROM prescriptionemr WHERE visit_id='$visit_id' ORDER BY id ASC";
$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) > 0){
    echo '<div class="table-responsive"><table class="table table-bordered table-sm">';
    echo '<thead><tr><th>Drug</th><th>Dosage</th><th>Duration</th><th>Notes</th></tr></thead><tbody>';
    while($p = mysqli_fetch_assoc($res)){
        echo '<tr>';
        echo '<td>' . htmlspecialchars($p['med_name'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($p['dosage'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($p['duration'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($p['assessment'] ?? '') . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
} else {
    echo '<p class="text-muted">No prescription found for this visit.</p>';
}
?>