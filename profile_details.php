<?php
session_start();
include 'classes/db.php'; // Your database connection

if (!isset($_SESSION['uid'])) {
    $_SESSION['error'] = "You need to be logged in to view this page.";
    header("Location: index.php");
    exit();
}

$loggedInUserId = $_SESSION['uid']; // Logged-in user's ID

// Use the logged-in user's ID if no UID is specified
$profileUserId = isset($_GET['uid']) ? $_GET['uid'] : $loggedInUserId;

// Fetch user details (name, profile picture, email, and phone)
$query = "SELECT First_name, Last_name, profile_picture, Email, phone FROM users WHERE User_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $profileUserId);
$stmt->execute();
$result = $stmt->get_result();
$user_details = $result->fetch_assoc();

if (!$user_details) {
    echo "User not found.";
    exit;
}

// Fetch uploaded recipes by the user
$uploadedRecipesQuery = "SELECT Recipe_id, Recipe_title, recipe_image FROM recipes WHERE User_id = ?";
$stmt = $conn->prepare($uploadedRecipesQuery);
$stmt->bind_param("i", $profileUserId);
$stmt->execute();
$uploaded_recipes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Fetch recipe ratings
$recipeRatingsQuery = "SELECT Recipe_id, AVG(rating) as average_rating 
                       FROM recipe_ratings 
                       GROUP BY Recipe_id";
$result = $conn->query($recipeRatingsQuery);
$recipe_ratings = $result->fetch_all(MYSQLI_ASSOC);

// Fetch most favorite recipes by this user
$favoriteRecipesQuery = "SELECT recipes.Recipe_id, Recipe_title, recipe_image, COUNT(user_favorites.Recipe_id) AS favorite_count 
                         FROM user_favorites 
                         JOIN recipes ON user_favorites.Recipe_id = recipes.Recipe_id 
                         WHERE recipes.User_id = ? 
                         GROUP BY recipes.Recipe_id, recipes.Recipe_title, recipes.recipe_image 
                         ORDER BY favorite_count DESC 
                         LIMIT 5";
$stmt = $conn->prepare($favoriteRecipesQuery);
$stmt->bind_param("i", $profileUserId);
$stmt->execute();
$favorite_recipes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Check if the logged-in user is following this profile
$followQuery = "SELECT * FROM user_followers WHERE follower_id = ? AND followee_id = ?";
$stmt = $conn->prepare($followQuery);
$stmt->bind_param("ii", $loggedInUserId, $profileUserId);
$stmt->execute();
$isFollowing = $stmt->get_result()->num_rows > 0;

// Fetch followers for the logged-in user
$followersQuery = "
    SELECT u.User_id, u.First_name, u.Last_name, u.profile_picture, uf.follow_date
    FROM user_followers uf
    JOIN users u ON uf.follower_id = u.User_id
    WHERE uf.followee_id = ?
    ORDER BY uf.follow_date DESC";
$stmt = $conn->prepare($followersQuery);
$stmt->bind_param("i", $profileUserId); // Use $profileUserId for fetching followers of the selected user
$stmt->execute();
$followers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get the user name for the page title
$user_name = $user_details['First_name'] . ' ' . $user_details['Last_name'];

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="profile.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<!-- Navigation Bar -->
<?php include "includes/nav.php" ?>

<header class="header">
    <div class="overlay">
        <h1>Keep in touch with members</h1>
        <img src="images/details.jpg" alt="Header Image">
    </div>
</header>


<!-- User Profile Section -->
<!-- User Profile Section -->
<div class="profile">
    <h2><?php echo htmlspecialchars($user_details['First_name'] . ' ' . $user_details['Last_name']); ?></h2>
    <img src="../uploads/profile_images/<?php echo htmlspecialchars($user_details['profile_picture']); ?>" alt="Profile Picture" class="profile-img">
    <p>Email: <?php echo htmlspecialchars($user_details['Email']); ?></p>
    <p>Phone: <?php echo htmlspecialchars($user_details['phone']); ?></p>
</div>

<?php if ($profileUserId !== $loggedInUserId): ?>
    <!-- Follow/Unfollow Button -->
    <form id="followForm">
        <input type="hidden" name="action" value="<?php echo $isFollowing ? 'unfollow' : 'follow'; ?>">
        <input type="hidden" name="followee_id" value="<?php echo $profileUserId; ?>">
        <button type="submit" class="btn follow-btn <?php echo $isFollowing ? 'unfollow-btn' : 'follow-btn'; ?>">
            <?php echo $isFollowing ? '<i class="bi bi-dash-circle"></i> Unfollow' : '<i class="bi bi-plus-square"></i> Follow'; ?>
        </button>
    </form>
<?php endif; ?>



<!-- Uploaded Recipes Section -->
<div class="recipe-section">
    <h3>Uploaded Recipes</h3>
    <?php if (!empty($uploaded_recipes)): ?>
        <div class="recipe-list">
            <?php foreach ($uploaded_recipes as $recipe): ?>
                <div class="recipe-card">
                    <a href="recipe_details.php?recipe_id=<?php echo htmlspecialchars($recipe['Recipe_id']); ?>">
                        <img src="assets/upload_recipe/<?php echo htmlspecialchars($recipe['recipe_image']); ?>" class="recipe-image" alt="Recipe Image">
                        <p class="recipe-title"> <?php echo htmlspecialchars($recipe['Recipe_title']); ?> </p>
                    </a>
                    <p>
                        Rating: 
                        <?php 
                        $avg_rating = array_filter($recipe_ratings, function($rating) use ($recipe) {
                            return $rating['Recipe_id'] == $recipe['Recipe_id'];
                        });
                        $avg_rating = reset($avg_rating);
                        $rating = $avg_rating ? round($avg_rating['average_rating'], 2) : 0;
                        for ($i = 1; $i <= 5; $i++) {
                            echo '<span class="star-rating">';
                            echo ($i <= $rating) ? '★' : '☆';
                            echo '</span>';
                        }
                        echo $rating ? ' ' . $rating . '/5' : ' No ratings yet';
                        ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No recipes uploaded by this user.</p>
    <?php endif; ?>
</div>

<!-- Most Favorite Recipes Section -->
<div class="recipe-section">
    <h3>Most Favorite Recipes</h3>
    <?php if (!empty($favorite_recipes)): ?>
        <div class="recipe-list">
            <?php foreach ($favorite_recipes as $recipe): ?>
                <div class="recipe-card">
                    <a href="recipe_details.php?recipe_id=<?php echo htmlspecialchars($recipe['Recipe_id']); ?>">
                        <img src="assets/upload_recipe/<?php echo htmlspecialchars($recipe['recipe_image']); ?>" class="recipe-image" alt="Recipe Image">
                        <p class="recipe-title"> <?php echo htmlspecialchars($recipe['Recipe_title']); ?> </p>
                    </a>
                    <p class="favorite-count">❤️ Favorites: <?php echo htmlspecialchars($recipe['favorite_count']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No favorite recipes found.</p>
    <?php endif; ?>
</div>


<!-- Followers Section -->
<div class="followers-section">
    <h3><?php echo htmlspecialchars($user_name); ?>'s Followers</h3>

    <?php if (!empty($followers)): ?>
        <div class="followers-list">
            <?php foreach ($followers as $follower): ?>
                <a href="../profile_details.php?uid=<?php echo htmlspecialchars($follower['User_id']); ?>" class="follower-card">
                    <div class="follower-img-container">
                        <img src="../uploads/profile_images/<?php echo htmlspecialchars($follower['profile_picture']); ?>" 
                             alt="Profile Picture" 
                             class="follower-img">
                    </div>
                    <div class="follower-info">
                        <h4><?php echo htmlspecialchars($follower['First_name'] . ' ' . $follower['Last_name']); ?></h4>
                        <p class="follow-date">Followed on: <?php echo date("F j, Y", strtotime($follower['follow_date'])); ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="no-followers">No followers yet.</p>
    <?php endif; ?>
</div>


<?php include "includes/footer.php" ?>
</body>
<script>
   $("#followForm").submit(function (e) {
    e.preventDefault();
    $.ajax({
        url: "follow.php",
        type: "POST",
        data: $(this).serialize(),
        success: function (response) {
            try {
                const data = JSON.parse(response);
                if (data.status === "success") {
                    alert(data.message); // Show success message
                    location.reload(); // Reload the page to update the follow button
                } else {
                    alert(data.message); // Show error message
                }
            } catch (error) {
                alert("An unexpected error occurred.");
                console.error("Response:", response);
            }
        },
        error: function (xhr) {
            alert("Request failed. Please try again.");
            console.error("Error:", xhr);
        }
    });
});

</script>
</html>
