<?php
// add_comment.php
include('classes/db.php'); // Include database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $comment = $_POST['comment'];
    $recipe_id = $_POST['recipe_id'];
    $user_id = $_POST['user_id'];

    // Insert the comment into the database
    $sql = "INSERT INTO comments (recipe_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $recipe_id, $user_id, $comment);

    if ($stmt->execute()) {
        // Redirect back to the recipe details page after posting the comment
        header("Location: recipe_details.php?recipe_id=" . $recipe_id);
    } else {
        echo "Error posting comment: " . $stmt->error;
    }
}
