<?php
include('staffsession_check.php');
include('db_conn.php');

$id     = intval($_POST['id']);
$status = mysqli_real_escape_string($conn, $_POST['status']);

$sql = "UPDATE labemr SET status='$status' WHERE id=$id AND status='pending'";

if (mysqli_query($conn, $sql)) {
    $affected = mysqli_affected_rows($conn);
    echo json_encode([
        'success' => true,
        'updated' => $affected,
        'message' => $affected ? 'Updated' : 'Already updated — no changes made'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
}