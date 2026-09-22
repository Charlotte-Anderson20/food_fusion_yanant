<?php
// Include the database connection
session_start();
include('../classes/db.php'); // Ensure this connects to your database

// Ensure user is logged in
if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['uid'];

// Check if a recipe has been selected
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['recipe_id'])) {
    $recipe_id = $_POST['recipe_id'];

    // Secure query to get the recipe details for the logged-in user only
    $query = "SELECT * FROM recipes WHERE Recipe_id = ? AND User_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ii', $recipe_id, $user_id); // 'ii' means two integers
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 0) {
        echo "Recipe not found or you don't have permission to edit this recipe.";
        exit;
    }

    $recipe = mysqli_fetch_assoc($result);
    $recipe_title = $recipe['Recipe_Title']; // Get recipe title
} else {
    // If no recipe is selected, show the recipe selection form
    $recipe_title = '';
}

// Add ingredient form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_ingredient'])) {
    // Get data from the form
    $recipe_id = $_POST['recipe_id'];
    $ingredient = $_POST['IngredientName'];

    // Secure query to insert the ingredient into the database
    $query = "INSERT INTO ingredient (Recipe_id, IngredientName)
              VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $query);

    // Bind the parameters
    mysqli_stmt_bind_param($stmt, 'is', $recipe_id, $ingredient);

    // Execute the statement
    if (mysqli_stmt_execute($stmt)) {
        echo "Ingredient added successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fetch recipes belonging to the logged-in user
$query = "SELECT * FROM recipes WHERE User_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $user_id); // 'i' means integer
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Collection</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<style>
    /* General Form Styles */
    .ingredient-form {
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
        padding: 30px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        font-family: 'Arial', sans-serif;
        color: #333;
    }

    /* Form Group Styling */
    .form-group {
        margin-bottom: 20px;
    }

    /* Label Styling */
    label {
        display: block;
        font-size: 1.1rem;
        margin-bottom: 8px;
        color: #444;
    }

    /* Input and Textarea Styles */
    input[type="text"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    /* Focus effect on input */
    input[type="text"]:focus {
        border-color: #ff6f61;
        outline: none;
        box-shadow: 0 0 10px rgba(255, 111, 97, 0.4);
    }

    /* Submit Button Styling */
    .submit-btn {
        width: 100%;
        padding: 14px;
        background-color: #ff6f61;
        color: #fff;
        font-size: 1.2rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    /* Hover effect on submit button */
    .submit-btn:hover {
        background-color: #e35a4f;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .ingredient-form {
            padding: 20px;
        }

        .submit-btn {
            font-size: 1rem;
        }
    }
</style>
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

            <div class="dashboard-header mb-4">
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <div class="container-fluid">
                        <div class="navbar-right d-flex align-items-center ms-auto">
                            <div class="user-profile d-flex align-items-center" onclick="toggleDropdown()">
                                <div class="user-image">
                                    <img src="<?php echo isset($profileImage) && $profileImage ? $imagePath : '../uploads/profile_images/default.jpg'; ?>" alt="Profile Image" class="rounded-circle">
                                </div>
                                <span class="ml-3"><?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></span>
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
            <h2 id="select-recipe-heading">Select a Recipe to Add Ingredients</h2>

        <form action="" method="POST" id="select-recipe-form">
            <label for="recipe_id">Select Recipe:</label>
            <select name="recipe_id" id="recipe_id" required>
                <option value="">--Select Recipe--</option>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <option value="<?php echo $row['Recipe_id']; ?>" <?php echo (isset($_POST['recipe_id']) && $_POST['recipe_id'] == $row['Recipe_id']) ? 'selected' : ''; ?>><?php echo $row['Recipe_Title']; ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Select Recipe</button>
        </form>

<?php if (!empty($recipe_title)): ?>
    <h3>Add Ingredients for Recipe: <?php echo htmlspecialchars($recipe_title); ?></h3>

    <!-- Ingredient Form (Initially hidden) -->
    <form action="" method="POST" class="ingredient-form" id="ingredient-form">
        <!-- Hidden input to pass the selected recipe_id -->
        <input type="hidden" name="recipe_id" value="<?php echo $recipe_id; ?>">

        <div class="form-group">
            <label for="IngredientName">Ingredient Name</label>
            <input type="text" id="IngredientName" name="IngredientName" required>
        </div>

        <button type="submit" name="add_ingredient" class="submit-btn">Add Ingredient</button>
    </form>

<?php endif; ?>

            </div>
        </div>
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
