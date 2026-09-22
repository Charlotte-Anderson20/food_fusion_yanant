<?php
session_start();
include("../classes/db.php");

$user_id = $_SESSION['uid'];

$query = "SELECT r.Recipe_id, r.recipe_image, r.Recipe_title 
          FROM recipes r 
          INNER JOIN user_favorites uf ON r.Recipe_id = uf.Recipe_id
          WHERE uf.User_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Favorite Recipes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .favorite-recipes-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
        }
        .favorite-recipe {
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
            width: 200px;
            text-align: center;
        }
        .favorite-recipe img {
            width: 100%;
            height: auto;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2 class="text-center">Your Favorite Recipes</h2>
        <div class="favorite-recipes-container">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="favorite-recipe">';
                    echo '<img src="../assets/upload_recipe/' . htmlspecialchars($row['recipe_image']) . '" alt="Recipe Image">';
                    echo '<h3>' . htmlspecialchars($row['Recipe_title']) . '</h3>';
                    echo '</div>';
                }
            } else {
                echo '<p>You have no favorite recipes yet.</p>';
            }
            ?>
        </div>
    </div>
</body>
</html>
