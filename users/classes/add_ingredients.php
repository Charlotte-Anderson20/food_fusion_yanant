<?php
// Include database connection file
include "../../classes/db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ingredientName = $_POST['ingredientName'];
    $recipeId = $_POST['recipe_id'];

    $sql = "INSERT INTO ingredient (IngredientName, Recipe_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('si', $ingredientName, $recipeId);
    $stmt->execute();

    header('Location: ingredients_list.php');
    exit();
}

$conn->close();
?>
