<?php
session_start();
include '../../classes/db.php';

// Ensure user is logged in
if (!isset($_SESSION['uid'])) {
    header("Location: users/login.php");
    exit();
}

// Check if recipe_id is passed in the URL and is valid
if (isset($_GET['recipe_id']) && is_numeric($_GET['recipe_id'])) {
    $recipe_id = (int) $_GET['recipe_id'];

    // Check database connection
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Begin a transaction to ensure all related tables are updated correctly
    mysqli_begin_transaction($conn);

    try {
        // First, delete related ratings
        $delete_ratings_query = "DELETE FROM recipe_ratings WHERE Recipe_id = ?";
        $stmt = mysqli_prepare($conn, $delete_ratings_query);
        if (!$stmt) {
            die("Failed to prepare statement for deleting ratings: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, "i", $recipe_id);
        if (!mysqli_stmt_execute($stmt)) {
            die("Error deleting ratings: " . mysqli_error($conn));
        }

        // Then, delete related notifications
        $delete_notifications_query = "DELETE FROM notifications WHERE Recipe_id = ?";
        $stmt = mysqli_prepare($conn, $delete_notifications_query);
        if (!$stmt) {
            die("Failed to prepare statement for deleting notifications: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, "i", $recipe_id);
        if (!mysqli_stmt_execute($stmt)) {
            die("Error deleting notifications: " . mysqli_error($conn));
        }

        // Delete related instructions
        $delete_instructions_query = "DELETE FROM instructions WHERE Recipe_id = ?";
        $stmt = mysqli_prepare($conn, $delete_instructions_query);
        if (!$stmt) {
            die("Failed to prepare statement for deleting instructions: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, "i", $recipe_id);
        if (!mysqli_stmt_execute($stmt)) {
            die("Error deleting instructions: " . mysqli_error($conn));
        }

        // Delete related nutrition records
        $delete_nutrition_query = "DELETE FROM nutrition WHERE Recipe_id = ?";
        $stmt = mysqli_prepare($conn, $delete_nutrition_query);
        if (!$stmt) {
            die("Failed to prepare statement for deleting nutrition: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, "i", $recipe_id);
        if (!mysqli_stmt_execute($stmt)) {
            die("Error deleting nutrition: " . mysqli_error($conn));
        }

        // Then, delete ingredients related to the recipe
        $delete_ingredients_query = "DELETE FROM ingredient WHERE Recipe_id = ?";
        $stmt = mysqli_prepare($conn, $delete_ingredients_query);
        if (!$stmt) {
            die("Failed to prepare statement for deleting ingredients: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, "i", $recipe_id);
        if (!mysqli_stmt_execute($stmt)) {
            die("Error deleting ingredients: " . mysqli_error($conn));
        }

        // Now, delete the recipe itself
        $delete_recipe_query = "DELETE FROM recipes WHERE Recipe_id = ?";
        $stmt = mysqli_prepare($conn, $delete_recipe_query);
        if (!$stmt) {
            die("Failed to prepare statement for deleting recipe: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, "i", $recipe_id);
        if (!mysqli_stmt_execute($stmt)) {
            die("Error deleting recipe: " . mysqli_error($conn));
        }

        // If all queries were successful, commit the transaction
        mysqli_commit($conn);

        // Redirect to the recipe management page after deletion
        header("Location: ../manage_recipe.php?status=success");
        exit();
    } catch (Exception $e) {
        // If an error occurs, roll back the transaction
        mysqli_rollback($conn);
        die("Error deleting recipe: " . $e->getMessage());
    }
} else {
    // If recipe_id is not provided or invalid, redirect back to the recipe management page
    header("Location: manage_recipe.php");
    exit();
}
?>
