<?php
session_start();
include("../classes/db.php");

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


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Recipe</title>
    <!-- <link rel="stylesheet" href="../assets/css/dashboard.css"> -->
    <link rel="stylesheet" href="../assets/css/recipe.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 p-0">
            <div class="leftbar">
                <?php include '../includes/leftbar.php'; ?>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4 dashboard-content">
            <?php include '../includes/dashprofile.php'; ?>

          <!-- Profile Dropdown -->
          <div class="dashboard-header">
                    <nav class="navbar">
                        <div class="navbar-container position-relative">
                            <div class="user-profile" onclick="toggleDropdown()">
                                <div class="user-image">
                                    <img src="<?php echo isset($profileImage) && $profileImage ? $imagePath : '../uploads/profile_images/default.jpg'; ?>" alt="Profile Image" class="rounded-circle">
                                </div>
                                <span class="user-name ms-2"><?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></span>
                            </div>

                            <div id="profile-dropdown" class="profile-dropdown">
                                <a href="edit_profile.php"><i class="bi bi-pencil-square"></i> Edit Profile</a>
                                <a href="changepassword.php"><i class="bi bi-lock"></i> Change Password</a>
                                <a href="view_profile.php"><i class="bi bi-image-fill"></i> View Profile</a>
                                <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                            </div>
                        </div>
                    </nav>
                </div>


            <div class="content">
                <div class="add-recipe-card">
                    <h2>Add Recipe</h2>

                    <?php if (!empty($success_message)) { ?>
                        <p class="success-message" style="color: green; font-weight: bold;">
                            <?php echo $success_message; ?>
                        </p>
                    <?php } ?>
                    <?php if (!empty($error_message)) { ?>
                        <p class="error-message"><?php echo $error_message; ?></p>
                    <?php } ?>

                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="input-group">
                            <label for="recipe_title">Recipe Title:</label>
                            <input type="text" name="recipe_title" id="recipe_title" required>
                        </div>

                        <div class="input-group">
                            <label for="prepare_time">Preparation Time (in minutes):</label>
                            <input type="number" name="prepare_time" id="prepare_time" required>
                        </div>

                        <div class="input-group">
                            <label for="cooking_time">Cooking Time (in minutes):</label>
                            <input type="number" name="cooking_time" id="cooking_time" required>
                        </div>

                        <div class="input-group">
                            <label for="yields">Yields (e.g., 8 servings):</label>
                            <input type="text" name="yields" id="yields" required>
                        </div>

                        <div class="input-group">
                            <label for="ingredients">Ingredients:</label>
                            <div id="ingredients-wrapper">
                                <input type="text" name="ingredients[]" required placeholder="Enter ingredient">
                            </div>
                            <button type="button" id="add-ingredient-btn">Add Another Ingredient</button>
                        </div>

                        <div class="input-group">
        <label for="category_name">Category</label>
        <select name="category_id" id="category_name" required>
            <?php foreach ($categories as $category) { ?>
                <option value="<?php echo $category['Category_id']; ?>"><?php echo htmlspecialchars($category['Category_name']); ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="input-group">
        <label for="cuisine_name">Cuisine Type:</label>
        <select name="cuisine_name" id="cuisine_name" required>
            <?php foreach ($cuisines as $cuisine) { ?>
                <option value="<?php echo $cuisine; ?>"><?php echo $cuisine; ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="input-group">
        <label for="dietary_name">Dietary Preference:</label>
        <select name="dietary_name" id="dietary_name" required>
            <?php foreach ($dietary_preferences as $dietary) { ?>
                <option value="<?php echo $dietary; ?>"><?php echo $dietary; ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="input-group">
        <label for="difficulty_level">Difficulty Level:</label>
        <select name="difficulty_level" id="difficulty_level" required>
            <?php foreach ($difficulty_levels as $difficulty) { ?>
                <option value="<?php echo $difficulty; ?>"><?php echo $difficulty; ?></option>
            <?php } ?>
        </select>
    </div>

                        <div class="input-group">
                            <label for="recipe_description">Recipe Description:</label>
                            <textarea name="recipe_description" id="recipe_description" required></textarea>
                        </div>

    <div class="input-group" style="margin-bottom: 20px;">
    <label for="recipe_image" style="font-size: 16px; font-weight: bold; color: #D27A93;">Recipe Image:</label>
    <input type="file" name="recipe_image" id="recipe_image" onchange="previewImage(event)" style="padding: 8px; margin-top: 5px; border-radius: 5px; border: 1px solid #D27A93; width: 90%; box-sizing: border-box;">
</div>

<div id="image_preview" style="text-align: center; margin-top: 20px;">
    <img id="preview" src="" alt="Image Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); display: none;">
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const reader = new FileReader();

        reader.onload = function(e) {
            const preview = document.getElementById('preview');
            preview.src = e.target.result;
            preview.style.display = 'block';  // Show the image
        };

        if (file) {
            reader.readAsDataURL(file);
        }
    }
</script>


                        <button type="submit" class="save-btn">Add Recipe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
   function toggleDropdown() {
        const dropdown = document.getElementById('profile-dropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }
</script>

<script>

    document.getElementById("add-ingredient-btn").addEventListener("click", function() {
    var ingredientsWrapper = document.getElementById("ingredients-wrapper");
    var newIngredientInput = document.createElement("input");
    newIngredientInput.type = "text";
    newIngredientInput.name = "ingredients[]";
    newIngredientInput.placeholder = "Enter ingredient";
    newIngredientInput.required = true;
    ingredientsWrapper.appendChild(newIngredientInput);
});
    // clear the success message
    if (window.location.search.includes('success=1')) {
        const url = new URL(window.location.href);
        url.searchParams.delete('success');
        window.history.replaceState({}, document.title, url);
    }

   
</script>
</body>
</html>
