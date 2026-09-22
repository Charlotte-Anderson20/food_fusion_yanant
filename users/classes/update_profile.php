<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include the database connection file
include('../../classes/db.php'); // Make sure the correct path to db.php is used

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the current user ID from the session
    $user_id = $_SESSION['uid'];

    // Get user details from the form
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // File upload section (optional)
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

        // Ensure the upload directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true); // Create directory if not exists
        }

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

            // Update the profile picture in the database
            $sql_update_picture = "UPDATE users SET profile_picture = ? WHERE User_id = ?";
            $stmt_update_picture = $conn->prepare($sql_update_picture);
            $stmt_update_picture->bind_param("si", $uploaded_file_path, $user_id);
            if (!$stmt_update_picture->execute()) {
                echo "Error: Could not update the profile picture in the database.";
            }
        } else {
            echo "Error: Failed to upload the file. Please try again.";
            exit;
        }
    }

    // Update the other user details (first_name, last_name, email, phone)
    $sql_update_details = "UPDATE users SET First_name = ?, Last_name = ?, Email = ?, phone = ? WHERE User_id = ?";
    $stmt_update_details = $conn->prepare($sql_update_details);
    $stmt_update_details->bind_param("ssssi", $first_name, $last_name, $email, $phone, $user_id);

    if ($stmt_update_details->execute()) {
        echo "Profile updated successfully!";
    } else {
        echo "Error: Could not update user details in the database.";
    }

    // Redirect after updating (optional)
    header("Location: ../edit_profile.php"); // Redirect to the edit profile page
    exit;
}
?>
