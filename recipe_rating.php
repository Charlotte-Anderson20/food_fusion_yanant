<?php
// Include the database connection
include('classes/db.php');

// Check if recipe_id is provided in the URL
if (isset($_GET['recipe_id'])) {
    $recipe_id = intval($_GET['recipe_id']); // Sanitize recipe_id from URL
} else {
    echo "Recipe ID not provided!";
    exit;
}

// Start a session for guests if needed
session_start();

// Handle the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate the data
    $rating = isset($_POST['rating']) ? floatval($_POST['rating']) : null;
    $comment = isset($_POST['comment']) ? mysqli_real_escape_string($conn, trim($_POST['comment'])) : '';
    $recipe_id = isset($_POST['recipe_id']) ? intval($_POST['recipe_id']) : null;

    // Check if the rating is valid if it is provided
    if (($rating === null || ($rating >= 1 && $rating <= 5)) && $recipe_id) {
        // Check if the user is logged in (session 'uid') or a guest
        if (isset($_SESSION['uid'])) {
            // Logged-in user
            $user_id = $_SESSION['uid'];
            $guest_id = null; // No guest ID for logged-in users

            // Get the recipe creator's user_id
            $queryCreator = "SELECT User_id FROM recipes WHERE Recipe_id = ?";
            $stmtCreator = $conn->prepare($queryCreator);
            $stmtCreator->bind_param("i", $recipe_id);
            $stmtCreator->execute();
            $resultCreator = $stmtCreator->get_result();
            $creator = $resultCreator->fetch_assoc();
            $creatorId = $creator['User_id'];

            // If the user is the creator, prevent rating
            if ($user_id == $creatorId) {
                // Redirect with error message
                header("Location: recipe_details.php?recipe_id=" . $recipe_id . "&error_message=You cannot rate your own recipe.");
                exit;
            }
        } else {
            // Guest user
            if (!isset($_SESSION['guest_id'])) {
                $_SESSION['guest_id'] = uniqid('guest_', true); // Generate a unique guest ID
            }
            $guest_id = $_SESSION['guest_id'];
            $user_id = null; // No user ID for guests
        }

        // Check if the user or guest has already rated the recipe
        $queryCheck = "SELECT * FROM recipe_ratings WHERE Recipe_id = ? AND (User_id = ? OR Guest_id = ?)";
        $stmtCheck = $conn->prepare($queryCheck);
        $stmtCheck->bind_param("iss", $recipe_id, $user_id, $guest_id);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();

        if ($resultCheck->num_rows > 0) {
            // Redirect with error message
            header("Location: recipe_details.php?recipe_id=" . $recipe_id . "&error_message=You have already rated or commented on this recipe!");
            exit;
        }
        
        // Prepare the SQL query for inserting ratings and comments
        if ($user_id) {
            // For logged-in users
            $sql_insert = "
                INSERT INTO recipe_ratings (Recipe_id, User_id, rating, comment, created_at)
                VALUES ('$recipe_id', '$user_id', '$rating', '$comment', NOW())
            ";
        } else {
            // For guests
            $sql_insert = "
                INSERT INTO recipe_ratings (Recipe_id, Guest_id, rating, comment, created_at)
                VALUES ('$recipe_id', '$guest_id', '$rating', '$comment', NOW())
            ";
        }

        // After successful insertion into the database
        if (mysqli_query($conn, $sql_insert)) {
            // Get the recipe creator's user_id for notifications
            if (isset($creatorId) && $creatorId !== null) {
                // If there's a rating (like)
                if ($rating !== null && $rating >= 1 && $rating <= 5) {
                    $notificationQuery = "INSERT INTO notifications (User_id, Recipe_id, Notification_type, Message) 
                                          VALUES (?, ?, 'Like', ?)";
                    $stmtNotification = $conn->prepare($notificationQuery);
                    $message = "Your recipe has been liked!";
                    $stmtNotification->bind_param("iis", $creatorId, $recipe_id, $message);
                    $stmtNotification->execute();
                }

                // If there's a comment
                if (!empty($comment)) {
                    $notificationQuery = "INSERT INTO notifications (User_id, Recipe_id, Notification_type, Message) 
                                          VALUES (?, ?, 'Comment', ?)";
                    $stmtNotification = $conn->prepare($notificationQuery);
                    $message = "Your recipe has received a new comment!";
                    $stmtNotification->bind_param("iis", $creatorId, $recipe_id, $message);
                    $stmtNotification->execute();
                }
            }

            // Redirect to the recipe details page with success parameter
            header("Location: recipe_details.php?recipe_id=" . $recipe_id . "&success=true");
            exit(); // Ensure no further code is executed after redirection
        } else {
            echo "Error submitting rating: " . mysqli_error($conn);
        }

    } else {
        echo "Invalid rating or recipe ID.";
    }
}
?>
