<?php
session_start();
include("../classes/db.php");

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

        // Fetch the average rating and comment count for each recipe
        $sql_feedback = "
SELECT 
    AVG(rr.rating) AS avg_rating,
    COUNT(rr.rating_id) AS comment_count
FROM recipe_ratings rr
WHERE rr.Recipe_id = ?
";

$stmt_feedback = $conn->prepare($sql_feedback);
$stmt_feedback->bind_param("i", $recipe_id);
$stmt_feedback->execute();
$result_feedback = $stmt_feedback->get_result();

$avg_rating = 0; // Set a default value for avg_rating
$comment_count = 0; // Set a default value for comment_count

if ($result_feedback->num_rows > 0) {
    $feedback = $result_feedback->fetch_assoc();
    $avg_rating = $feedback['avg_rating'] ?? 0;
    $comment_count = $feedback['comment_count'] ?? 0;    


            // Store recipe feedback in the array
            $recipes_feedback[] = [
                'title' => $recipe_title,
                'avg_rating' => $avg_rating,
                'comment_count' => $comment_count
            ];
        }
    }
}

// Fetch ratings for the user's recipes
$sql_ratings = "
SELECT rr.rating, rr.comment, rr.created_at, r.Recipe_title
FROM recipe_ratings rr
JOIN recipes r ON rr.Recipe_id = r.Recipe_id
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
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/recipe_rating.css">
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

            <div class="dashboard-header">
    <nav class="navbar">
        <div class="navbar-container">
            <!-- User Profile Section -->
            <div class="user-profile" onclick="toggleDropdown()">
                <div class="user-image">
                    <img src="<?php echo isset($profileImage) && $profileImage ? $imagePath : '../uploads/profile_images/default.jpg'; ?>" alt="Profile Image">
                </div>
                <span class="user-name"><?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></span>
            </div>

            <!-- Dropdown Menu (hidden initially) -->
            <div id="profile-dropdown" class="profile-dropdown">
                <a href="edit_profile.php">Edit Profile</a>
                <a href="changepassword.php">Change Password</a>
                <a href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>
</div>

            <!-- Table section -->
            <div class="content">
                <h2>My Recipes Rating</h2>
                    <div class="container mt-4">
                        <table class="table recipe-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Recipe Title</th>
                                    <th>Your Rating</th>
                                    <th>Average Rating</th>
                                    <th>Comment</th>
                                    <th>Rated On</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                if (mysqli_num_rows($result_ratings) > 0) {
                                    while ($row = mysqli_fetch_assoc($result_ratings)) {
                                ?>
                                <tr>
                                    <th scope="row"><?= $i ?></th>
                                    <td>
                                        <i class="fas fa-book-open text-primary"></i>
                                        <?= isset($row["Recipe_title"]) ? $row["Recipe_title"] : "No title" ?>
                                    </td>

                                    <!-- Your Rating (Only Display Number) -->
                                    <td>
                                        <span data-toggle="tooltip" data-placement="top" title="Your Rating: <?= number_format($row["rating"], 1) ?>">
                                            <?= number_format($row["rating"], 1) ?> / 5
                                        </span>
                                    </td>

                                    <td>
    <span class="text-warning" data-toggle="tooltip" data-placement="top" title="Average Rating: <?= number_format($avg_rating, 1) ?>" style="display: flex; align-items: center;">
        <?php
        // Full stars
        $full_stars_avg = floor($avg_rating);
        // Half star logic
        $half_star_avg = ($avg_rating - $full_stars_avg) >= 0.5 ? true : false;
        // Empty stars
        $empty_stars_avg = 5 - $full_stars_avg - ($half_star_avg ? 1 : 0);

        // Display full stars
        for ($j = 0; $j < $full_stars_avg; $j++) {
            echo '<i class="bi bi-star star star-full"></i>';
        }

        // Display half star
        if ($half_star_avg) {
            echo '<i class="bi bi-star-half star star-half"></i>';
        }

        // Display empty stars
        for ($j = 0; $j < $empty_stars_avg; $j++) {
            echo '<i class="bi bi-star star star-empty"></i>';
        }
        ?>
    </span>
</td>


            <!-- Comment -->
            <td><?= $row["comment"] ?></td>

            <!-- Rating Timestamp -->
            <td><?= $row["created_at"] ?></td>
        </tr>
        <?php
                $i++;
            }
        } else {
            echo "<tr><td colspan='6' class='text-center'>No ratings found</td></tr>";
        }
        ?>
    </tbody>
</table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
// JavaScript for modal functionality
function showConfirmationModal(recipeId) {
    const modal = document.getElementById("confirmationModal");

    // Show the modal
    modal.style.display = "flex";

    // Handle Cancel Button click
    document.getElementById("cancelButton").onclick = function () {
        modal.style.display = "none"; // Close the modal
    };

    // Handle Confirm Button click (Delete action)
    document.getElementById("confirmButton").onclick = function () {
        window.location.href = "./classes/delete_recipe.php?recipe_id=" + recipeId;
    };
}

// Combined window.onclick to handle both the modal and profile dropdown
window.onclick = function(event) {
    const modal = document.getElementById("confirmationModal");
    const dropdown = document.getElementById("profile-dropdown");

    // Close the modal if the user clicks outside of it
    if (event.target === modal) {
        modal.style.display = "none";
    }

    // Close the dropdown if the user clicks outside of it
    if (!event.target.matches('.user-profile') && !event.target.matches('.user-profile *')) {
        if (dropdown.style.display === "block") {
            dropdown.style.display = "none";
        }
    }

    // Close the confirmation modal if the user clicks outside of it
    if (event.target === modal) {
        modal.style.display = "none";
    }
};

// User dropdown
function toggleDropdown() {
        const dropdown = document.getElementById("profile-dropdown");
        // Toggle display style
        if (dropdown.style.display === "block") {
            dropdown.style.display = "none";
        } else {
            dropdown.style.display = "block";
        }
    }
</script>

</body>
</html>
