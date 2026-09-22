<?php
session_start();
include '../classes/db.php';

// Initialize response array
$response = array();

if (!isset($_SESSION['uid'])) {
    // User is not logged in, show message and redirect
    $_SESSION['favorite_message'] = 'You must be logged in to add recipes to your favorites. Please <a href="../users/login.php">log in</a>';
    header("Location: ../recipe_details.php?recipe_id=" . $_POST['recipe_id']);
    exit;
}

$user_id = $_SESSION['uid'];

// Check if recipe_id is set and valid
if (!isset($_POST['recipe_id']) || empty($_POST['recipe_id'])) {
    // Redirect with an invalid recipe ID message
    $_SESSION['favorite_message'] = 'Invalid recipe ID. Please try again.';
    header("Location: ../recipe_details.php?recipe_id=" . $_POST['recipe_id']);
    exit;
}

$recipe_id = (int)$_POST['recipe_id']; // Ensure it's an integer

// Check if the recipe exists in the database
$check_recipe_query = "SELECT COUNT(*) FROM recipes WHERE Recipe_id = ?";
$check_stmt = $conn->prepare($check_recipe_query);
$check_stmt->bind_param("i", $recipe_id);
$check_stmt->execute();
$check_stmt->bind_result($recipe_exists);
$check_stmt->fetch();
$check_stmt->close();

if ($recipe_exists == 0) {
    // Recipe does not exist, show message and redirect
    $_SESSION['favorite_message'] = 'Invalid recipe. Please try again.';
    header("Location: ../recipe_details.php?recipe_id=$recipe_id");
    exit;
}

// Check if the recipe is already in the user's favorites
$query = "SELECT COUNT(*) FROM user_favorites WHERE User_id = ? AND Recipe_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $user_id, $recipe_id);
$stmt->execute();
$stmt->bind_result($is_favorite);
$stmt->fetch();
$stmt->close();

if ($is_favorite > 0) {
    // Recipe already in favorites, show message and redirect
    $_SESSION['favorite_message'] = 'This recipe is already in your favorites.';
    header("Location: ../recipe_details.php?recipe_id=$recipe_id");
    exit;
}

// Add the recipe to the user's favorites
$insert_query = "INSERT INTO user_favorites (User_id, Recipe_id) VALUES (?, ?)";
$insert_stmt = $conn->prepare($insert_query);
$insert_stmt->bind_param("ii", $user_id, $recipe_id);

if ($insert_stmt->execute()) {
    // Redirect with a success message
    $_SESSION['favorite_message'] = 'Recipe successfully added to your favorites!';
    header("Location: ../recipe_details.php?recipe_id=$recipe_id");
} else {
    // Redirect with an error message
    $_SESSION['favorite_message'] = 'Something went wrong. Please try again later.';
    header("Location: ../recipe_details.php?recipe_id=$recipe_id");
}

$insert_stmt->close();
$conn->close();
exit;
?>
