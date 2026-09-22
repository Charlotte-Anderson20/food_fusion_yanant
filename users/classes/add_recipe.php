<?php
session_start();
include '../../classes/db.php';

// Ensure user is logged in
if (!isset($_SESSION['uid'])) {
    header("Location: users/login.php");
    exit();
}

$user_id = $_SESSION['uid'];

$success_message = "";
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $success_message = "Recipe successfully added!";
}

// Fetch dynamic options from the database
$cuisines = [];
$dietary_preferences = [];
$difficulty_levels = [];

// Fetch cuisines
$sql_cuisines = "SELECT Cuisine_name FROM cuisine";
$result_cuisines = mysqli_query($conn, $sql_cuisines);
while ($row = mysqli_fetch_assoc($result_cuisines)) {
    $cuisines[] = $row['Cuisine_name'];
}

// Fetch dietary preferences
$sql_dietary = "SELECT Dietary_name FROM dietary";
$result_dietary = mysqli_query($conn, $sql_dietary);
while ($row = mysqli_fetch_assoc($result_dietary)) {
    $dietary_preferences[] = $row['Dietary_name'];
}

// Fetch difficulty levels
$sql_difficulty = "SELECT Difficulty_level FROM difficulty";
$result_difficulty = mysqli_query($conn, $sql_difficulty);
while ($row = mysqli_fetch_assoc($result_difficulty)) {
    $difficulty_levels[] = $row['Difficulty_level'];
}

// Fetch categories from the categories table
$sql_categories = "SELECT Category_id, Category_name FROM categories";
$result_categories = mysqli_query($conn, $sql_categories);

$categories = [];
if ($result_categories) {
    while ($row = mysqli_fetch_assoc($result_categories)) {
        $categories[] = $row;
    }
}
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipe_title = mysqli_real_escape_string($conn, $_POST['recipe_title']);
    $prepare_time = mysqli_real_escape_string($conn, $_POST['prepare_time']);
    $cooking_time = mysqli_real_escape_string($conn, $_POST['cooking_time']);
    $yields = mysqli_real_escape_string($conn, $_POST['yields']);
    $ingredients = $_POST['ingredients'];
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $cuisine_name = mysqli_real_escape_string($conn, $_POST['cuisine_name']);
    $dietary_name = mysqli_real_escape_string($conn, $_POST['dietary_name']);
    $difficulty_level = mysqli_real_escape_string($conn, $_POST['difficulty_level']);
    $recipe_description = mysqli_real_escape_string($conn, $_POST['recipe_description']);
    $season = mysqli_real_escape_string($conn, $_POST['season']);
    $featured_date = mysqli_real_escape_string($conn, $_POST['featured_date']);
    $recipe_image = mysqli_real_escape_string($conn, $_FILES['recipe_image']['name']);
    $image_temp = $_FILES['recipe_image']['tmp_name'];

    // Ensure the directory exists before moving the file
    $image_path = '../assets/upload_recipe/' . $recipe_image;
    if (!is_dir('../assets/upload_recipe')) {
        mkdir('../assets/upload_recipe', 0777, true); // Create directory if it doesn't exist
    }

    if ($recipe_image) {
        // Move the uploaded file to the target directory
        move_uploaded_file($image_temp, $image_path);
    }

    // Fetch corresponding IDs for cuisine, dietary, and difficulty
    $cuisine_id_query = "SELECT Cuisine_id FROM cuisine WHERE Cuisine_name = '$cuisine_name'";
    $result_cuisine = mysqli_query($conn, $cuisine_id_query);
    $cuisine_id = mysqli_fetch_assoc($result_cuisine)['Cuisine_id'];

    $dietary_id_query = "SELECT Dietary_id FROM dietary WHERE Dietary_name = '$dietary_name'";
    $result_dietary = mysqli_query($conn, $dietary_id_query);
    $dietary_id = mysqli_fetch_assoc($result_dietary)['Dietary_id'];

    $difficulty_id_query = "SELECT Difficulty_id FROM difficulty WHERE Difficulty_level = '$difficulty_level'";
    $result_difficulty = mysqli_query($conn, $difficulty_id_query);
    $difficulty_id = mysqli_fetch_assoc($result_difficulty)['Difficulty_id'];

    // Insert the recipe into the database (without Featured_recipe column)
    $sql_recipe = "INSERT INTO recipes (User_id, Recipe_title, Prepare_time, Cooking_time, Yields, Category_id, Cuisine_id, Dietary_id, Difficulty_id, Recipe_description, Recipe_image) 
    VALUES ('$user_id', '$recipe_title', '$prepare_time', '$cooking_time', '$yields', '$category_id', '$cuisine_id', '$dietary_id', '$difficulty_id', '$recipe_description', '$recipe_image')";
    $result_recipe = mysqli_query($conn, $sql_recipe);

    if ($result_recipe) {
        // Get the Recipe_id of the newly inserted recipe
        $recipe_id = mysqli_insert_id($conn);

        // Insert ingredients into the ingredients table
        foreach ($ingredients as $ingredient) {
            $sql_ingredient = "INSERT INTO ingredient (Recipe_id, IngredientName) VALUES ('$recipe_id', '$ingredient')";
            mysqli_query($conn, $sql_ingredient);
        }

        // Insert into featured_recipes table if featured (with Recipe_id as foreign key)
        if (isset($_POST['featured_recipe']) && $_POST['featured_recipe'] == 'on') {
            $sql_featured = "INSERT INTO featured_recipes (Recipe_id, User_id, featured_date) 
                            VALUES ('$recipe_id', '$user_id', NOW())";
            mysqli_query($conn, $sql_featured);
        }

        // Redirect with success message
        header("Location: recipe_add_card.php?success=1");
        exit();
    } else {
        $error_message = "Error adding recipe: " . mysqli_error($conn);
    }
}
?>