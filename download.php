<?php
// Get the file name from the query parameter
$file = $_GET['file'];
$file_path = 'uploads/educational/' . $file;

// Ensure the file exists before allowing download
if (file_exists($file_path)) {
    // Get the file extension to determine content type
    $file_extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

    // Set the appropriate content type for the file
    if ($file_extension == 'pdf') {
        header('Content-Type: application/pdf');
    } elseif ($file_extension == 'mp4') {
        header('Content-Type: video/mp4');
    } else {
        header('Content-Type: application/octet-stream');
    }

    // Set headers for file download
    header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
    header('Content-Length: ' . filesize($file_path));

    // Read the file and send it to the user
    readfile($file_path);
    exit;
} else {
    echo "File not found.";
}
?>
