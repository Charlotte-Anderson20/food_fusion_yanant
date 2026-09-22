<?php
include("../classes/db.php");
// Start session at the very beginning
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Start session if not already started
}

// Ensure user is logged in
if (!isset($_SESSION['uid'])) {
    header("Location: ../landing.php");
    exit();
}

// Include verify_user.php for fetching data
$dashboardData = include './classes/verify_user.php';
if (!$dashboardData) {
    echo "<p class='text-danger'>Unable to load dashboard data. Please try again later.</p>";
    exit();
}

// Assuming database connection is already established
$uid = $_SESSION['uid'];

// Fetch profile image, first name, and last name for the logged-in user
$query = "SELECT Profile_picture, First_name, Last_name FROM users WHERE User_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $uid);
$stmt->execute();
$stmt->bind_result($profileImage, $firstName, $lastName);
$stmt->fetch();
$stmt->close();

// Set the path for the profile image
$imagePath = '../uploads/profile_images/' . $profileImage;

// Extract dashboard data
$totalRecipes = $dashboardData['totalRecipes'] ?? 0;
$totalComments = $dashboardData['totalComments'] ?? 0;
$averageRating = $dashboardData['averageRating'] ?? 0;
$recipes = $dashboardData['recipes'] ?? [];

// Query to fetch recent recipes based on the logged-in user's uploaded recipes
$recentRecipesQuery = "SELECT r.Recipe_id, r.Recipe_title
                       FROM recipes r
                       WHERE r.User_id = $userId
                       ORDER BY r.Created_at DESC
                       LIMIT 3";  // Adjust the limit as needed (here it's set to 3)
$recentRecipesResult = mysqli_query($conn, $recentRecipesQuery);
$recentRecipes = mysqli_fetch_all($recentRecipesResult, MYSQLI_ASSOC);

// Query to fetch favorite recipes based on the logged-in user
$favoriteQuery = "SELECT r.Recipe_title, r.Recipe_id
                  FROM recipes r
                  INNER JOIN user_favorites f ON f.Recipe_id = r.Recipe_id
                  WHERE f.User_id = ?
                  ORDER BY f.favorite_id DESC LIMIT 3"; // Replace with your preferred order
$stmt = $conn->prepare($favoriteQuery);
$stmt->bind_param("i", $uid);
$stmt->execute();
$favoriteRecipesResult = $stmt->get_result();
$favoriteRecipes = $favoriteRecipesResult->fetch_all(MYSQLI_ASSOC);

// Query for categories based on recipes uploaded by the user

// Query to fetch categories based on the logged-in user's uploaded recipes
$categoriesQuery = "SELECT DISTINCT c.Category_name
                    FROM categories c
                    INNER JOIN recipes r ON r.Category_id = c.Category_id
                    WHERE r.User_id = $userId
                    ORDER BY c.Category_name";  // Adjust column names if needed

// Execute the query and fetch results
$categoriesResult = mysqli_query($conn, $categoriesQuery);
$categories = mysqli_fetch_all($categoriesResult, MYSQLI_ASSOC);


// Query to get unread notifications for the user
$query = "SELECT * FROM notifications WHERE User_id = ? AND Status = 'unread' ORDER BY Created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $uid); // Assuming $uid is the logged-in user ID
$stmt->execute();
$result = $stmt->get_result();

$newNotifications = $result->num_rows; // Count the unread notificationsecho '</div>';


// Query for total uploaded recipes
$query = "SELECT COUNT(*) AS totalUploadedRecipes FROM recipes WHERE User_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $uid);  // Use $uid here
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$totalUploadedRecipes = $row['totalUploadedRecipes'];

// Query to get total ratings (comments) made by the user
$query = "SELECT COUNT(*) AS totalCommentsMade FROM recipe_ratings WHERE User_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $uid);  // Use $uid here
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$totalCommentsMade = $row['totalCommentsMade'];


$query = "SELECT r.Recipe_id, r.Recipe_title, COUNT(rr.User_id) as favorite_count 
          FROM recipe_ratings rr 
          JOIN recipes r ON rr.Recipe_id = r.Recipe_id 
          WHERE r.User_id != ? 
          GROUP BY r.Recipe_id 
          ORDER BY favorite_count DESC 
          LIMIT 5";  // Limit to top 5 favorite recipes
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);  // Use bind_param() for mysqli
$stmt->execute();
$result = $stmt->get_result();
$favorite_recipes = $result->fetch_all(MYSQLI_ASSOC);


$loggedInUserId = $_SESSION['uid'];

// Fetch followers for the logged-in user
$followersQuery = "
    SELECT u.User_id, u.First_name, u.Last_name, u.profile_picture, uf.follow_date
    FROM user_followers uf
    JOIN users u ON uf.follower_id = u.User_id
    WHERE uf.followee_id = ?
    ORDER BY uf.follow_date DESC";
$stmt = $conn->prepare($followersQuery);
$stmt->bind_param("i", $loggedInUserId);
$stmt->execute();
$followers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$followingQuery = "
    SELECT u.User_id, u.First_name, u.Last_name, u.profile_picture, uf.follow_date
    FROM user_followers uf
    JOIN users u ON uf.followee_id = u.User_id
    WHERE uf.follower_id = ?
    ORDER BY uf.follow_date DESC";
$stmt = $conn->prepare($followingQuery);
$stmt->bind_param("i", $loggedInUserId);
$stmt->execute();
$following = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

?>

<?php
if (isset($_SESSION['success_message'])) {
    echo "<script>alert('" . $_SESSION['success_message'] . "');</script>";
    unset($_SESSION['success_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<style>
   /* Style for the Upload now button */
.btn-upload-now {
    display: inline-block;
    background-color: transparent;
    color: #ff6f61; /* Calm pink color for the button */
    border: 2px solid #ff6f61; /* Border matching the button color */
    padding: 10px 20px;
    font-size: 16px;
    text-align: center;
    text-decoration: none;
    border-radius: 30px; /* Rounded edges for a clean look */
    transition: all 0.3s ease; /* Smooth transition for hover effects */
    margin-top: 10px; /* Ensure there's space between the message and button */
}

.btn-upload-now:hover {
    background-color:rgb(8, 7, 7); /* Light pink background on hover */
    color: white; /* White text on hover */
    box-shadow: 0 4px 8px rgba(255, 111, 97, 0.3); /* Light shadow on hover */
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

        <!-- Welcome Banner -->
<div class="welcome-banner" id="welcomeBanner">
    <div class="banner-content">
        <h1>Welcome back, <span class="highlight"><?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></span>!</h1>
        <p>Here's an overview of your dashboard.</p>
    </div>
    <div class="banner-image">
        <img src="../images/dashboard_welcome.jpg" alt="Welcome Image">
    </div>
</div>

<script>
    // Wait for 3 seconds (3000ms) and then hide the welcome banner
    setTimeout(function() {
        document.getElementById('welcomeBanner').style.display = 'none';
    }, 3000);
</script>



          <!-- Profile Dropdown -->
<div class="dashboard-header">
    <nav class="navbar">
        <div class="navbar-container position-relative">
            <!-- User Profile Section -->
            <div class="user-profile" onclick="toggleDropdown()">
                <div class="user-image">
                    <img src="<?php echo isset($profileImage) && $profileImage ? $imagePath : '../uploads/profile_images/default.jpg'; ?>" alt="Profile Image" class="rounded-circle">
                </div>
                <span class="user-name ms-2"><?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></span>
            </div>

            <!-- Notifications Icon (Click to go to notifications.php) -->
            <div class="notifications-icon position-relative ms-3">
                <a href="notification.php">
                    <i class="bi bi-bell-fill fs-4 text-danger"></i>
                    <?php if ($newNotifications > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo $newNotifications; ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>

            <!-- Profile Dropdown Menu -->
            <div id="profile-dropdown" class="profile-dropdown">
                <a href="edit_profile.php"><i class="bi bi-pencil-square"></i> Edit Profile</a>
                <a href="changepassword.php"><i class="bi bi-lock"></i> Change Password</a>
                <a href="view_profile.php"><i class="bi bi-image-fill"></i> View Profile</a>
                <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </nav>
</div>


<!-- Dashboard Content -->
<div class="content">
    <h2 class="mb-5 text-center text-muted">Dashboard Overview</h2>
    <div class="card-container d-flex flex-wrap justify-content-between">
        <!-- Total Recipes Card -->
        <div class="card shadow-lg rounded-4 mb-4 hover-card" style="width: 20rem; border-left: 5px solid #a8d8ff; background: linear-gradient(145deg, #ffffff, #f5f9fc);">
            <div class="card-body text-center py-4">
                <div class="icon mb-3 p-3 rounded-circle" style="background-color: #a8d8ff; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-bag-fill fs-4 text-primary"></i>
                </div>
                <h5 class="card-title fw-semibold text-dark my-3">Total Recipes</h5>
                <p class="card-text fs-4 text-muted"><?php echo $totalRecipes; ?></p>
            </div>
        </div>

        <!-- Comments Card -->
        <div class="card shadow-lg rounded-4 mb-4 hover-card" style="width: 20rem; border-left: 5px solid #c1e7f1; background: linear-gradient(145deg, #ffffff, #f5f9fc);">
            <div class="card-body text-center py-4">
                <div class="icon mb-3 p-3 rounded-circle" style="background-color: #c1e7f1; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-chat-dots-fill fs-4 text-info"></i>
                </div>
                <h5 class="card-title fw-semibold text-dark my-3">Comments</h5>
                <p class="card-text fs-4 text-muted"><?php echo $totalComments; ?></p>
            </div>
        </div>

        <!-- Ratings Card -->
        <div class="card shadow-lg rounded-4 mb-4 hover-card" style="width: 20rem; border-left: 5px solid #ffe06d; background: linear-gradient(145deg, #ffffff, #f9fbe6);">
            <div class="card-body text-center py-4">
                <div class="icon mb-3 p-3 rounded-circle" style="background-color: #ffe06d; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-star-fill fs-4 text-warning"></i>
                </div>
                <h5 class="card-title fw-semibold text-dark my-3">Ratings</h5>
                <p class="card-text fs-4 text-muted"><?php echo $averageRating; ?></p>
            </div>
        </div>
    </div>

    <!-- All Sections Wrapper -->
    <div class="all-sections-wrapper">

        <!-- Following Section -->
        <div class="section following-section mb-4">
            <h3>Your Following</h3>
            <?php if (!empty($following)): ?>
                <div class="row">
                    <?php foreach ($following as $followed): ?>
                        <div class="col-md-4 mb-3">
                            <div class="following-item">
                                <div class="following-info">
                                    <a href="../profile_details.php?uid=<?php echo htmlspecialchars($followed['User_id']); ?>" class="profile-link">
                                        <img src="../uploads/profile_images/<?php echo htmlspecialchars($followed['profile_picture']); ?>" 
                                             alt="Profile Picture" class="following-img">
                                    </a>
                                    <a href="../profile_details.php?uid=<?php echo htmlspecialchars($followed['User_id']); ?>" class="profile-link">
                                        <span class="following-name"><?php echo htmlspecialchars($followed['First_name'] . ' ' . $followed['Last_name']); ?></span>
                                    </a>
                                </div>
                                <small class="follow-date">Following since: <?php echo date("F j, Y, g:i a", strtotime($followed['follow_date'])); ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>You are not following anyone yet.</p>
            <?php endif; ?>
        </div>

        <!-- Followers Section -->
        <div class="section followers-section mb-4">
            <h3>Your Followers</h3>
            <?php if (!empty($followers)): ?>
                <div class="row">
                    <?php foreach ($followers as $follower): ?>
                        <div class="col-md-4 mb-3">
                            <div class="follower-item">
                                <div class="follower-info">
                                    <a href="../profile_details.php?uid=<?php echo htmlspecialchars($follower['User_id']); ?>" class="profile-link">
                                        <img src="../uploads/profile_images/<?php echo htmlspecialchars($follower['profile_picture']); ?>" 
                                             alt="Profile Picture" class="follower-img">
                                    </a>
                                    <a href="../profile_details.php?uid=<?php echo htmlspecialchars($follower['User_id']); ?>" class="profile-link">
                                        <span class="follower-name"><?php echo htmlspecialchars($follower['First_name'] . ' ' . $follower['Last_name']); ?></span>
                                    </a>
                                </div>
                                <small class="follow-date">Followed on: <?php echo date("F j, Y, g:i a", strtotime($follower['follow_date'])); ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>No followers yet.</p>
            <?php endif; ?>
        </div>

        <!-- Recipe Cards Section -->
<div class="section recipe-cards mb-4">
    <h3>Uploaded Recipes</h3>
    <?php foreach ($recipes as $recipe): ?>
        <div class="recipe-card">
            <div class="recipe-card-img-container">
                <?php
                $imagePath = '../assets/upload_recipe/' . basename($recipe['recipe_image']);
                $fullImagePath = $_SERVER['DOCUMENT_ROOT'] . "/food_fusion/" . $imagePath;

                if (empty($recipe['recipe_image']) || !file_exists($fullImagePath)) {
                    $imageSrc = '/food_fusion/placeholder.jpg'; // Placeholder image
                } else {
                    $imageSrc = $imagePath;
                }
                ?>
                <img src="<?php echo $imageSrc; ?>" alt="<?php echo htmlspecialchars($recipe['Recipe_title']); ?>" class="recipe-img">
            </div>
            <div class="recipe-card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($recipe['Recipe_title']); ?></h5>
                <div class="actions">
                    <span class="time"><i class="icon-clock"></i> <?php echo htmlspecialchars($recipe['prepare_time']); ?> min</span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>


       <!-- Recent Recipes Section -->
<div class="section recent-recipes-section mb-4">
    <div class="card-body">
        <h5 class="section-title">Recent Recipes</h5>
        <ul>
            <?php if (empty($recentRecipes)): ?>
                <li>No recent recipes available.</li>
                <li><a href="recipe_add_card.php" class="btn-upload-now">Upload now</a></li>
            <?php else: ?>
                <?php foreach ($recentRecipes as $recipe): ?>
                    <li><a href="../recipe_details.php?recipe_id=<?php echo $recipe['Recipe_id']; ?>"><?php echo $recipe['Recipe_title']; ?></a></li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</div>

<!-- Favorite Recipes Section -->
<div class="section favorite-recipes-section mb-4">
    <div class="card-body">
        <h5 class="section-title">Favorite Recipes</h5>
        <ul>
            <?php if (empty($favoriteRecipes)): ?>
                <li>No favorite recipes available. Add some to your favorites!</li>
            <?php else: ?>
                <?php foreach ($favoriteRecipes as $recipe): ?>
                    <li><a href="../recipe_details.php?recipe_id=<?php echo $recipe['Recipe_id']; ?>"><?php echo $recipe['Recipe_title']; ?></a></li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</div>


    </div> <!-- End All Sections Wrapper -->

</div>



</div>
<script>
// Function to toggle the visibility of the profile dropdown
function toggleDropdown() {
    const dropdown = document.getElementById('profile-dropdown');
    
    // Toggle the 'show' class to either show or hide the dropdown
    if (dropdown.classList.contains('show')) {
        dropdown.classList.remove('show');
    } else {
        dropdown.classList.add('show');
    }
}
</script>

</body>
</html>


