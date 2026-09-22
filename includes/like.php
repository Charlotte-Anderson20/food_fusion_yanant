<?php
session_start();
include '../db.php'; // Database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipe_id = intval($_POST['recipe_id']);
    $user_id = isset($_SESSION['uid']) ? intval($_SESSION['uid']) : null;
    $session_id = session_id();

    if ($recipe_id) {
        // Check if the user has already liked the recipe
        $query = $user_id ? 
            "SELECT liked FROM interactions WHERE Recipe_id = ? AND User_id = ?" : 
            "SELECT liked FROM interactions WHERE Recipe_id = ? AND session_id = ?";

        $stmt = $conn->prepare($query);
        if ($user_id) {
            $stmt->bind_param("ii", $recipe_id, $user_id);
        } else {
            $stmt->bind_param("is", $recipe_id, $session_id);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $interaction = $result->fetch_assoc();
            $liked = $interaction['liked'] ? 0 : 1; // Toggle like status

            // Update like status
            $query = $user_id ? 
                "UPDATE interactions SET liked = ? WHERE Recipe_id = ? AND User_id = ?" : 
                "UPDATE interactions SET liked = ? WHERE Recipe_id = ? AND session_id = ?";

            $stmt = $conn->prepare($query);
            if ($user_id) {
                $stmt->bind_param("iii", $liked, $recipe_id, $user_id);
            } else {
                $stmt->bind_param("iis", $liked, $recipe_id, $session_id);
            }
            $stmt->execute();

            echo $liked ? "liked" : "unliked"; // Return success or failure
        } else {
            // If no interaction record exists, insert a new one
            $liked = 1; // Set initial like status to 1
            $query = "INSERT INTO interactions (User_id, session_id, Recipe_id, liked) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            if ($user_id) {
                $stmt->bind_param("isis", $user_id, $session_id, $recipe_id, $liked);
            } else {
                $stmt->bind_param("iiss", $user_id, $session_id, $recipe_id, $liked);
            }
            $stmt->execute();

            echo "liked"; // Return success
        }
    } else {
        echo "error";
    }
}
?>
