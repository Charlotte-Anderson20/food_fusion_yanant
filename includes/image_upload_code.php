<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// File upload validation and handling
if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
    // File properties
    $file_name = $_FILES['profile_picture']['name'];
    $file_tmp_name = $_FILES['profile_picture']['tmp_name'];
    $file_size = $_FILES['profile_picture']['size'];
    $file_error = $_FILES['profile_picture']['error'];

    // Get file extension
    $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // Define allowed file types
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

    // Define maximum file size (5MB)
    $max_file_size = 5 * 1024 * 1024;

    // Upload directory
    $upload_dir = "../uploads/profile_images/";

    // Generate unique file name to avoid conflicts
    $unique_file_name = time() . '_' . uniqid() . '.' . $file_extension;
    $target_file = $upload_dir . $unique_file_name;

    // File validation
    if (!in_array($file_extension, $allowed_extensions)) {
        echo "Error: Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
        exit;
    }

    if ($file_size > $max_file_size) {
        echo "Error: File size exceeds the maximum limit of 5MB.";
        exit;
    }

    // Attempt to move the uploaded file to the target directory
    if (move_uploaded_file($file_tmp_name, $target_file)) {
        // File uploaded successfully
        $uploaded_file_path = $unique_file_name; // This is the file name to save in the database

        // Get the User_id from session
        $user_id = $_SESSION['uid'];

        // Include database connection
        include('../classes/db.php');

        // Save the path in the database for the current user
        $sql_update = "UPDATE users SET Profile_picture = ? WHERE User_id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("si", $uploaded_file_path, $user_id);

        if ($stmt_update->execute()) {
            echo "Profile picture updated successfully!";
        } else {
            echo "Error: Could not update the profile picture in the database.";
        }
    } else {
        echo "Error: Failed to upload the file. Please try again.";
        exit;
    }
} else {
    // No file uploaded or error occurred
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] != 0) {
        echo "Error: " . $_FILES['profile_picture']['error'];
        exit;
    }
}
?>
