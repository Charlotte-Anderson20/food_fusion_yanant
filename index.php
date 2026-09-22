<?php
// Include your database connection
include('classes/db.php');

// Start the session
session_start();
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['error_message']); 



// Check if the user is logging out
if (isset($_POST['logout'])) {
    // Clear the session
    session_unset();
    session_destroy();

    // Clear cookies
    setcookie("cookie_consent", "", time() - 3600, "/");
    setcookie("user_data", "", time() - 3600, "/");
    unset($_COOKIE['cookie_consent']);
    unset($_COOKIE['user_data']);

    // Redirect after logout
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Check if the cookie consent has been set
if (!isset($_COOKIE['cookie_consent'])) {
    // Check if the user has accepted the cookies
    if (isset($_POST['accept_cookies'])) {
        // Assuming you have the User_id and email available in the session after login
        if (isset($_SESSION['uid']) && isset($_SESSION['email'])) {
            // Prepare the data to store in the cookie (User_id and email)
            $user_data = json_encode([
                'user_id' => $_SESSION['uid'],
                'email' => $_SESSION['email']
            ]);

            // Set the consent cookie with user data
            setcookie(
                "cookie_consent", 
                "accepted", 
                time() + (30 * 24 * 60 * 60), // Cookie expiry time (30 days)
                "/", 
                "", 
                isset($_SERVER["HTTPS"]), // Secure flag is true only if using HTTPS
                true  // HttpOnly flag for security
            );

            // Set the user data cookie
            setcookie(
                "user_data", 
                $user_data, 
                time() + (30 * 24 * 60 * 60), // Cookie expiry time (30 days)
                "/", 
                "", 
                isset($_SERVER["HTTPS"]), // Secure flag
                true  // HttpOnly flag
            );

            // Set session variable to show success message
            $_SESSION['cookie_success'] = "Cookie is set!";
            $_SESSION['cookie_success_displayed'] = false;

            // Redirect to avoid showing the success message on refresh
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }
    }
} else {
    // The cookie is already set, so we don't need to display the popup
    if (!isset($_SESSION['cookie_success_displayed'])) {
        $_SESSION['cookie_success_displayed'] = false; // Flag to indicate success message was shown
        $_SESSION['cookie_success'] = "Cookie is set!";
    }
}

// Check if cookies exist, and automatically log the user in if valid
if (!isset($_SESSION['uid']) && isset($_COOKIE['user_data'])) {
    $user_data = json_decode($_COOKIE['user_data'], true);
    $_SESSION['uid'] = $user_data['user_id'];
    $_SESSION['email'] = $user_data['email'];
}

// Display success message only once if set in the session and then unset it
if (isset($_SESSION['cookie_success']) && !$_SESSION['cookie_success_displayed']) {
    echo '<div id="success-message">' . $_SESSION['cookie_success'] . '</div>';
    $_SESSION['cookie_success_displayed'] = true; // Ensure the message shows only once
    unset($_SESSION['cookie_success']); // Unset it after displaying
}


// Get the cuisine_id from the URL parameter
$cuisineId = isset($_GET['cuisine_id']) ? intval($_GET['cuisine_id']) : 0;

// Check if the user is logged in
if (isset($_SESSION['uid'])) {
    $user_id = $_SESSION['uid'];

    // Fetch the user's first name, last name, and profile image
    $query_user = "SELECT First_name, Last_name, profile_picture FROM users WHERE User_id = ?";
    $stmt_user = $conn->prepare($query_user);
    $stmt_user->bind_param("i", $user_id);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();
    $user = $result_user->fetch_assoc();

    $first_name = htmlspecialchars($user['First_name']);
    $last_name = htmlspecialchars($user['Last_name']);
    $profile_picture = htmlspecialchars($user['profile_picture']);

    // Set a default image if the profile picture is missing
    if (empty($profile_picture)) {
        $profile_picture = 'images/default-profile.png';  // Adjust the path to your default image
    } else {
        $profile_picture = 'uploads/profile_images/' . basename($profile_picture); // Use the actual profile picture path
    }
} else {
    $first_name = $last_name = '';
    $profile_picture = 'images/default-profile.png'; // Default image for logged-out users
}

// Fetch recipes for the selected cuisine
$query = "
    SELECT r.Recipe_id, r.Recipe_title, r.recipe_image, u.First_name, u.Last_name
    FROM recipes r
    JOIN cuisine c ON r.Cuisine_id = c.Cuisine_id
    JOIN users u ON r.User_id = u.User_id  -- Assuming User_id is the foreign key in recipes table
    WHERE r.Cuisine_id = $cuisineId
";
$result = mysqli_query($conn, $query);

// Display the recipes
if (mysqli_num_rows($result) > 0) {
    echo "<h2>Recipes from Selected Cuisine</h2>";
    echo "<div class='row'>";
    while ($row = mysqli_fetch_assoc($result)) {
        $recipeTitle = htmlspecialchars($row['Recipe_title']);
        $username = htmlspecialchars($row['First_name'] . ' ' . $row['Last_name']); // Concatenate first and last name
        $imagePath = trim($row['recipe_image']);
        
        if (empty($imagePath)) {
            $imagePath = 'assets/upload_recipe/default-recipe.jpg';
        } else {
            $imagePath = 'assets/upload_recipe/' . basename($imagePath);
        }

        echo "
        <div class='col-md-4'>
            <div class='recipe-card card mb-4'>
                <img src='{$imagePath}' alt='{$recipeTitle}' class='card-img-top img-fluid'>
                <div class='card-body text-center'>
                    <h5 class='card-title'>{$recipeTitle}</h5>
                    <p><strong>Posted By:</strong> {$username}</p>
                    <a href='recipe_details.php?recipe_id={$row['Recipe_id']}' class='btn btn-primary mt-3'>View Details</a>
                </div>
            </div>
        </div>";
    }
    echo "</div>";
} else {
    echo "";
}


// Fetch the most favorite recipes from the database
$query = "
    SELECT recipes.Recipe_id, recipes.Recipe_title, recipes.recipe_image, COUNT(user_favorites.Recipe_id) AS favorite_count
    FROM user_favorites
    JOIN recipes ON user_favorites.Recipe_id = recipes.Recipe_id
    GROUP BY recipes.Recipe_id, recipes.Recipe_title, recipes.recipe_image
    ORDER BY favorite_count DESC
    LIMIT 5
"; 

$result = mysqli_query($conn, $query);
$favorite_recipes = [];

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $favorite_recipes[] = $row;
    }
}


// Follower section
// Query to get the most followed users (users with the most followers)
$mostFollowedQuery = "
    SELECT u.User_id, u.First_name, u.Last_name, u.profile_picture, COUNT(uf.follower_id) AS follower_count
    FROM user_followers uf
    JOIN users u ON uf.followee_id = u.User_id
    GROUP BY u.User_id
    ORDER BY follower_count DESC
    LIMIT 5";  // Limit to top 5 users with most followers

// Prepare and execute the query
$stmt = $conn->prepare($mostFollowedQuery);
$stmt->execute();

// Fetch the result
$most_followed_users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Assuming $conn is your database connection
$query = "
    SELECT r.Recipe_id, r.Recipe_title, r.recipe_image, c.Category_name
    FROM recipes r
    JOIN categories c ON r.Category_id = c.Category_id
    WHERE c.Category_name = 'Drinks'
";
$result = $conn->query($query);

$drink_recipes = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $drink_recipes[] = $row;
    }
}

// Define weights for rating, comment count, and favorites
$rating_weight = 0.4;
$comment_weight = 0.3;
$favorite_weight = 0.3;

// Query to get the rating, comments, and favorites for each recipe
$query = "
    SELECT 
        r.Recipe_id,
        r.Recipe_title,
        r.recipe_image,
        IFNULL(AVG(rr.rating), 0) AS average_rating,
        COUNT(DISTINCT rr.comment) AS comment_count,
        COUNT(uf.Recipe_id) AS favorite_count
    FROM recipes r
    LEFT JOIN recipe_ratings rr ON r.Recipe_id = rr.Recipe_id
    LEFT JOIN user_favorites uf ON r.Recipe_id = uf.Recipe_id
    GROUP BY r.Recipe_id, r.Recipe_title, r.recipe_image
    ORDER BY (
        ($rating_weight * IFNULL(AVG(rr.rating), 0)) +
        ($comment_weight * COUNT(DISTINCT rr.comment)) +
        ($favorite_weight * COUNT(uf.Recipe_id))
    ) DESC
    LIMIT 5
";

// Execute the query
$result = mysqli_query($conn, $query);
$popular_recipes = [];

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $popular_recipes[] = $row;
    }
}

if (isset($_SESSION['error'])) {
    $error_messages = $_SESSION['error'];
    unset($_SESSION['error']); // Clear the error after displaying
}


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
    <title>FoodFusion Landing Page</title>
    
  <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Bootstrap JS -->
    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<style>
        .error-message {
            display: none;
            background-color:rgb(244, 10, 25);
            color:rgb(15, 2, 3);
            padding: 15px;
            margin: 10px 0;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            font-size: 20px;
        }
    </style>
<body>
<?php if (isset($error_messages)): ?>
    <div id="error-message" class="error-message">
        <?php echo $error_messages; ?>
    </div>
<?php endif; ?>

 <!-- Navigation Bar -->
 <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#" style="text-decoration: none; color:#79582d; font-family: 'Poppins', sans-serif; font-size: 1.8rem; font-weight: bold;">
            <img src="images/food_fusion.jpg" alt="FoodFusion Logo" style="width: 90px; height: 80px; margin-right: 10px; border-radius: 50%; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
            FoodFusion
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation" style="border: none; background-color: transparent;">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Recipe Collection
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="breakfast.php">Breakfast</a></li>
                        <li><a class="dropdown-item" href="lunch.php">Lunch</a></li>
                        <li><a class="dropdown-item" href="dinner.php">Dinner</a></li>
                        <li><a class="dropdown-item" href="drink.php">Drinks</a></li>
                        <li><a class="dropdown-item" href="recipe_collection.php">Various Recipes</a></li>

                        <!-- Add more categories as needed -->
                    </ul>
                 </li>
                <li class="nav-item"><a class="nav-link" href="about_us.php">About us</a></li>
                <li class="nav-item"><a class="nav-link" href="contact_form.php">Contact Us</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Resources
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="educational_re.php">Educational Resourece</a></li>
                        <li><a class="dropdown-item" href="culinary_re.php">Culinary Resourece</a></li>
                        <!-- Add more categories as needed -->
                    </ul>
                 </li>
                <li class="nav-item"><a class="nav-link" href="community_cook.php">Community Cookbook</a></li>
            </ul>
        </div>
    </div>

    <div class="d-flex justify-content-end align-items-center">
    <?php if ($first_name && $last_name): ?>
        <a href="users/dashboard.php" class="user-profile d-flex align-items-center text-decoration-none mx-2"
           style="padding: 6px 12px; border-radius: 30px; transition: all 0.3s ease-in-out; background: #f8f9fa; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);"
           onmouseover="this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.2)';" onmouseout="this.style.boxShadow='0 4px 8px rgba(0, 0, 0, 0.1)';">
            <img src="<?php echo $profile_picture; ?>" alt="Profile" class="rounded-circle"
                 style="width: 42px; height: 42px; object-fit: cover; border: 2px solid #ddd; transition: border 0.3s;">
            <span class="ms-2 text-dark" style="font-weight: 600; font-size: 16px; color: #333;">
                <?php echo $first_name . ' ' . $last_name; ?>
            </span>
        </a>
        <a href="logout.php" class="btn btn-outline-danger btn-sm mx-2"
           style="font-size: 14px; padding: 6px 12px; border-radius: 20px; transition: all 0.3s ease-in-out; border: 1px solid #dc3545;">
            Logout
        </a>
  

                    <?php else: ?>
                        <!-- Include Bootstrap Icons -->
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

                        <!-- Show login and register buttons if not logged in -->
                        <button class="btn custom-login-btn d-flex align-items-center mx-2 px-4 py-2" style="background-color: #ff7f7f; color: white; border-radius: 30px; font-weight: bold;" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="bi bi-box-arrow-in-right me-2"></i> <!-- Bootstrap Icon -->
                            Login
                        </button>
                        <button class="btn custom-register-btn d-flex align-items-center mx-2 px-4 py-2" style="background-color: #84c0ff; color: white; border-radius: 30px; font-weight: bold;" data-bs-toggle="modal" data-bs-target="#registerModal">
                            <i class="bi bi-person-plus me-2"></i> <!-- Bootstrap Icon -->
                            Register
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>


 <!-- Login Modal -->
 <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login</h5>
                            <!-- Cross button (Close button in modals) -->
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="users/login.php" method="POST" autocomplete="off">
                        
                    <div class="input-box">
                    <i class="bi bi-envelope-plus-fill"></i>
                    <input type="email" name="email" placeholder="Email" required />
                </div>
                        <div class="input-box password-field">
                            <i class="bi bi-lock"></i>
                            <input type="password" name="password" id="password" placeholder="Password" required />
                            <i class="bi bi-eye-slash toggle-password" id="togglePassword"></i>
                        </div>

                        <div class="button">
                            <input type="submit" name="login" value="Login" />
                        </div>

                        <!-- Social Media Icons -->
                        <div class="social-media-icons text-center mt-4">
                        <h4>Follow us:</h4>
                        <div class="icons">
                            <a href="https://www.facebook.com" target="_blank">
                                <img src="users/images/facebook.png" alt="Facebook Icon" />
                            </a>
                            <a href="https://www.twitter.com" target="_blank">
                                <img src="users/images/twitter.png" alt="Twitter Icon" />
                            </a>
                            <a href="https://www.instagram.com" target="_blank">
                                <img src="users/images/instagram.png" alt="Instagram Icon" />
                            </a>
                            <a href="https://www.linkedin.com" target="_blank">
                                <img src="users/images/linkedin.png" alt="LinkedIn Icon" />
                            </a>
                        </div>
                    </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php if (!empty($error_message)): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                // Display the error message inside the modal
                const modalBody = document.querySelector("#loginModal .modal-body");
                const errorDiv = document.createElement("div");
                errorDiv.className = "alert alert-danger";
                errorDiv.textContent = "<?php echo htmlspecialchars($error_message); ?>";
                modalBody.insertBefore(errorDiv, modalBody.firstChild);

                // Open the modal
                const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                loginModal.show();
            });
        </script>
    <?php endif; ?>


<!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="registerModalLabel">Register</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="users/register.php" method="POST" enctype="multipart/form-data">
                    <div class="input-box">
                        <i class="bi bi-person-fill"></i>
                        <input type="text" name="fname" placeholder="First Name" required />
                    </div>
                    <div class="input-box">
                        <i class="bi bi-person-fill"></i>
                        <input type="text" name="sname" placeholder="Last Name" required />
                    </div>
                    <div class="input-box">
                        <i class="bi bi-envelope-plus-fill"></i>
                        <input type="email" name="email" placeholder="Email" required />
                    </div>
                    <div class="input-box">
                        <i class="bi bi-telephone-fill"></i>
                        <input type="text" name="phone" placeholder="Phone Number" required />
                    </div>
                    <div class="input-box">
                        <i class="bi bi-person-lock"></i>
                        <input type="password" id="passwordRegister" name="password" placeholder="Password" required />
                        <i class="bi bi-eye-slash toggle-eye" id="togglePasswordRegister" style="cursor: pointer;"></i>
                    </div>
                    <div class="input-box">
                        <i class="bi bi-check-circle-fill"></i>
                        <input type="password" id="cpasswordRegister" name="cpass" placeholder="Confirm Password" required />
                        <i class="bi bi-eye-slash toggle-eye" id="toggleCPasswordRegister" style="cursor: pointer;"></i>
                    </div>

                    <div class="input-box">
                        <i class="bi bi-file-earmark-image-fill"></i>
                        <input type="file" name="profile_picture" accept="image/*">
                    </div>
                    <div class="button">
                        <input type="submit" name="register" value="Register" />
                    </div>

                                                <!-- Social Media Icons -->
                             <!-- Social Media Icons -->
                        <div class="social-media-icons text-center mt-4">
                        <h4>Follow us:</h4>
                        <div class="icons">
                            <a href="https://www.facebook.com" target="_blank">
                                <img src="users/images/facebook.png" alt="Facebook Icon" />
                            </a>
                            <a href="https://www.twitter.com" target="_blank">
                                <img src="users/images/twitter.png" alt="Twitter Icon" />
                            </a>
                            <a href="https://www.instagram.com" target="_blank">
                                <img src="users/images/instagram.png" alt="Instagram Icon" />
                            </a>
                            <a href="https://www.linkedin.com" target="_blank">
                                <img src="users/images/linkedin.png" alt="LinkedIn Icon" />
                            </a>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php if (!empty($_SESSION['errors'])): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Display the error message inside the modal
            const modalBody = document.querySelector("#registerModal .modal-body");
            const errorDiv = document.createElement("div");
            errorDiv.className = "alert alert-danger";
            errorDiv.innerHTML = "<?php echo implode('<br>', $_SESSION['errors']); ?>";
            modalBody.insertBefore(errorDiv, modalBody.firstChild);

            // Open the modal
            const registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
            registerModal.show();
        });
    </script>
<?php
    unset($_SESSION['errors']); // Clear errors after displaying
endif;
?>



<!-- Hero Section -->
<header class="hero-section text-center py-5">
    <div class="container">
        <h1 class="display-4 animate__animated animate__fadeInDown">Welcome to FoodFusion</h1>
        <p class="lead">Discover, Cook, and Share the joy of culinary arts with us!</p>
    </div>

    <!-- Carousel -->
    <div id="foodCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
            <!-- Carousel Item 1 -->
            <div class="carousel-item active">
                <img src="images/hang.jpg" class="d-block w-100" alt="Delicious Pasta">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Delicious Burger</h5>
                    <p>Indulge in the rich flavors of freshly prepared pasta.</p>
                </div>
            </div>
            <!-- Carousel Item 2 -->
            <div class="carousel-item">
                <img src="images/juicy.jpg" class="d-block w-100" alt="Tasty Salad">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Fresh Fruits</h5>
                    <p>A perfect blend of freshness and flavor in every bite.</p>
                </div>
            </div>
            <!-- Carousel Item 3 -->
            <div class="carousel-item">
                <img src="images/dessert.jpg" class="d-block w-100" alt="Delectable Desserts">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Delectable Desserts</h5>
                    <p>End your meal with a sweet indulgence that satisfies every craving.</p>
                </div>
            </div>
        </div>

        <!-- Carousel Controls (optional) -->
        <button class="carousel-control-prev" type="button" data-bs-target="#foodCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#foodCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</header>


    <!-- Mission Section -->
    <section id="mission" class="py-5">
        <div class="container text-center">
            <h2 class="mb-4">Our Mission</h2>
            <p>At FoodFusion, we aim to connect culinary enthusiasts, celebrate diverse cuisines, and promote the joy of cooking through delicious recipes and engaging events.</p>
        </div>
    </section>


    <!-- Search Box -->
<form class="d-flex ms-3 search-form" id="searchForm">
    <div class="input-group">
        <input 
            class="form-control custom-search" 
            type="search" 
            placeholder="Search recipes..." 
            aria-label="Search" 
            name="search" 
            id="searchBox"
        />
    </div>
</form>


<!-- Placeholder for displaying search results dynamically -->
<div id="searchResults"></div>

<!-- Overall Popular -->
<section id="recipes" class="container my-5">
   <!-- Display Most Popular Recipes -->
   <h3 class="mb-4">Overall Most Popular Recipes</h3>
   <div class="row">
      <?php
      if (count($popular_recipes) > 0) {
         foreach ($popular_recipes as $recipe) {
            $recipeTitle = htmlspecialchars($recipe['Recipe_title']);
            $imagePath = !empty($recipe['recipe_image']) ? 'assets/upload_recipe/' . basename($recipe['recipe_image']) : '../assets/upload_recipe/default-recipe.jpg';
            $averageRating = number_format($recipe['average_rating'], 1);
            $commentCount = $recipe['comment_count'];
            $favoriteCount = $recipe['favorite_count'];
            ?>

            <div class='col-md-4 mb-4'>
                <div class='recipe-card card'>
                    <img src='<?php echo $imagePath; ?>' alt='<?php echo $recipeTitle; ?>' class='card-img-top img-fluid'>
                    <div class='card-body text-center'>
                        <h5 class='card-title'><?php echo $recipeTitle; ?></h5>
                        <div class='d-flex justify-content-between align-items-center'>
                            <p>
                                <i class="bi bi-star-fill text-warning"></i> 
                                <strong>Rating:</strong> <?php echo $averageRating; ?>
                            </p>

                            <p>
                                <i class="bi bi-chat-dots-fill text-primary"></i> 
                                <strong>Comments:</strong> <?php echo $commentCount; ?>
                            </p>
                            
                            <p>
                                <i class="bi bi-heart-fill text-danger"></i> 
                                <strong>Favorites:</strong> <?php echo $favoriteCount; ?>
                            </p>
                        </div>
                        <a href='recipe_details.php?recipe_id=<?php echo $recipe['Recipe_id']; ?>' class='btn btn-outline-pink mt-3'>
                            <i class="bi bi-eye-fill"></i> View Details
                        </a>
                    </div>
                </div>
            </div>

            <?php
         }
      } else {
         echo "<p>No popular recipes found.</p>";
      }
      ?>
   </div>
</section>



<!-- News Feed -->
<section id="recipes" class="container my-5">
   <!-- Display Most Rated Recipes -->
   <h3 class="mb-4">Most Rated Recipes</h3>
   <div class="row">
      <?php
      // Fetch most-rated recipes
      $queryMostRated = "
      SELECT r.Recipe_id, r.Recipe_title, r.recipe_image, c.Cuisine_name, 
             CONCAT(u.First_name, ' ', u.Last_name) AS Username,  
             u.Profile_picture,
             IFNULL(AVG(rr.rating), 0) AS Average_rating,
             r.User_id
      FROM recipes r
      LEFT JOIN cuisine c ON r.Cuisine_id = c.Cuisine_id
      LEFT JOIN users u ON r.User_id = u.User_id
      LEFT JOIN recipe_ratings rr ON r.Recipe_id = rr.Recipe_id
      GROUP BY r.Recipe_id
      ORDER BY Average_rating DESC
      LIMIT 5";

      $resultMostRated = mysqli_query($conn, $queryMostRated);

      if (mysqli_num_rows($resultMostRated) > 0) {
         while ($row = mysqli_fetch_assoc($resultMostRated)) {
            $recipeTitle = htmlspecialchars($row['Recipe_title']);
            $username = htmlspecialchars($row['Username']);
            $cuisine = htmlspecialchars($row['Cuisine_name']);
            $profilePicturePath = !empty($row['Profile_picture']) ? '../uploads/profile_images/' . basename($row['Profile_picture']) : '../uploads/profile_images/default-profile.jpg';
            $imagePath = !empty($row['recipe_image']) ? 'assets/upload_recipe/' . basename($row['recipe_image']) : '../assets/upload_recipe/default-recipe.jpg';
            $averageRating = number_format($row['Average_rating'], 1);
            $starRating = round($row['Average_rating']); // Round rating for stars

            // Check if User_id exists before accessing it
            $userId = isset($row['User_id']) ? $row['User_id'] : null;
            ?>

            <div class='col-md-4 mb-4'>
                <div class='recipe-card card'>
                    <img src='<?php echo $imagePath; ?>' alt='<?php echo $recipeTitle; ?>' class='card-img-top img-fluid'>
                    <div class='card-body text-center'>
                        <div class='user-info d-flex align-items-center mb-3'>
                            <!-- Link to profile_details.php -->
                            <a href='profile_details.php?uid=<?php echo htmlspecialchars($userId); ?>' style='text-decoration: none;s'>
                                <img src='<?php echo $profilePicturePath; ?>' alt='<?php echo $username; ?>' class='rounded-circle' style='width: 40px; height: 40px; object-fit: cover; margin-right: 10px;'>
                                <p class='mt-2'><strong>Posted By:</strong> <?php echo $username; ?></p>
                            </a>
                        </div>
                        <h5 class='card-title'><?php echo $recipeTitle; ?></h5>
                        <div class='d-flex justify-content-between align-items-center'>
                            <p><strong>Cuisine:</strong> <i class="bi bi-globe"></i> <?php echo $cuisine; ?></p>
                        </div>
                    
                        <div class='rating mb-3'>
                            <strong>Rating:</strong> <?php echo $averageRating; ?>
                            <span class='stars'>
                                <?php
                                // Display stars for the rating using Bootstrap icons
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $starRating) {
                                        echo "<i class='bi bi-star-fill text-warning'></i>"; // Filled star
                                    } else {
                                        echo "<i class='bi bi-star'></i>"; // Empty star
                                    }
                                }
                                ?>
                            </span>
                        </div>


                        <a href='recipe_details.php?recipe_id=<?php echo $row['Recipe_id']; ?>' class='btn btn-outline-pink mt-3'>View Details</a>
                    </div>
                </div>
            </div>

            <?php
         }
      } else {
         echo "<p>No highly-rated recipes found.</p>";
      }
      ?>
   </div>
</section>


<!-- News Feed -->
<section id="recipes" class="container my-5">
   <!-- Display Recipe with Most Comments -->
   <h3 class="mb-4">Most Commented Recipe</h3>
   <div class="row">
      <?php
      // Fetch recipe with most comments from recipe_ratings table
      $queryMostCommented = "
      SELECT r.Recipe_id, r.Recipe_title, r.recipe_image, c.Cuisine_name, 
             CONCAT(u.First_name, ' ', u.Last_name) AS Username,  
             u.Profile_picture,
             COUNT(rr.comment) AS Comment_count,  -- Count the 'comment' column in recipe_ratings
             r.User_id
      FROM recipes r
      LEFT JOIN cuisine c ON r.Cuisine_id = c.Cuisine_id
      LEFT JOIN users u ON r.User_id = u.User_id
      LEFT JOIN recipe_ratings rr ON r.Recipe_id = rr.Recipe_id
      GROUP BY r.Recipe_id
      ORDER BY Comment_count DESC
      LIMIT 1";

      $resultMostCommented = mysqli_query($conn, $queryMostCommented);

      if (mysqli_num_rows($resultMostCommented) > 0) {
         $row = mysqli_fetch_assoc($resultMostCommented);
         $recipeTitle = htmlspecialchars($row['Recipe_title']);
         $username = htmlspecialchars($row['Username']);
         $cuisine = htmlspecialchars($row['Cuisine_name']);
         $profilePicturePath = !empty($row['Profile_picture']) ? '../uploads/profile_images/' . basename($row['Profile_picture']) : '../uploads/profile_images/default-profile.jpg';
         $imagePath = !empty($row['recipe_image']) ? 'assets/upload_recipe/' . basename($row['recipe_image']) : '../assets/upload_recipe/default-recipe.jpg';
         $commentCount = $row['Comment_count'];

         // Check if User_id exists before accessing it
         $userId = isset($row['User_id']) ? $row['User_id'] : null;
         ?>

         <div class='col-md-4 mb-4'>
            <div class='recipe-card card'>
               <img src='<?php echo $imagePath; ?>' alt='<?php echo $recipeTitle; ?>' class='card-img-top img-fluid'>
               <div class='card-body text-center'>
                  <div class='user-info d-flex align-items-center mb-3'>
                     <!-- Link to profile_details.php -->
                     <a href='profile_details.php?uid=<?php echo htmlspecialchars($userId); ?>' style='text-decoration: none'>
                        <img src='<?php echo $profilePicturePath; ?>' alt='<?php echo $username; ?>' class='rounded-circle' style='width: 40px; height: 40px; object-fit: cover; margin-right: 10px;'>
                        <p class='mt-2'><strong>Posted By:</strong> <?php echo $username; ?></p>
                     </a>
                  </div>
                  <h5 class='card-title'><?php echo $recipeTitle; ?></h5>
                  <div class='d-flex justify-content-between align-items-center'>
                     <p><strong>Cuisine:</strong> <i class="bi bi-globe"></i> <?php echo $cuisine; ?></p>
                  </div>

                  <div class='rating mb-3'>
                     <strong>Comments:</strong> <?php echo $commentCount; ?>
                  </div>

                  <a href='recipe_details.php?recipe_id=<?php echo $row['Recipe_id']; ?>' class='btn btn-outline-pink mt-3'>View Details</a>
               </div>
            </div>
         </div>

         <?php
      } else {
         echo "<p>No commented recipes found.</p>";
      }
      ?>
   </div>
</section>



<!-- Most Favorite Recipes Section -->
<div class="favorite-recipes-section">
    <h3>Most Users' Favorite Recipes</h3>
    <?php if (!empty($favorite_recipes)): ?>
        <div class="favorite-recipes-cards">
            <?php foreach ($favorite_recipes as $recipe): ?>
                <div class="favorite-recipe-card">
                    <a href="recipe_details.php?recipe_id=<?php echo htmlspecialchars($recipe['Recipe_id']); ?>" class="favorite-recipe-link">
                        <img src="assets/upload_recipe/<?php echo htmlspecialchars($recipe['recipe_image']); ?>" class="favorite-recipe-image" alt="Recipe Image">
                        <div class="favorite-recipe-info">
                            <span class="favorite-recipe-title"><?php echo htmlspecialchars($recipe['Recipe_title']); ?></span>
                            <span class="favorite-recipe-count">Favorites: <?php echo htmlspecialchars($recipe['favorite_count']); ?></span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No favorite recipes found.</p>
    <?php endif; ?>
</div>

<!-- Drinks Recipes Section -->
<div class="drink-recipes-section">
    <h3>Popular Drinks</h3>
    <?php if (!empty($drink_recipes)): ?>
        <div class="drink-recipes-cards">
            <?php foreach ($drink_recipes as $recipe): ?>
                <div class="drink-recipe-card">
                    <a href="recipe_details.php?recipe_id=<?php echo htmlspecialchars($recipe['Recipe_id']); ?>" class="drink-recipe-link">
                        <img src="assets/upload_recipe/<?php echo htmlspecialchars($recipe['recipe_image']); ?>" class="drink-recipe-image" alt="Recipe Image">
                        <div class="drink-recipe-info">
                            <span class="drink-recipe-title"><?php echo htmlspecialchars($recipe['Recipe_title']); ?></span>
                            <span class="drink-recipe-category"><?php echo htmlspecialchars($recipe['Category_name']); ?></span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No drinks recipes found.</p>
    <?php endif; ?>
</div>




<!-- Most Followed Users Section -->
<div class="most-followed-section">
    <h3>Most Followed Recipe Creators</h3>
    <?php if (!empty($most_followed_users)): ?>
        <div class="most-followed-cards">
            <?php foreach ($most_followed_users as $user): 
                // Handle profile picture
                $profilePic = !empty($user['profile_picture']) ? 'uploads/profile_images/' . basename($user['profile_picture']) : 'images/default-profile.png';
            ?>
                <div class="most-followed-user-card">
                    <a href="profile_details.php?uid=<?php echo htmlspecialchars($user['User_id']); ?>" class="most-followed-user-link">
                        <img src="<?php echo htmlspecialchars($profilePic); ?>" class="most-followed-user-image" alt="User Profile Image">
                        <div class="most-followed-user-info">
                            <span class="most-followed-user-name"><?php echo htmlspecialchars($user['First_name'] . ' ' . $user['Last_name']); ?></span>
                            <span class="most-followed-user-count">Followers: <?php echo htmlspecialchars($user['follower_count']); ?></span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No most followed users found.</p>
    <?php endif; ?>
</div>



<!-- Latest Recipes -->
<section id="latest-recipes" class="container py-5">
   <h3 class="mb-4">Latest Recipes</h3>
   <div class="row">
      <?php
      // Fetch latest recipes
      $queryLatestRecipes = "
      SELECT r.Recipe_id, r.Recipe_title, r.recipe_image, c.Cuisine_name, 
             CONCAT(u.First_name, ' ', u.Last_name) AS Username, 
             u.Profile_picture, 
             r.Created_at, r.User_id
      FROM recipes r
      LEFT JOIN cuisine c ON r.Cuisine_id = c.Cuisine_id
      LEFT JOIN users u ON r.User_id = u.User_id
      ORDER BY r.Created_at DESC
      LIMIT 5";

      $resultLatestRecipes = mysqli_query($conn, $queryLatestRecipes);

      if (mysqli_num_rows($resultLatestRecipes) > 0) {
         while ($row = mysqli_fetch_assoc($resultLatestRecipes)) {
            $recipeTitle = htmlspecialchars($row['Recipe_title']);
            $username = htmlspecialchars($row['Username']);
            $profilePicture = !empty($row['Profile_picture']) 
                              ? '../uploads/profile_images/' . basename($row['Profile_picture']) 
                              : '../assets/default-profile.jpg';
            $cuisine = htmlspecialchars($row['Cuisine_name']);
            $createdAt = htmlspecialchars(date("F j, Y, g:i A", strtotime($row['Created_at'])));
            $imagePath = !empty($row['recipe_image']) 
                         ? 'assets/upload_recipe/' . basename($row['recipe_image']) 
                         : '../assets/upload_recipe/default-recipe.jpg';
            $userId = isset($row['User_id']) ? $row['User_id'] : null;

            echo "
            <div class='col-md-4 mb-4'>
                <div class='recipe-card card'>
                    <img src='$imagePath' alt='$recipeTitle' class='card-img-top img-fluid'>
                    <div class='card-body text-center'>
                        <div class='user-info mb-3 d-flex align-items-center justify-content-center'>
                            <!-- Link to profile_details.php -->
                            <a href='profile_details.php?uid=" . htmlspecialchars($userId) . "' style='text-decoration: none; color: inherit;'>
                                <img src='$profilePicture' alt='$username' class='rounded-circle me-2' style='width: 40px; height: 40px;'>
                                <p class='mb-0'><strong>Posted By:</strong> $username</p>
                            </a>
                        </div>
                        <h5 class='card-title'>$recipeTitle</h5>
                        <p><strong>Cuisine:</strong> $cuisine</p>
                        <p class='text-muted'><small>Posted on: $createdAt</small></p>
                        <div class='d-grid'>
                            <a href='recipe_details.php?recipe_id={$row['Recipe_id']}' class='btn btn-outline-pink mt-3'>View Details</a>
                        </div>
                    </div>
                </div>
            </div>";
         }
      } else {
         echo "<p class='text-center'>No latest recipes found.</p>";
      }
      ?>
   </div>
</section>



<!-- Cuisine List Section -->
<section id="cuisines" class="container my-5">
    <h2 class="text-center text-pink mb-4">Explore Recipes by Cuisine</h2>
    <div class="row">
        <?php
        // Fetch cuisines from the cuisine table
        $cuisinesQuery = "SELECT Cuisine_id, Cuisine_name FROM cuisine";
        $cuisinesResult = mysqli_query($conn, $cuisinesQuery);

        if (mysqli_num_rows($cuisinesResult) > 0) {
            while ($row = mysqli_fetch_assoc($cuisinesResult)) {
                $cuisineId = $row['Cuisine_id'];
                $cuisineType = htmlspecialchars($row['Cuisine_name']);

                // Fetch a recipe image for the specific cuisine (get the first recipe image related to this cuisine)
                $recipeImageQuery = "SELECT recipe_image FROM recipes WHERE Cuisine_id = $cuisineId LIMIT 1";
                $recipeImageResult = mysqli_query($conn, $recipeImageQuery);
                $recipeImage = 'assets/images/default-recipe.jpg'; // Default image if no recipe image found

                if (mysqli_num_rows($recipeImageResult) > 0) {
                    $recipeImageRow = mysqli_fetch_assoc($recipeImageResult);
                    $recipeImage = 'assets/upload_recipe/' . basename($recipeImageRow['recipe_image']);
                }

                // Dynamically link to recipes_by_cuisine.php with the cuisine name
                echo "
                    <div class='col-md-4'>
                        <a href='recipe_by_cuisine.php?cuisine_name={$cuisineType}' class='card-link'>
                            <div class='card mb-4 cuisine-card'>
                                <img src='{$recipeImage}' alt='{$cuisineType}' class='card-img-top'>
                                <div class='card-body text-center'>
                                    <h5 class='card-title'>{$cuisineType}</h5>
                                </div>
                            </div>
                        </a>
                    </div>
                ";
            }
        } else {
            echo "<p>No cuisines found.</p>";
        }
        ?>
    </div>
</section>




    <!-- Events Carousel -->
    <section id="events" class="py-5">
        <div class="container text-center">
            <h2 class="mb-4">Upcoming Events</h2>
            <div id="eventCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="./assets/images/cookingevent.jpg" class="d-block w-100" alt="Event">
                        <div class="carousel-caption">
                            <h5>Cooking Workshop</h5>
                            <p>Join us for an interactive pasta-making class.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="./assets/images/event2.jpg" class="d-block w-100" alt="Event">
                        <div class="carousel-caption">
                            <h5>Chef's Special Night</h5>
                            <p>An evening of gourmet delights.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#eventCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#eventCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
<section id="faq" class="py-5 text-center">
    <div class="container">
        <h2 class="mb-4">Frequently Asked Questions</h2>
        <ul class="list-unstyled">
            <li class="faq-item">
                <a href="#faq1" class="faq-link">What is the purpose of this website?</a>
            </li>
            <li class="faq-item">
                <a href="#faq2" class="faq-link">How do I submit a recipe?</a>
            </li>
            <li class="faq-item">
                <a href="#faq3" class="faq-link">How can I contact you?</a>
            </li>
            <!-- Add more FAQs as needed -->
        </ul>
    </div>
</section>

<!-- Sponsorship Section -->
<section id="sponsors" class="py-5 text-center">
    <div class="container">
        <h2 class="mb-4">Our Sponsors</h2>
        <div class="sponsor-logos">
            <a href="#" class="sponsor-logo">
                <img src="images/chane;l.png" alt="Sponsor 1" class="img-fluid">
            </a>
            <a href="#" class="sponsor-logo">
                <img src="images/Dior.png" alt="Sponsor 2" class="img-fluid">
            </a>
            <a href="#" class="sponsor-logo">
                <img src="images/versace.png" alt="Sponsor 3" class="img-fluid">
            </a>
        </div>
    </div>
</section>

 


<!-- JavaScript to hide the success message after 3 seconds -->
<script>
    window.onload = function() {
        var successMessage = document.getElementById('success-message');
        if (successMessage) {
            setTimeout(function() {
                successMessage.style.display = 'none';
            }, 3000); // Hide after 3 seconds
        }
    };
</script>


    <!-- Footer -->
    <?php include "./includes/footer.php" ?>
    <!-- Cookie Consent Popup -->
<?php 
if (!isset($_COOKIE['cookie_consent'])): ?>
    <div id="cookie-consent-popup" style="position: fixed; bottom: 0; width: 100%; background: #333; color: white; padding: 20px; text-align: center;">
        <p>This website uses cookies to enhance your experience. By continuing, you accept our use of cookies. 
        <a href="cookie_policy.php" style="color: #4CAF50; text-decoration: underline;">Learn more</a></p>
        <form method="POST">
            <button type="submit" name="accept_cookies" style="background: #4CAF50; color: white; padding: 10px 20px; border: none;">I Accept</button>
        </form>
    </div>
<?php endif; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>

        // JavaScript for AJAX Search
document.getElementById('searchBox').addEventListener('input', function () {
    let searchQuery = document.getElementById('searchBox').value;
    let searchResultsContainer = document.getElementById('searchResults');

    if (searchQuery.length >= 2) {  // Only send request if 2 or more characters are typed
        // Create a new AJAX request
        let xhr = new XMLHttpRequest();
        xhr.open('POST', 'search_recipes.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        // Send the search query to the server
        xhr.send('search=' + encodeURIComponent(searchQuery));
        
        // When the response is received, update the search results
        xhr.onload = function () {
            if (xhr.status == 200) {
                searchResultsContainer.innerHTML = xhr.responseText;
            }
        };
    } else {
        // Clear search results if less than 2 characters are entered
        searchResultsContainer.innerHTML = '';
    }
});
        /* Scroll-triggered Animations */
window.addEventListener("scroll", function () {
    const sections = document.querySelectorAll('.section');
    sections.forEach(section => {
        if (section.getBoundingClientRect().top < window.innerHeight / 1.2) {
            section.classList.add('visible');
        }
    });
});

        
  
    </script>

<script>
    const togglePassword = document.querySelector("#togglePassword");
    const password = document.querySelector("#password");

    togglePassword.addEventListener("click", function () {
        // Toggle the type attribute
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);

        // Toggle the eye icon
        this.classList.toggle("bi-eye");
        this.classList.toggle("bi-eye-slash");
    });
</script>


<!-- Register Eyes Toggle -->
<script>
    document.getElementById('togglePasswordRegister').addEventListener('click', function() {
    const passwordField = document.getElementById('passwordRegister');
    const icon = document.getElementById('togglePasswordRegister');
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    } else {
        passwordField.type = 'password';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    }
});

document.getElementById('toggleCPasswordRegister').addEventListener('click', function() {
    const cPasswordField = document.getElementById('cpasswordRegister');
    const icon = document.getElementById('toggleCPasswordRegister');
    if (cPasswordField.type === 'password') {
        cPasswordField.type = 'text';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    } else {
        cPasswordField.type = 'password';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    }
});

</script>
<script>
    window.onload = function() {
        var errorMessage = document.getElementById('error-message');
        if (errorMessage) {
            errorMessage.style.display = 'block'; // Show the error message
            setTimeout(function() {
                errorMessage.style.display = 'none'; // Hide the message after 1 second
            }, 1000);
        }
    };
</script>
</body>
</html>
