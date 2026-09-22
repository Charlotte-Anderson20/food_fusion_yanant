<?php
session_start();
include("../classes/db.php"); // Ensure this connects to your database

// Ensure user is logged in
if (!isset($_SESSION['uid'])) {
    header("Location: users/login.php");
    exit();
}

$user_id = $_SESSION['uid'];

if (isset($_GET['recipe_id'])) {
    $recipe_id = $_GET['recipe_id'];

    // Fetch recipe details including the image
    $sql_recipe = "
    SELECT 
        r.Recipe_id, 
        r.Recipe_title, 
        r.prepare_time, 
        r.cooking_time, 
        r.yields, 
        r.Cuisine_id,
        r.Dietary_Id,
        r.Difficulty_id,
        r.Category_id,
        r.recipe_image,
        c.Cuisine_name AS Cuisine,
        d.Dietary_name AS Dietary,
        diff.Difficulty_level AS Difficulty,
        cat.Category_name AS Category
    FROM recipes r
    JOIN cuisine c ON r.Cuisine_id = c.Cuisine_id
    JOIN dietary d ON r.Dietary_Id = d.Dietary_Id
    JOIN difficulty diff ON r.Difficulty_id = diff.Difficulty_id
    LEFT JOIN categories cat ON r.Category_id = cat.Category_id
    WHERE r.Recipe_id = ?";

    $stmt = $conn->prepare($sql_recipe);
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $recipe = $result->fetch_assoc();
    } else {
        echo "Recipe not found.";
        exit();
    }

    // Fetch the existing image for the recipe
    $sql_fetch_image = "SELECT recipe_image FROM recipes WHERE Recipe_id = ? AND User_id = ?";
    $stmt_fetch_image = $conn->prepare($sql_fetch_image);
    $stmt_fetch_image->bind_param("ii", $recipe_id, $user_id);
    $stmt_fetch_image->execute();
    $stmt_fetch_image->bind_result($existing_image);
    $stmt_fetch_image->fetch();
    $stmt_fetch_image->close();

    // Fetch ingredients for the recipe
    $sql_ingredients = "SELECT IngredientName FROM ingredient WHERE Recipe_id = ?";
    $stmt_ingredients = $conn->prepare($sql_ingredients);
    $stmt_ingredients->bind_param("i", $recipe_id);
    $stmt_ingredients->execute();
    $result_ingredients = $stmt_ingredients->get_result();
    $ingredients = [];
    while ($row = $result_ingredients->fetch_assoc()) {
        $ingredients[] = $row['IngredientName'];
    }

    // Update recipe if form is submitted
    if (isset($_POST["update_recipe"])) {
        // Sanitize input
        $recipe_title = isset($_POST["recipe_title"]) ? mysqli_real_escape_string($conn, $_POST["recipe_title"]) : '';
        $prepare_time = isset($_POST["prepare_time"]) ? mysqli_real_escape_string($conn, $_POST["prepare_time"]) : '';
        $cooking_time = isset($_POST["cooking_time"]) ? mysqli_real_escape_string($conn, $_POST["cooking_time"]) : '';
        $yields = isset($_POST["yields"]) ? mysqli_real_escape_string($conn, $_POST["yields"]) : '';
        $ingredients = isset($_POST["ingredients"]) ? mysqli_real_escape_string($conn, implode(',', $_POST["ingredients"])) : '';
        // Get selected values for cuisine, dietary, difficulty, and category
        $cuisine_id = isset($_POST["Cuisine_id"]) ? intval($_POST["Cuisine_id"]) : 0;
        $dietary_id = isset($_POST["Dietary_Id"]) ? intval($_POST["Dietary_Id"]) : 0;
        $difficulty_id = isset($_POST["Difficulty_id"]) ? intval($_POST["Difficulty_id"]) : 0;
        $category_id = isset($_POST["Category_id"]) ? intval($_POST["Category_id"]) : 0;
        
        // Handle the recipe image upload
        if (isset($_FILES['recipe_image']) && $_FILES['recipe_image']['error'] == 0) {
            // File properties
            $file_name = $_FILES['recipe_image']['name'];
            $file_tmp_name = $_FILES['recipe_image']['tmp_name'];
            $file_size = $_FILES['recipe_image']['size'];
            $file_error = $_FILES['recipe_image']['error'];

            // Get file extension
            $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            // Define allowed file types
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

            // Define maximum file size (5MB)
            $max_file_size = 5 * 1024 * 1024;

            // Upload directory
            $upload_dir = "../assets/upload_recipe/";

            // Generate unique file name to avoid conflicts
            $unique_file_name = time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $upload_dir . $unique_file_name;

            // File validation
            if (!in_array($file_extension, $allowed_extensions)) {
                echo "Error: Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
                exit;
            }

            if ($file_size > $max_file_size) {
                echo "Error: File size exceeds the maximum limit of 5MB.";
                exit;
            }

            // Attempt to move the uploaded file to the target directory
            if (move_uploaded_file($file_tmp_name, $target_file)) {
                // File uploaded successfully
                $uploaded_file_path = $unique_file_name; // This is the file name to save in the database

                // Save the path in the database for the current recipe (assuming $recipe_id is available)
                $sql_update_recipe_image = "UPDATE recipes SET recipe_image = ? WHERE Recipe_id = ?";
                $stmt_update_recipe_image = $conn->prepare($sql_update_recipe_image);
                $stmt_update_recipe_image->bind_param("si", $uploaded_file_path, $recipe_id);

                if ($stmt_update_recipe_image->execute()) {
                    $_SESSION['update_success'] = "Recipe image updated successfully!";
                } else {
                    echo "Error: Could not update the recipe image in the database.";
                }
            } else {
                echo "Error: Failed to upload the file. Please try again.";
            }
        }

       // Update recipe details without changing image
       $sql = "UPDATE recipes 
       SET Recipe_title = ?, prepare_time = ?, cooking_time = ?, yields = ?, Cuisine_id = ?, Dietary_Id = ?, Difficulty_id = ?, Category_id = ?
       WHERE Recipe_id = ?";
   $stmt = $conn->prepare($sql);
   $stmt->bind_param("ssssiiiii", $recipe_title, $prepare_time, $cooking_time, $yields, $cuisine_id, $dietary_id, $difficulty_id, $category_id, $recipe_id);
   


        // Execute the update query
        if ($stmt->execute()) {
            // Clear existing ingredients
            $sql2 = "DELETE FROM ingredient WHERE Recipe_id = ?";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->bind_param("i", $recipe_id);
            $stmt2->execute(); // Ensure this is done before the next insert

            // Insert new ingredients
            $ingredient_list = explode(",", $ingredients);
            foreach ($ingredient_list as $ingredient) {
                $ingredient = mysqli_real_escape_string($conn, trim($ingredient));
                $sql3 = "INSERT INTO ingredient (IngredientName, Recipe_id) VALUES (?, ?)";
                $stmt3 = $conn->prepare($sql3);
                $stmt3->bind_param("si", $ingredient, $recipe_id);
                $stmt3->execute(); // Ensure this is done for each ingredient
                $stmt3->close();  // Close the statement after each execution
            }

            echo "<script>alert('Recipe updated successfully.'); window.history.back();</script>";
        } else {
            echo "<script>alert('Error updating recipe: " . mysqli_error($conn) . "'); window.history.back();</script>";
        }

        $stmt->close(); // Close the statement after the update
    }
} else {
    echo "No recipe ID provided.";
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Recipe</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/edit_recipe.css">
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

                    <!-- Dashboard Header -->
                    <!-- Dashboard Header -->
                    <div class="dashboard-header mb-4">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container-fluid">
                    <div class="navbar-right d-flex align-items-center ms-auto">
                        <div class="user-profile d-flex align-items-center" onclick="toggleDropdown()">
                            <!-- Display Profile Picture -->
                            <div class="user-image">
                                <img src="<?php echo isset($profileImage) && $profileImage ? $imagePath : '../uploads/profile_images/default.jpg'; ?>" alt="Profile Image" class="rounded-circle">
                            </div>
                            <span class="ml-3"><?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></span> <!-- Display full name -->
                        </div>
                        <div id="profile-dropdown" class="profile-dropdown">
                            <a href="edit_profile.php" class="dropdown-item">Edit</a>
                            <a href="changepassword.php" class="dropdown-item">Change Password</a>
                            <a href="../logout.php" class="dropdown-item">Logout</a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>

             
        <div class="content">
    <!-- Edit Recipe Form -->
    <div class="edit-recipe-card">
    <h2 class="card-title">Edit Recipe</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="recipe_id" value="<?php echo htmlspecialchars($recipe['Recipe_id']); ?>">

        <!-- Recipe Title -->
        <div class="form-group">
            <label for="Recipe_title">Recipe Title:</label>
            <input type="text" id="recipe_title" name="recipe_title" class="form-control" 
                value="<?php echo isset($recipe['Recipe_title']) ? htmlspecialchars($recipe['Recipe_title']) : ''; ?>" required>
        </div>


        <!-- Preparation Time -->
        <div class="form-group">
            <label for="prepare_time">Preparation Time (mins):</label>
            <input type="number" id="prepare_time" name="prepare_time" class="form-control" value="<?php echo htmlspecialchars($recipe['prepare_time']); ?>" required>
        </div>

        <!-- Cooking Time -->
        <div class="form-group">
            <label for="cooking_time">Cooking Time (mins):</label>
            <input type="number" id="cooking_time" name="cooking_time" class="form-control" value="<?php echo htmlspecialchars($recipe['cooking_time']); ?>" required>
        </div>

        <!-- Yields -->
        <div class="form-group">
            <label for="yields">Yields:</label>
            <input type="number" id="yields" name="yields" class="form-control" value="<?php echo htmlspecialchars($recipe['yields']); ?>" required>
        </div>

        <!-- Cuisine Selection -->
        <div class="form-group">
            <label for="Cuisine_id">Cuisine:</label>
            <select id="Cuisine_id" name="Cuisine_id" class="form-control">
                <?php
                $sql_cuisines = "SELECT * FROM cuisine";
                $result_cuisines = $conn->query($sql_cuisines);
                while ($row = $result_cuisines->fetch_assoc()) {
                    $selected = ($recipe['Cuisine_id'] == $row['Cuisine_id']) ? 'selected' : '';
                    echo '<option value="' . $row['Cuisine_id'] . '" ' . $selected . '>' . htmlspecialchars($row['Cuisine_name']) . '</option>';
                }
                ?>
            </select>
        </div>

        <!-- Dietary Preference -->
        <div class="form-group">
            <label for="Dietary_Id">Dietary Preference:</label>
            <select id="Dietary_Id" name="Dietary_Id" class="form-control">
                <?php
                $sql_dietary = "SELECT * FROM dietary";
                $result_dietary = $conn->query($sql_dietary);
                while ($row = $result_dietary->fetch_assoc()) {
                    $selected = ($recipe['Dietary_Id'] == $row['Dietary_Id']) ? 'selected' : '';
                    echo '<option value="' . $row['Dietary_Id'] . '" ' . $selected . '>' . htmlspecialchars($row['Dietary_name']) . '</option>';
                }
                ?>
            </select>
        </div>

        <!-- Difficulty Level -->
        <div class="form-group">
            <label for="Difficulty_id">Difficulty Level:</label>
            <select id="Difficulty_id" name="Difficulty_id" class="form-control">
                <?php
                $sql_difficulty = "SELECT * FROM difficulty";
                $result_difficulty = $conn->query($sql_difficulty);
                while ($row = $result_difficulty->fetch_assoc()) {
                    $selected = ($recipe['Difficulty_id'] == $row['Difficulty_id']) ? 'selected' : '';
                    echo '<option value="' . $row['Difficulty_id'] . '" ' . $selected . '>' . htmlspecialchars($row['Difficulty_level']) . '</option>';
                }
                ?>
            </select>
        </div>

        <!-- Category Selection -->
        <div class="form-group">
            <label for="Category_id">Category:</label>
            <select id="Category_id" name="Category_id" class="form-control">
                <?php
                $sql_categories = "SELECT * FROM categories";
                $result_categories = $conn->query($sql_categories);
                while ($row = $result_categories->fetch_assoc()) {
                    $selected = ($recipe['Category_id'] == $row['Category_id']) ? 'selected' : '';
                    echo '<option value="' . $row['Category_id'] . '" ' . $selected . '>' . htmlspecialchars($row['Category_name']) . '</option>';
                }
                ?>
            </select>
        </div>

        <!-- Ingredients Section -->
        <div class="form-group">
            <label for="ingredients">Ingredients:</label>
            <div id="ingredients-wrapper">
                <?php
                foreach ($ingredients as $ingredient) {
                    echo '<input type="text" name="ingredients[]" class="form-control ingredient-input" value="' . htmlspecialchars($ingredient) . '" required>';
                }
                ?>
            </div>
            <button type="button" id="add-ingredient-btn" class="btn btn-outline-secondary mt-2">+ Add Ingredient</button>
        </div>

        <div class="form-group">
        <label for="recipe_image">Recipe Image:</label>
        <div>
            <?php if ($existing_image): ?>
                <img src="../assets/upload_recipe/<?php echo htmlspecialchars($existing_image); ?>" alt="Recipe Image" class="img-thumbnail" width="150">
            <?php else: ?>
                <p>No image uploaded.</p>
            <?php endif; ?>
        </div>
        <input type="file" id="recipe_image" name="recipe_image" accept="image/*" class="form-control">
    </div>
   
        <!-- Submit Button -->
        <div class="form-group">
            <button type="submit" class="btn btn-submit" name="update_recipe">Save Recipe</button>
        </div>
    </form>
</div>



            <script>
document.getElementById("add-ingredient-btn").addEventListener("click", function () {
    const ingredientsWrapper = document.getElementById("ingredients-wrapper");
    const newIngredient = document.createElement("input");
    newIngredient.type = "text";
    newIngredient.name = "ingredients[]";
    newIngredient.classList.add("form-control", "mb-2");
    ingredientsWrapper.appendChild(newIngredient);
});

            </script>
</div>
</div>
</body>
<script>
     // Toggle the dropdown menu
     function toggleDropdown() {
        const dropdown = document.getElementById("profile-dropdown");
        // Toggle display style
        if (dropdown.style.display === "block") {
            dropdown.style.display = "none";
        } else {
            dropdown.style.display = "block";
        }
    }

    // Close the dropdown if clicking outside of it
    window.addEventListener('click', function(event) {
        const dropdown = document.getElementById("profile-dropdown");
        const profile = document.querySelector(".user-profile");

        // Check if the clicked element is not the dropdown or profile
        if (!profile.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.style.display = "none";
        }
    });
</script>
</html>
