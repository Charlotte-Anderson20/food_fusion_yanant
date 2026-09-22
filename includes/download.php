<?php
if(isset($_GET['file'])) {
    $file = $_GET['file'];

    // Define the file path
    $file_path = 'path/to/your/files/' . $file;

    // Check if file exists
    if(file_exists($file_path)) {
        // Set the appropriate headers for file download
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
        header('Content-Length: ' . filesize($file_path));

        // Output the file to the browser
        readfile($file_path);
        exit;
    } else {
        echo 'File not found.';
    }
} else {
    echo 'No file specified.';
}
?>
