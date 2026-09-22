<?php
session_start(); // Start the session

// Check if the user is logged in by checking the session variable 'uid'
if (!isset($_SESSION['uid'])) {
    // If the user is not logged in, redirect them to the login page
    header("Location: login.php");
    exit(); // Stop further execution
}

// Now you can access the user ID as: $_SESSION['uid']
$uid = $_SESSION['uid']; // Store the user ID for later use
?>
