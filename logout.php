<?php
session_start(); // Start the session

// Unset all session variables
session_unset();

// Destroy the session
session_destroy();

// Clear the session cookie if it exists
if (isset($_COOKIE[session_name()])) {
    // Set the cookie expiration time to the past (to delete it)
    setcookie(session_name(), '', time() - 3600, '/');
}

// Clear any other cookies you may want to unset (if applicable)
setcookie('cookie_consent', '', time() - 3600, '/');
setcookie('user_data', '', time() - 3600, '/');

// Redirect to the login page or homepage (optional)
header("Location: index.php"); // You can change this to another page if needed
exit();
?>
