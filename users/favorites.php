<?php
session_start();
include("../classes/db.php");

$user_id = $_SESSION['uid']; // Logged-in user's ID

$query = "SELECT r.Recipe_id, r.recipe_image, r.Recipe_title, u.First_name, u.Last_name, u.Profile_picture
          FROM recipes r
          INNER JOIN user_favorites uf ON r.Recipe_id = uf.Recipe_id
          INNER JOIN users u ON r.User_id = u.User_id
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
    <title>Recipe Collection</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>

        .favorite-recipes-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
            justify-content: center;
        }

        .favorite-recipe-card {
            background: #fff;
            border-radius: 16px;
            width: 300px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .favorite-recipe-card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .favorite-recipe-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
        }

        .favorite-recipe-title {
            margin-top: 15px;
            font-size: 18px;
            font-weight: bold;
            color: #444;
        }

        .author-info {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
        }

        .author-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .author-info span {
            font-size: 14px;
            color: #777;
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

            <div class="container mt-4">
    <h2 class="text-center">Your Favorite Recipes</h2>
    <div class="favorite-recipes-container">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Recipe Card
                echo '<div class="favorite-recipe-card">';
                echo '<a href="../recipe_details.php?recipe_id=' . $row['Recipe_id'] . '">';
                echo '<img src="../assets/upload_recipe/' . htmlspecialchars($row['recipe_image']) . '" alt="Recipe Image">';
                echo '</a>';
                echo '<div class="favorite-recipe-title">' . htmlspecialchars($row['Recipe_title']) . '</div>';
                echo '<div class="author-info">';
                echo '<img src="../uploads/profile_images/' . htmlspecialchars($row['Profile_picture']) . '" alt="Author">';
                echo '<span>' . htmlspecialchars($row['First_name'] . ' ' . $row['Last_name']) . '</span>';
                echo '</div>';
                echo '</div>';
                
            }
        } else {
            echo '<p class="text-center">You have no favorite recipes yet.</p>';
        }
        ?>
    </div>
</div>
<script>
   // Toggle the dropdown menu
   function toggleDropdown() {
        const dropdown = document.getElementById("profile-dropdown");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    // Close the dropdown if clicking outside of it
    window.addEventListener('click', function(event) {
        const dropdown = document.getElementById("profile-dropdown");
        const profile = document.querySelector(".user-profile");

        if (!profile.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.style.display = "none";
        }
    });
</script>
</body>
</html>
