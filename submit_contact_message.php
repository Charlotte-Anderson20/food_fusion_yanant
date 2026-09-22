<?php
// Include the database connection
include('classes/db.php'); // Assuming db.php contains the $conn connection variable

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    // Start session and get the user ID if logged in
    session_start();
    $user_id = isset($_SESSION['uid']) ? $_SESSION['uid'] : NULL;  // NULL for guests

    // Prepare the insert query: use NULL for User_id if the user is not logged in
    $sql = "INSERT INTO contact_messages (User_id, email, subject, message_text) 
            VALUES (" . ($user_id ? "'$user_id'" : "NULL") . ", '$email', '$subject', '$message')";
    
    // Execute the query and handle success or failure
    if (mysqli_query($conn, $sql)) {
        echo "Your message has been sent successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
