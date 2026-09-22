<?php
session_start(); // Start the session

// Include the database connection (adjust path as needed)
include('../classes/db.php'); // Assuming your database connection is in db.php

// Check if 'recipe_id' is passed via POST method
if (isset($_POST['recipe_id']) && is_numeric($_POST['recipe_id'])) {
    $recipe_id = $_POST['recipe_id']; // Get the recipe ID from the form
} else {
    echo "Recipe ID is missing or invalid.";
    exit; // Exit if recipe ID is not provided or invalid
}

// Handle adding to favorites
if (isset($_POST['favorite'])) {
    $user_id = $_SESSION['uid']; // Get the user ID from session

    // Check if the recipe is already in the user's favorites
    $checkQuery = "SELECT * FROM favorites WHERE User_id = ? AND Recipe_id = ?";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("ii", $user_id, $recipe_id);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    // Only insert if the recipe is not already in favorites
    if ($resultCheck->num_rows == 0) {
        $sql = "INSERT INTO favorites (User_id, Recipe_id) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $user_id, $recipe_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Handle removing from favorites
if (isset($_POST['remove_favorite'])) {
    $user_id = $_SESSION['uid']; // Get the user ID from session

    // Delete the record from favorites
    $sql = "DELETE FROM favorites WHERE User_id = ? AND Recipe_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $recipe_id);
    $stmt->execute();
    $stmt->close();
}

// Check if the recipe is already favorited by the user
$sqlCheckFavorite = "SELECT * FROM favorites WHERE User_id = ? AND Recipe_id = ?";
$stmtCheckFavorite = $conn->prepare($sqlCheckFavorite);
$stmtCheckFavorite->bind_param("ii", $_SESSION['uid'], $recipe_id);
$stmtCheckFavorite->execute();
$resultCheckFavorite = $stmtCheckFavorite->get_result();
$isFavorite = $resultCheckFavorite->num_rows > 0;
$stmtCheckFavorite->close();

// Query the database to get the recipe details
$sql = "SELECT * FROM recipes WHERE Recipe_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if the recipe exists
if ($result->num_rows > 0) {
    $recipe = $result->fetch_assoc(); // Fetch the recipe details

    // Display the recipe content
    echo "<h2>" . htmlspecialchars($recipe['Recipe_name']) . "</h2>";
    echo "<img src='" . htmlspecialchars($recipe['Recipe_image']) . "' alt='" . htmlspecialchars($recipe['Recipe_name']) . "' class='img-fluid'>";
    echo "<h4>Description:</h4>";
    echo "<p>" . nl2br(htmlspecialchars($recipe['Recipe_description'])) . "</p>"; // Assuming you have 'Recipe_description'
} else {
    echo "Recipe not found.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <h2>Recipe Title</h2>
                <!-- Recipe details will be displayed here -->

                <!-- Check if the recipe is already favorited by the user -->
                <?php if ($isFavorite): ?>
                    <form method="post">
                        <input type="hidden" name="recipe_id" value="<?php echo $recipe_id; ?>">
                        <button type="submit" name="remove_favorite" class="btn btn-danger">Remove from Favorites</button>
                    </form>
                <?php else: ?>
                    <form method="post">
                        <input type="hidden" name="recipe_id" value="<?php echo $recipe_id; ?>">
                        <button type="submit" name="favorite" class="btn btn-primary">Add to Favorites</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
