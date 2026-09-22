<?php
include('classes/db.php');
session_start();

// Fetch most rated recipes
$mostRatedSql = "
    SELECT r.Recipe_id, r.Recipe_Title, r.recipe_image, AVG(rr.rating) as avg_rating
    FROM recipes r
    LEFT JOIN recipe_ratings rr ON r.Recipe_id = rr.Recipe_id
    GROUP BY r.Recipe_id
    ORDER BY avg_rating DESC
    LIMIT 5";  // Limit the number of most-rated recipes to display

$mostRatedResult = mysqli_query($conn, $mostRatedSql);
$mostRatedRecipes = mysqli_fetch_all($mostRatedResult, MYSQLI_ASSOC);

// Handle search queries
$searchQuery = $_POST['search'] ?? '';
$category = $_POST['category'] ?? '';
$cuisine = $_POST['cuisine'] ?? '';
$difficulty = $_POST['difficulty'] ?? '';

// Existing recipe query
$sql = "SELECT * FROM recipes WHERE 1";
if ($searchQuery) {
    $sql .= " AND Recipe_Title LIKE '%" . mysqli_real_escape_string($conn, $searchQuery) . "%'";
}
if ($category) {
    $sql .= " AND Category_id = '" . mysqli_real_escape_string($conn, $category) . "'";
}
if ($cuisine) {
    $sql .= " AND Cuisine_id = '" . mysqli_real_escape_string($conn, $cuisine) . "'";
}
if ($difficulty) {
    $sql .= " AND Difficulty_id = '" . mysqli_real_escape_string($conn, $difficulty) . "'";
}

$result = mysqli_query($conn, $sql);
$recipes = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Collections</title>
     <!-- Bootstrap CSS -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Bootstrap JS -->
    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/recipe_collect.css">
</head>
<body>

<!-- Navigation Bar -->
<?php include "includes/nav.php" ?>

<!-- Header Section with Video -->
<div class="header-video">
    <video autoplay muted loop>
        <source src="videos/recipe.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="header-caption">
        <h1>Welcome to Food Fusion</h1>
    </div>
</div>

<div class="container mt-5">


    <h1 class="text-center mb-4 text-wood">Search Recipes</h1>
    <form method="POST" class="mb-4 search-form">
        <div class="row justify-content-center">
            <div class="col-md-3 mb-3">
                <input type="text" name="search" class="form-control" placeholder="Search by title" value="<?php echo htmlspecialchars($searchQuery); ?>">
            </div>
            <div class="col-md-3 mb-3">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php
                    $categories = mysqli_query($conn, "SELECT * FROM categories");
                    while ($cat = mysqli_fetch_assoc($categories)) {
                        echo "<option value='{$cat['Category_id']}'" . ($cat['Category_id'] == $category ? ' selected' : '') . ">{$cat['Category_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <select name="cuisine" class="form-select">
                    <option value="">All Cuisines</option>
                    <?php
                    $cuisines = mysqli_query($conn, "SELECT * FROM cuisine");
                    while ($c = mysqli_fetch_assoc($cuisines)) {
                        echo "<option value='{$c['Cuisine_id']}'" . ($c['Cuisine_id'] == $cuisine ? ' selected' : '') . ">{$c['Cuisine_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <select name="difficulty" class="form-select">
                    <option value="">All Difficulties</option>
                    <?php
                    $difficulties = mysqli_query($conn, "SELECT * FROM difficulty");
                    while ($d = mysqli_fetch_assoc($difficulties)) {
                        echo "<option value='{$d['Difficulty_id']}'" . ($d['Difficulty_id'] == $difficulty ? ' selected' : '') . ">{$d['Difficulty_level']}</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="text-center mt-3">
            <button type="submit" class="btn btn-woods">Search</button>
        </div>
    </form>

    <div class="row">
        <?php if ($recipes): ?>
            <?php foreach ($recipes as $recipe): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-wood rounded">
                        <img src="assets/upload_recipe/<?php echo htmlspecialchars($recipe['recipe_image']); ?>" class="card-img-top" alt="Recipe Image">
                        <div class="card-body">
                            <h5 class="card-title text-truncate"><?php echo htmlspecialchars($recipe['Recipe_Title']); ?></h5>
                            <p class="card-text text-truncate"><?php echo htmlspecialchars(substr($recipe['Recipe_Description'], 0, 100)); ?>...</p>
                            <a href="recipe_details.php?recipe_id=<?php echo $recipe['Recipe_id']; ?>" class="btn btn-wood">View Recipe</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center">No recipes found.</p>
        <?php endif; ?>
    </div>
</div>
<?php include "includes/footer.php" ?>
</body>
</html>
