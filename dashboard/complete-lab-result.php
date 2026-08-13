<?php
include('session_check.php');
include('db_conn.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: labresults.php");
    exit();
}

// Sanitize inputs
$lab_id        = intval($_POST['lab_id']);
// FIX: field name is now 'completed_date' matching DB column
$completed_date = mysqli_real_escape_string($conn, $_POST['completed_date']);
$result_notes  = mysqli_real_escape_string($conn, trim($_POST['result_notes']));

// Validate required fields
if (empty($lab_id) || empty($completed_date)) {
    header("Location: labresults.php?error=Missing+required+fields");
    exit();
}

// Handle file upload
$result_file = '';
if (!empty($_FILES['result_file']['name'])) {
    $allowed_types = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
    $file_type     = mime_content_type($_FILES['result_file']['tmp_name']);
    $file_size     = $_FILES['result_file']['size'];
    $max_size      = 5 * 1024 * 1024; // 5MB

    if (!in_array($file_type, $allowed_types)) {
        header("Location: labresults.php?error=Invalid+file+type.+Only+PDF,+JPG,+PNG+allowed.");
        exit();
    }

    if ($file_size > $max_size) {
        header("Location: labresults.php?error=File+too+large.+Maximum+5MB.");
        exit();
    }

    $upload_dir = 'uploads/lab_results/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $ext         = pathinfo($_FILES['result_file']['name'], PATHINFO_EXTENSION);
    $filename    = 'lab_' . $lab_id . '_' . time() . '.' . $ext;
    $destination = $upload_dir . $filename;

    if (!move_uploaded_file($_FILES['result_file']['tmp_name'], $destination)) {
        header("Location: labresults.php?error=File+upload+failed.+Please+try+again.");
        exit();
    }

    $result_file = $filename;
}

// Build UPDATE query
// FIX: column is 'completed_date' (not 'completion_date')
if (!empty($result_file)) {
    $sql = "UPDATE labemr 
            SET status = 'Completed', 
                completed_date = '$completed_date', 
                result_notes = '$result_notes', 
                result_file = '$result_file' 
            WHERE id = $lab_id";
} else {
    $sql = "UPDATE labemr 
            SET status = 'Completed', 
                completed_date = '$completed_date', 
                result_notes = '$result_notes' 
            WHERE id = $lab_id";
}

if (mysqli_query($conn, $sql)) {
    header("Location: labresults.php?success=Lab+result+marked+as+completed+successfully.");
} else {
    header("Location: labresults.php?error=Database+error:+" . urlencode(mysqli_error($conn)));
}

mysqli_close($conn);
exit();