<?php
require_once '../classes/db.php'; // Database connection

// Start session and check if user is logged in

if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}
$userId = $_SESSION['uid'];

// Fetch total recipes uploaded by the user
$query = "SELECT COUNT(*) as totalRecipes FROM recipes WHERE User_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$totalRecipes = $result->fetch_assoc()['totalRecipes'];

// Fetch total comments on user's recipes
$query = "SELECT COUNT(*) as totalComments 
          FROM recipe_ratings r
          INNER JOIN recipes rp ON r.Recipe_id = rp.Recipe_id
          WHERE rp.User_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$totalComments = $result->fetch_assoc()['totalComments'];

// Fetch average rating of user's recipes
$query = "SELECT AVG(rr.Rating) as averageRating 
          FROM recipe_ratings rr
          INNER JOIN recipes r ON rr.Recipe_id = r.Recipe_id
          WHERE r.User_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$averageRating = $result->fetch_assoc()['averageRating'];
$averageRating = $averageRating ? round($averageRating, 1) : 0;

// Fetch recipes and their ingredients
$query = "SELECT Recipe_id, Recipe_title, prepare_time, recipe_image FROM recipes WHERE User_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$recipes = [];

while ($row = $result->fetch_assoc()) {
    // Fetch ingredients for each recipe
    $recipeId = $row['Recipe_id'];
    $ingredientQuery = "SELECT IngredientName FROM ingredient WHERE Recipe_id = ?";
    $ingredientStmt = $conn->prepare($ingredientQuery);
    $ingredientStmt->bind_param("i", $recipeId);
    $ingredientStmt->execute();
    $ingredientResult = $ingredientStmt->get_result();
    
    $ingredients = [];
    while ($ingredientRow = $ingredientResult->fetch_assoc()) {
        $ingredients[] = $ingredientRow['IngredientName'];
    }

    $row['ingredients'] = $ingredients;
    $recipes[] = $row;
}

// Export variables for use in dashboard.php
return compact('totalRecipes', 'totalComments', 'averageRating', 'recipes');
?>
