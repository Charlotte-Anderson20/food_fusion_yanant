<?php
session_start();
include('../../classes/db.php');

// Check if the user is logged in
if (!isset($_SESSION['uid'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['uid']; // Get User ID from session

// Variable to store error messages
$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form inputs
    $current_pass = trim($_POST['current_pass']);
    $new_pass = trim($_POST['new_pass']);
    $confirm_pass = trim($_POST['confirm_pass']);

    // Validate all fields are filled
    if (empty($current_pass) || empty($new_pass) || empty($confirm_pass)) {
        $error_message = "All fields are required.";
    }

    // Check if new passwords match
    elseif ($new_pass !== $confirm_pass) {
        $error_message = "New password and confirm password do not match.";
    } else {
        // Fetch the user's current password from the database
        $sql = "SELECT User_password FROM users WHERE User_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $stored_password = $row['User_password'];

            // Verify the current password
            if (!password_verify($current_pass, $stored_password)) {
                $error_message = "Current password is incorrect.";
            } else {
                // Hash the new password
                $hashed_new_password = password_hash($new_pass, PASSWORD_DEFAULT);

                // Update the password in the database
                $update_sql = "UPDATE users SET User_password = ? WHERE User_id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("si", $hashed_new_password, $user_id);

                if ($update_stmt->execute()) {
                    $_SESSION['success_message'] = "Password updated successfully.";
                    header("Location: ../changepassword.php"); // Redirect to the form page after success
                    exit;
                } else {
                    $error_message = "Error updating password. Please try again.";
                }
            }
        } else {
            $error_message = "User not found.";
        }
    }

    // Store error message in session if any
    if ($error_message) {
        $_SESSION['error_message'] = $error_message;
        header("Location: ../changepassword.php"); // Redirect to the form page after error
        exit;
    }
}
?>
