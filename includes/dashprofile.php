<?php
// Start session if it's not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include the database connection file
require_once '../classes/db.php'; // Adjust the path if needed

// Ensure user is logged in
if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}

// Assuming $conn is the variable for your database connection from dbconnect.php
$uid = $_SESSION['uid'];

// Fetch profile image, first name, and last name for the logged-in user
$query = "SELECT Profile_picture, First_name, Last_name FROM users WHERE User_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $uid);
$stmt->execute();
$stmt->bind_result($profileImage, $firstName, $lastName);
$stmt->fetch();
$stmt->close();

// Set the path for the profile image
$imagePath = '../uploads/profile_images/' . $profileImage;
?>