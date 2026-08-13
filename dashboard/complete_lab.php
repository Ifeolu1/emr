<?php
include('staffsession_check.php');
include('db_conn.php');

header('Content-Type: application/json'); // Always return JSON

// Validate lab_id
if (!isset($_POST['lab_id']) || empty($_POST['lab_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing lab ID']);
    exit;
}

$lab_id         = intval($_POST['lab_id']);
$completed_date = mysqli_real_escape_string($conn, trim($_POST['completed_date']));
$result_notes   = mysqli_real_escape_string($conn, trim($_POST['result_notes'])); // matches textarea name="result_note"

if (empty($completed_date)) {
    echo json_encode(['success' => false, 'message' => 'Completion date is required']);
    exit;
}

// Handle file upload
$result_file = '';
if (!empty($_FILES['result_file']['name'])) {
    $allowed_types = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
    $file_type     = mime_content_type($_FILES['result_file']['tmp_name']);
    $file_size     = $_FILES['result_file']['size'];

    if (!in_array($file_type, $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Only PDF, JPG, PNG allowed.']);
        exit;
    }

    if ($file_size > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'File too large. Maximum 5MB.']);
        exit;
    }

    $upload_dir = 'uploads/lab_results/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $ext         = pathinfo($_FILES['result_file']['name'], PATHINFO_EXTENSION);
    $filename    = 'lab_' . $lab_id . '_' . time() . '.' . $ext;
    $destination = $upload_dir . $filename;

    if (!move_uploaded_file($_FILES['result_file']['tmp_name'], $destination)) {
        echo json_encode(['success' => false, 'message' => 'File upload failed. Please try again.']);
        exit;
    }

    $result_file = $filename;
}

// Build UPDATE query
if (!empty($result_file)) {
    $sql = "UPDATE labemr 
            SET status = 'completed', 
                completed_date = '$completed_date', 
                result_notes = '$result_notes', 
                result_file = '$result_file' 
            WHERE id = $lab_id";
} else {
    $sql = "UPDATE labemr 
            SET status = 'completed', 
                completed_date = '$completed_date', 
                result_notes = '$result_notes' 
            WHERE id = $lab_id";
}

if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true, 'message' => 'Lab test marked as completed.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
exit;