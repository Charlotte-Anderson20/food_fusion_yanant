<?php
session_start();
include("../classes/db.php");

if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['uid'];

$sql_recipes = "
SELECT 
    r.Recipe_id, 
    r.Recipe_title, 
    r.prepare_time, 
    r.cooking_time, 
    r.yields, 
    r.Recipe_image, 
    c.Cuisine_name AS Cuisine,
    cat.Category_name AS Category
FROM recipes r
LEFT JOIN cuisine c ON r.Cuisine_id = c.Cuisine_id
LEFT JOIN Categories cat ON r.Category_id = cat.Category_id  
WHERE r.User_id = '$user_id'
ORDER BY r.Recipe_id ASC;
";

$result_recipes = mysqli_query($conn, $sql_recipes);

if (!$result_recipes) {
    die("Error in SQL Query: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Recipes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* General Styles */
 body {
     font-family: 'Poppins', sans-serif;
     background-color: #f9f9f9;
     color: #333;
     overflow-x: hidden;
 }
 
 * {
     box-sizing: content-box; /* Ensures no border-box model is applied */
 }
 
 
 h3, h4, h5 {
     font-family: 'Merriweather', serif;
     font-weight: 600;
     color: #333;
 }

/* USER PROFILE STYLES */
.user-profile {
    display: flex;
    align-items: center;
    cursor: pointer;
    transition: transform 0.3s ease;
    position: relative;
}

.user-profile:hover {
    transform: scale(1.05);
}

.user-image img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 15px;
    transition: border 0.3s ease;
    border: 2px solid rgb(105, 225, 255); /* Soft pink border */
    
}

.user-profile:hover .user-image img {
    border-color: #ff69b4; /* Pink border on hover */
}

 /* Profile dropdown */
 .profile-dropdown {
    position: absolute;
    top: 60px;
    right: 10px;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    display: none;
    z-index: 1000;
}

.profile-dropdown a {
    display: flex;
    align-items: center;
    padding: 10px 15px;
    color: #555;
    text-decoration: none;
    border-bottom: 1px solid #f1f1f1;
    transition: background-color 0.3s ease;
    font-family: 'Poppins', sans-serif;
}

.profile-dropdown a:hover {
    background-color: #f8f9fa;
}

.profile-dropdown a:last-child {
    border-bottom: none;
}

.profile-dropdown a i {
    margin-right: 10px;
}
        .recipe-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .recipe-card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .recipe-card:hover {
            transform: translateY(-5px);
        }
        .recipe-image img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .recipe-body {
            padding: 15px;
        }
        .recipe-body h3 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        .recipe-body p {
            font-size: 14px;
            color: #666;
            margin: 5px 0;
        }
        .recipe-actions {
            display: flex;
            justify-content: space-between;
            padding: 15px;
            border-top: 1px solid #eee;
        }
        .recipe-actions a {
            text-decoration: none;
            padding: 6px 12px;
            font-size: 14px;
            border-radius: 5px;
            transition: 0.3s ease;
        }
        .edit-btn {
            background: #007bff;
            color: #fff;
        }
        .edit-btn:hover {
            background: #0056b3;
        }
        .delete-btn {
            background: #dc3545;
            color: #fff;
        }
        .delete-btn:hover {
            background: #b02a37;
        }
    </style>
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

<div class="container mt-5">
    <h2 class="text-center mb-4">🍽️Manage Your Recipes</h2>
    <div class="recipe-grid">
        <?php if (mysqli_num_rows($result_recipes) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result_recipes)): ?>
                <div class="recipe-card">
                    <!-- Recipe Image -->
                    <div class="recipe-image">
                        <?php
                        $imagePath = !empty($row['Recipe_image']) ? "../assets/upload_recipe/" . htmlspecialchars($row['Recipe_image']) : "../assets/upload_recipe/default.jpg";
                        ?>
                        <img src="<?php echo $imagePath; ?>" alt="Recipe Image">
                    </div>

                    <!-- Recipe Details -->
                    <div class="recipe-body">
                        <h3><?php echo htmlspecialchars($row['Recipe_title']); ?></h3>
                        <p><i class="bi bi-clock"></i> <strong>Prep Time:</strong> <?php echo htmlspecialchars($row['prepare_time']); ?> mins</p>
                        <p><i class="bi bi-clock-history"></i> <strong>Cook Time:</strong> <?php echo htmlspecialchars($row['cooking_time']); ?> mins</p>
                        <p><i class="bi bi-geo-alt"></i> <strong>Cuisine:</strong> <?php echo htmlspecialchars($row['Cuisine']); ?></p>
                        <p><i class="bi bi-tags"></i> <strong>Category:</strong> <?php echo htmlspecialchars($row['Category']); ?></p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="recipe-actions">
                        <a href="edit_recipe.php?recipe_id=<?php echo $row['Recipe_id']; ?>" class="edit-btn">Edit <i class="bi bi-pencil"></i></a>
                        <a href="javascript:void(0);" class="delete-btn" onclick="showConfirmationModal(<?php echo $row['Recipe_id']; ?>)">Delete <i class="bi bi-trash"></i></a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No recipes found.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmationModal" class="modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
    <div class="modal-content" style="background:#fff; padding:20px; border-radius:10px; text-align:center; width:300px;">
        <h2>Confirm Deletion</h2>
        <p>Are you sure you want to delete this recipe?</p>
        <div style="margin-top:15px;">
            <button id="cancelButton" style="padding:8px 12px; background:#6c757d; color:#fff; border:none; border-radius:5px; cursor:pointer;">Cancel</button>
            <button id="confirmButton" style="padding:8px 12px; background:#dc3545; color:#fff; border:none; border-radius:5px; cursor:pointer;">Delete</button>
        </div>
    </div>
</div>

<script>


        function toggleDropdown() {
        const dropdown = document.getElementById('profile-dropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }

let selectedRecipeId = null;

function showConfirmationModal(recipeId) {
    selectedRecipeId = recipeId;
    document.getElementById('confirmationModal').style.display = 'flex';
}

document.getElementById('cancelButton').onclick = function() {
    document.getElementById('confirmationModal').style.display = 'none';
};

document.getElementById('confirmButton').onclick = function() {
    window.location.href = `classes/delete_recipe.php?recipe_id=${selectedRecipeId}`;
};
</script>

</body>
</html>
