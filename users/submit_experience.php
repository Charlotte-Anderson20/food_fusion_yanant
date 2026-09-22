<?php
session_start();
if (!isset($_SESSION['uid'])) {
    echo "You need to log in to submit a cooking tip.";
    exit; // Stop execution if not logged in
}
include("../classes/db.php"); // Assuming db connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $experienceText = mysqli_real_escape_string($conn, $_POST['experience_text']);
    $userId = $_SESSION['uid'];

    // Insert experience into database without image
    $query = "INSERT INTO cooking_experiences (User_id, experience) VALUES ('$userId', '$experienceText')";
    
    if (mysqli_query($conn, $query)) {
        header('Location: ../community_cook.php'); // Redirect back to the dashboard
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>
