<?php
session_start();
include('../classes/db.php');

if (!isset($_SESSION['uid'])) {
    echo "You are not logged in.";
    exit();
}

$user_id = $_SESSION['uid'];

// Fetch recipes uploaded by the user
$sql_recipes = "
SELECT r.Recipe_id, r.Recipe_title
FROM recipes r
WHERE r.User_id = ?
";

$stmt = $conn->prepare($sql_recipes);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_recipes = $stmt->get_result();

$recipes_feedback = [];

if ($result_recipes->num_rows > 0) {
    while ($row = mysqli_fetch_assoc($result_recipes)) {
        $recipe_id = $row['Recipe_id'];
        $recipe_title = $row['Recipe_title'];

        // Fetch the average rating for each recipe
        $sql_feedback = "
SELECT 
    AVG(rr.rating) AS avg_rating
FROM recipe_ratings rr
WHERE rr.Recipe_id = ?
";

        $stmt_feedback = $conn->prepare($sql_feedback);
        $stmt_feedback->bind_param("i", $recipe_id);
        $stmt_feedback->execute();
        $result_feedback = $stmt_feedback->get_result();

        $avg_rating = 0; // Set a default value for avg_rating

        if ($result_feedback->num_rows > 0) {
            $feedback = $result_feedback->fetch_assoc();
            $avg_rating = $feedback['avg_rating'] ?? 0;    

            // Store recipe feedback in the array
            $recipes_feedback[] = [
                'title' => $recipe_title,
                'avg_rating' => $avg_rating
            ];
        }
    }
}

// Fetch ratings for the user's recipes
$sql_ratings = "
SELECT rr.rating, r.Recipe_title, r.recipe_image, u.First_name, u.Last_name, u.Profile_picture
FROM recipe_ratings rr
JOIN recipes r ON rr.Recipe_id = r.Recipe_id
JOIN users u ON rr.User_id = u.User_id
WHERE r.User_id = ?
";

$stmt_ratings = $conn->prepare($sql_ratings);
$stmt_ratings->bind_param("i", $user_id);
$stmt_ratings->execute();
$result_ratings = $stmt_ratings->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rating Recipes</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
    font-family: 'Poppins', sans-serif;
    background-color: #f7f7f7;
    margin: 0;
    padding: 20px;
}

/* Title */
.title {
    text-align: center;
    color: #5f4b3f;
    font-weight: 600;
    margin-bottom: 20px;
}

/* Container for Cards */
.cards-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    justify-content: center;
    padding: 10px;
}

/* Card */
.rating-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s ease-in-out;
}

.rating-card:hover {
    transform: translateY(-5px);
}

/* Recipe Image */
.recipe-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-bottom: 2px solid #e0d4b7;
}

/* Card Body */
.card-body {
    padding: 15px;
    text-align: center;
}

/* Recipe Title */
.recipe-title {
    font-size: 18px;
    color: #5f4b3f;
    font-weight: 600;
    margin-bottom: 8px;
}

/* Rating */
.rating {
    font-size: 16px;
    color: #f9a825;
    font-weight: bold;
}

/* Star Icon */
.star {
    color: #ffcc00;
    font-size: 20px;
}

/* User Info */
.user-info {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 10px;
}

/* User Image */
.user-image {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 10px;
    border: 2px solid #ddd;
}

/* User Name */
.user-name {
    font-size: 14px;
    font-weight: 600;
    color: #5f4b3f;
}

/* No Ratings Message */
.no-ratings {
    text-align: center;
    color: #777;
    font-size: 16px;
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

        /* Profile styling */
        .user-profile {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .user-image img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #ddd;
        }

        .user-name {
            font-size: 16px;
            font-weight: 600;
            color: #5f4b3f;
            margin-left: 10px;
            font-family: 'Poppins', sans-serif;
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
                            <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="container">
    <h2 class="title">My Recipes Ratings</h2>
    <div class="cards-container">
        <?php
        if (mysqli_num_rows($result_ratings) > 0) {
            while ($row = mysqli_fetch_assoc($result_ratings)) {
                ?>
                <div class="rating-card">
                    <img src="../assets/upload_recipe/<?= $row['recipe_image'] ?>" class="recipe-image" alt="Recipe Image">
                    <div class="card-body">
                        <h3 class="recipe-title"><?= htmlspecialchars($row["Recipe_title"]) ?></h3>
                        <p class="rating">
                            <i class="star">★</i> <?= number_format($row["rating"], 1) ?> / 5
                        </p>
                        <hr>
                        <div class="user-info">
                            <img src="../uploads/profile_images/<?= $row['Profile_picture'] ?>" 
                                 class="user-image" alt="User Image">
                            <span class="user-name"><?= htmlspecialchars($row['First_name'] . " " . $row['Last_name']) ?></span>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p class='no-ratings'>No ratings found.</p>";
        }
        ?>
    </div>
</div>


</body>
<script>
    function toggleDropdown() {
        const dropdown = document.getElementById('profile-dropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }
</script>
</html>
