<?php
// Include your database connection
include('classes/db.php');

// Start the session
session_start();

// Check if the recipe_id is passed in the URL
if (isset($_GET['recipe_id'])) {
    $recipe_id = $_GET['recipe_id'];

    // Fetch recipe details from the recipes table
    $sql = "SELECT r.Recipe_id, r.Recipe_title, r.Recipe_Description, r.recipe_image, r.cooking_time, 
            r.prepare_time, c.Cuisine_name AS Cuisine_name, d.Difficulty_level AS Difficulty_level, 
            dy.Dietary_name AS Dietary_name, cat.category_name AS Category_name, r.Category_id, 
            u.First_name, u.Last_name
        FROM recipes r 
        JOIN cuisine c ON r.Cuisine_id = c.Cuisine_id
        JOIN dietary dy ON r.Dietary_id = dy.Dietary_id
        JOIN difficulty d ON r.Difficulty_id = d.Difficulty_id
        JOIN categories cat ON r.Category_id = cat.Category_id
        JOIN users u ON r.User_id = u.User_id  
        WHERE r.Recipe_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $recipe = $result->fetch_assoc();

    // Fetch related recipes (same category)
    $related_recipes_sql = "SELECT Recipe_id, Recipe_title, recipe_image
                            FROM recipes
                            WHERE Category_id = ? AND Recipe_id != ?
                            LIMIT 5"; // Limit to 5 related recipes
    $stmt = $conn->prepare($related_recipes_sql);
    $stmt->bind_param("ii", $recipe['Category_id'], $recipe_id);
    $stmt->execute();
    $related_recipes_result = $stmt->get_result();
    $related_recipes = [];
    while ($row = $related_recipes_result->fetch_assoc()) {
        $related_recipes[] = $row;
    }

    // Fetch the average rating from the recipe_ratings table
    $rating_sql = "SELECT AVG(rating) AS avg_rating FROM recipe_ratings WHERE Recipe_id = ?";
    $stmt = $conn->prepare($rating_sql);
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $rating_result = $stmt->get_result();
    $rating_data = $rating_result->fetch_assoc();
    $avg_rating = $rating_data['avg_rating'] ? round($rating_data['avg_rating'], 1) : "No ratings yet";

    // Fetch ingredients for the recipe
    $ingredients_sql = "SELECT i.IngredientName
                        FROM ingredient i
                        WHERE i.Recipe_id = ?";
    $stmt = $conn->prepare($ingredients_sql);
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $ingredients_result = $stmt->get_result();
    $ingredients = [];
    while ($ingredient = $ingredients_result->fetch_assoc()) {
        $ingredients[] = $ingredient['IngredientName'];
    }

    // Fetch instructions for the recipe
    $instructions_sql = "SELECT instruction_text, instruction_image
                         FROM instructions
                         WHERE Recipe_id = ?";
    $stmt = $conn->prepare($instructions_sql);
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $instructions_result = $stmt->get_result();
    $instructions = [];
    while ($instruction = $instructions_result->fetch_assoc()) {
        $instructions[] = $instruction;
    }

    // Fetch additional recipe details (Cook time, Prepare time, Yields)
    $additional_sql = "SELECT cooking_time, prepare_time, yields FROM recipes WHERE Recipe_id = ?";
    $stmt = $conn->prepare($additional_sql);
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $additional_result = $stmt->get_result();
    $additional_details = $additional_result->fetch_assoc();

    if ($additional_details) {
        $cook_time = $additional_details['cooking_time'];
        $prepare_time = $additional_details['prepare_time'];
        $yields = htmlspecialchars($additional_details['yields']);

        // Convert minutes to hours and minutes
        function formatTime($minutes) {
            $hours = floor($minutes / 60);
            $mins = $minutes % 60;
            return ($hours > 0 ? $hours . " hr" : "") . ($mins > 0 ? " " . $mins . " min" : "");
        }

        $formatted_cook_time = formatTime($cook_time);
        $formatted_prepare_time = formatTime($prepare_time);
    } else {
        echo "Additional recipe details not found!";
        exit;
    }
} else {
    echo "Recipe not found!";
    exit();
}

$sql_ratings = "SELECT r.Rating_id, r.Recipe_id, r.User_id, r.rating, r.comment, r.created_at, r.guest_id,
                       IFNULL(u.First_name, 'Guest') AS User_name,
                       IFNULL(u.Last_name, '') AS User_last_name,
                       IFNULL(u.Profile_picture, 'default-avatar.jpg') AS Profile_picture
                FROM recipe_ratings r
                LEFT JOIN users u ON r.User_id = u.User_id
                WHERE r.Recipe_id = ? 
                ORDER BY r.created_at DESC";
$stmt_ratings = $conn->prepare($sql_ratings);
$stmt_ratings->bind_param("i", $recipe_id);
$stmt_ratings->execute();
$ratings_result = $stmt_ratings->get_result();

// For share
// Check if user is logged in by checking if `uid` is set
$isLoggedIn = isset($_SESSION['uid']);


// Check for rating submission message in the session
if (isset($_SESSION['rating_message'])) {
    $rating_message = $_SESSION['rating_message'];
    $alert_type = strpos($rating_message, 'successfully') !== false ? 'success' : 'warning'; // Determine alert type
    echo "
    <div class='container mt-4'>
        <div class='alert alert-$alert_type alert-dismissible fade show text-center' role='alert' style='font-size: 1.2rem; font-weight: bold;'>
            $rating_message
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>
    </div>";
    unset($_SESSION['rating_message']); // Clear the message after displaying
}

// Close the database connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <link rel="stylesheet" href="./assets/css/recipe_detail.css">
</head>
<body>

<?php
// Display success message if the query parameter is present
if (isset($_GET['success']) && $_GET['success'] == 'true') {
    echo '<div class="alert alert-success text-center mt-4" role="alert">
            Thank you for your rating and comment!
          </div>';
}
?>
<?php
// Check if there is an error message passed in the URL
if (isset($_GET['error_message'])) {
    $error_message = $_GET['error_message']; // Get the error message from URL
    echo "<div class='alert alert-danger'>$error_message</div>"; // Display the error message
}
?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if there is a favorite message in the session
if (isset($_SESSION['favorite_message'])) {
    $favorite_message = $_SESSION['favorite_message'];
    $alert_type = strpos($favorite_message, 'successfully') !== false ? 'success' : 'warning'; // Determine alert type
    echo "
    <div class='container mt-4'>
        <div class='alert alert-$alert_type alert-dismissible fade show text-center' role='alert' style='font-size: 1.2rem; font-weight: bold;'>
            $favorite_message
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>
    </div>";
    unset($_SESSION['favorite_message']); // Clear the message after displaying
}
?>

<!-- Navigation Bar -->
<?php include "includes/nav.php" ?>

<!-- Recipe Details Section -->
<section id="recipe-details" class="py-5" style="background: linear-gradient(135deg,rgb(255, 255, 255),rgb(247, 235, 235)); border-radius: 15px;">
    <div class="container">
        <!-- Recipe Title and Image -->
        <div class="row mb-5 align-items-center">
            <div class="col-md-4">
                <!-- Recipe Image -->
                <img src="assets/upload_recipe/<?php echo htmlspecialchars($recipe['recipe_image']); ?>" class="img-fluid rounded shadow-lg recipe-image" alt="Recipe Image" style="border-radius: 15px;">
            </div>
            <div class="col-md-8">
                <h2 class="recipe-title" style="font-family: 'Poppins', sans-serif; color: #d66d90;">
                    <?php echo htmlspecialchars($recipe['Recipe_title']); ?>
                </h2>

                <!-- Recipe Info Section -->
                <p class="recipe-info mt-4 d-flex flex-wrap gap-3">
                    <span class="badge d-flex align-items-center px-3 py-2" style="background-color: #fbe7eb; color: #d66d90; border-radius: 20px;">
                    <i class="bi bi-flag"></i> Cuisine: <?php echo htmlspecialchars($recipe['Cuisine_name']); ?>
                    </span>
                    <span class="badge d-flex align-items-center px-3 py-2" style="background-color: #f0f7e8; color: #8abd58; border-radius: 20px;">
                    <i class="bi bi-sliders2-vertical"></i> Difficulty: <?php echo htmlspecialchars($recipe['Difficulty_level']); ?>
                    </span>
                    <span class="badge d-flex align-items-center px-3 py-2" style="background-color: #e8f1fa; color: #589cb8; border-radius: 20px;">
                        <i class="bi bi-heart"></i> Dietary: <?php echo htmlspecialchars($recipe['Dietary_name']); ?>
                    </span>
                    <span class="badge d-flex align-items-center px-3 py-2" style="background-color: #fde9e1; color: #d6956d; border-radius: 20px;">
                        <i class="bi bi-tags"></i> Category: <?php echo htmlspecialchars($recipe['Category_name']); ?>
                    </span>
                </p>

                <!-- Display Cook Time, Prepare Time, and Rating -->
                <div class="recipe-meta mt-4" style="font-size: 1.1rem;">
                    <p>
                        <i class="bi bi-clock text-muted"></i>
                        <strong>Cook Time:</strong> <?php echo intval($recipe['cooking_time'] / 60) . " hours " . ($recipe['cooking_time'] % 60) . " minutes"; ?>
                    </p>
                    <p>
                        <i class="bi bi-clock-history text-muted"></i>
                        <strong>Prepare Time:</strong> <?php echo intval($recipe['prepare_time'] / 60) . " hours " . ($recipe['prepare_time'] % 60) . " minutes"; ?>
                    </p>
                    <p>
                        <i class="bi bi-star-fill text-warning"></i>
                        <strong>Rating:</strong> <?php echo $avg_rating; ?>
                    </p>
                </div>

                <!-- Posted By Section -->
                <p class="mt-4">
                    <i class="bi bi-person-circle text-muted"></i>
                    <strong>Posted By:</strong> <?php echo htmlspecialchars($recipe['First_name']) . " " . htmlspecialchars($recipe['Last_name']); ?>
                </p>

                <!-- Recipe Description -->
                <p class="recipe-description mt-4" style="font-family: 'Roboto', sans-serif; color: #666;">
                    <?php echo htmlspecialchars($recipe['Recipe_Description']); ?>
                </p>

                <!-- Action Buttons -->
                <div class="container mt-5">
                    <div class="d-flex justify-content-center align-items-center gap-3">
                        <form method="POST" action="./includes/add_favorite.php">
                            <input type="hidden" name="recipe_id" value="<?php echo $recipe_id; ?>">
                            <button type="submit" class="btn btn-outline-success btn-sm" style="border-radius: 30px; padding: 0.5rem 1.5rem;">
                                <i class="bi bi-bookmark-fill"></i> Favorite
                            </button>
                        </form>
                        <button class="btn btn-outline-primary btn-sm shadow-sm border-0 rounded-pill" 
                                onclick="viewNutrition(<?= $recipe_id ?>)" 
                                style="padding: 0.5rem 1.5rem;">
                            View Nutrition
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>




   

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.classList.add('fade'); // Add fade-out effect
                setTimeout(() => alert.remove(), 500); // Remove element completely after fade
            }, 5000); // Show for 5 seconds
        }
    });
</script>






            </div>
<script>
    // Function to open the nutrition popup
    function viewNutrition(recipeId) {
        if (recipeId) {
            const url = `nutrition.php?recipe_id=${recipeId}`;
            window.open(url, "NutritionWindow", "width=600,height=400,resizable=yes,scrollbars=yes");
        } else {
            alert("Recipe ID is not available.");
        }
    }
</script>
       <!-- Recipe Page Layout -->
<div class="container recipe-page">
    <div class="row">
        <!-- Main Recipe Content -->
        <div class="col-md-8">
            <!-- Recipe Header -->
            <div class="recipe-header mb-5">
                <h1 class="recipe-title">Recipe Title</h1>
                <p class="recipe-description text-muted">A brief description of the recipe.</p>
            </div>
            
        <!-- Ingredients Section -->
<div class="ingredients-section mb-5">
    <div class="d-flex align-items-center mb-3">
        <i class="bi bi-list-ul me-2 text-secondary" style="font-size: 1.8rem;"></i>
        <h3 class="section-title">Ingredients</h3>
    </div>
    <ul>
        <?php foreach ($ingredients as $ingredient): ?>
            <li class="d-flex align-items-center ingredient-item">
                <i class="bi bi-check-circle-fill text-success me-2"></i>
                <span><?php echo htmlspecialchars($ingredient); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<!-- Instructions Section -->
<div class="instructions-section">
    <div class="d-flex align-items-center mb-3">
        <i class="bi bi-book-half me-2 text-secondary" style="font-size: 1.8rem;"></i>
        <h3 class="section-title">Instructions</h3>
    </div>
    <div class="instructions-details-container">
        <?php foreach ($instructions as $index => $instruction): ?>
            <div class="instruction-step row mb-5 align-items-center">
                <!-- Instruction Image -->
                <?php if (!empty($instruction['instruction_image'])): ?>
                    <div class="col-md-4 text-center">
                        <img src="/upload_instructions/<?php echo htmlspecialchars($instruction['instruction_image']); ?>" 
                             alt="Step <?php echo $index + 1; ?>" 
                             class="img-fluid rounded shadow-sm" style="width: 100%; max-height: 200px; object-fit: cover;">
                    </div>
                <?php endif; ?>
                <!-- Instruction Text -->
                <div class="col-md-8">
                    <h5 class="step-title text-primary">Step <?php echo $index + 1; ?></h5>
                    <p class="instruction-description text-muted">
                        <?php echo htmlspecialchars($instruction['instruction_text']); ?>
                    </p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Related Recipes Section -->
<!-- Sticky Bar with Related Recipes -->
<div class="col-md-12">
    <div class="related-recipes">
        <h4>Related Recipes</h4>
        <div class="related-recipes-list">
            <?php foreach ($related_recipes as $related): ?>
                <div class="card">
                    <div class="card-image">
                        <img src="assets/upload_recipe/<?php echo $related['recipe_image']; ?>" alt="<?php echo htmlspecialchars($related['Recipe_title']); ?>" />
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($related['Recipe_title']); ?></h5>
                        <a href="recipe_details.php?recipe_id=<?php echo $related['Recipe_id']; ?>" class="btn btn-primary">View Recipe</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>



    




<!-- Share Recipe Modal -->
<div class="modal fade" id="shareRecipeModal" tabindex="-1" aria-labelledby="shareRecipeModalLabel" aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="shareRecipeModalLabel">Share Your Recipe</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-4">Share this recipe with your friends via the following platforms:</p>
                <!-- Share on Facebook -->
                <a href="https://www.facebook.com/sharer/sharer.php?u=http://yourwebsite.com" target="_blank" class="btn btn-facebook w-100 mb-3 py-3">
                    <i class="bi bi-facebook"></i> Share on Facebook
                </a>
                <!-- Share on Twitter -->
                <a href="https://twitter.com/intent/tweet?url=http://yourwebsite.com" target="_blank" class="btn btn-twitter w-100 mb-3 py-3">
                    <i class="bi bi-twitter"></i> Share on Twitter
                </a>
                <!-- Share via Email -->
                <a href="mailto:?subject=Check out this recipe!&body=http://yourwebsite.com" class="btn btn-email w-100 mb-3 py-3">
                    <i class="bi bi-envelope-check-fill"></i> Share via Email
                </a>
            </div>
        </div>
    </div>
</div>

<script>
// Check if the modal should be shown (only trigger it based on user action or conditions)
<?php if ($isLoggedIn && isset($_SESSION['show_share_modal']) && $_SESSION['show_share_modal']): ?>
    var myModal = new bootstrap.Modal(document.getElementById('shareRecipeModal'));
    myModal.show();
    <?php unset($_SESSION['show_share_modal']); // Reset the flag after showing the modal ?>
<?php endif; ?>

// Share Recipe Function
function shareRecipe(recipeId) {
    const recipeUrl = 'http://yourwebsite.com/recipe_details.php?recipe_id=' + recipeId;
    const subject = 'Check out this amazing recipe!';
    const body = 'I found this great recipe and thought you might like it: ' + recipeUrl;

    window.location.href = `mailto:?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
}
</script>



        </div>
    </div>
</div>


<div class="container mt-4 text-center">
    <!-- Wrapper for rating and share buttons -->
    <div class="recipe-actions d-flex justify-content-center align-items-center">
        <!-- Rating Button -->
        <button class="btn btn-outline-danger btn-lg rate-button" data-bs-toggle="modal" data-bs-target="#ratingModal" aria-label="Rate this Recipe">
            <i class="bi bi-emoji-laughing-fill"></i> Rate this Recipe
        </button>

        <!-- Share Recipe Button (Logged-in only) -->
        <?php if ($isLoggedIn): ?>
    <button class="btn-share-recipe" data-bs-toggle="modal" data-bs-target="#shareRecipeModal">
        <i class="bi bi-reply"></i> Share This Recipe
    </button>
<?php else: ?>
    <div class="alert alert-danger" role="alert">
        You must be logged in to share a recipe.
    </div>
<?php endif; ?>

    </div>
</div>


<!-- Bootstrap Modal for Rating Form -->
<div class="modal fade" id="ratingModal" tabindex="-1" aria-labelledby="ratingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-primary" id="ratingModalLabel">Rate this Recipe</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Success Message -->
                <?php if (isset($success) && $success === true): ?>
                    <div class="alert alert-success" role="alert">
                        Thank you for your rating and comment!
                    </div>
                <?php endif; ?>

                <!-- Rating Form -->
                <form action="recipe_rating.php?recipe_id=<?= $recipe_id; ?>" method="POST" id="ratingFormSubmit">
                    <div class="form-group mb-3">
                        <label for="rating" class="form-label fw-bold">Rating (1 to 5):</label>
                        <input type="number" name="rating" id="rating" 
                               class="form-control rating-input" min="1" max="5" step="0.1" 
                               placeholder="Enter a rating between 1 and 5">
                    </div>

                    <div class="form-group mb-4">
                        <label for="comment" class="form-label fw-bold">Your Comment:</label>
                        <textarea name="comment" id="comment" 
                                  class="form-control comment-input" rows="4" 
                                  placeholder="Leave a comment about this recipe..."></textarea>
                    </div>

                    <input type="hidden" name="recipe_id" value="<?= htmlspecialchars($recipe_id); ?>">

                    <div class="text-center">
                        <button type="submit" class="btn btn-danger btn-lg submit-button">
                            Submit Rating
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Dynamic Display -->
<script>
    document.getElementById('rateButton').addEventListener('click', function () {
        const ratingForm = document.getElementById('ratingForm');
        if (ratingForm.style.display === 'none' || ratingForm.style.display === '') {
            ratingForm.style.display = 'block';
        } else {
            ratingForm.style.display = 'none';
        }
    });
</script>






<!-- Comments Section -->
<section id="comments" class="py-5">
    <div class="container">
        <h3 class="mb-4">Comments</h3>
        
        <!-- Sorting Dropdown -->
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <label for="sort-comments" class="form-label">Sort By:</label>
            <select id="sort-comments" class="form-select" onchange="sortComments()">
                <option value="newest">Newest First</option>
                <option value="oldest">Oldest First</option>
                <option value="highest">Highest Rating</option>
                <option value="lowest">Lowest Rating</option>
            </select>
        </div>
        
        <!-- Display Comments -->
        <?php if ($ratings_result->num_rows > 0): ?>
            <div id="comments-container">
                <?php
                $comments = [];
                while ($rating = $ratings_result->fetch_assoc()) {
                    $comments[] = $rating;
                }
                ?>
                
                <!-- Display First 5 Comments -->
                <div id="comment-list">
                    <?php for ($i = 0; $i < min(5, count($comments)); $i++): ?>
                        <div class="rating-item border-bottom pb-3 mb-3">
                            <div class="d-flex align-items-center">
                                <!-- Avatar -->
                                <div class="rating-avatar me-3">
                                    <?php if (!empty($comments[$i]['User_id'])): ?>
                                        <a href="profile_details.php?uid=<?= htmlspecialchars($comments[$i]['User_id']); ?>">
                                            <img src="uploads/profile_images/<?= !empty($comments[$i]['Profile_picture']) ? htmlspecialchars($comments[$i]['Profile_picture']) : 'default-avatar.jpg'; ?>" 
                                                 alt="User Avatar" class="rounded-circle" width="50" height="50">
                                        </a>
                                    <?php else: ?>
                                        <img src="uploads/profile_images/user_avatar.png" 
                                             alt="Guest Avatar" class="rounded-circle" width="50" height="50">
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <strong>
                                        <?= !empty($comments[$i]['User_name']) ? htmlspecialchars($comments[$i]['User_name'] . ' ' . $comments[$i]['User_last_name']) : 'Guest'; ?>
                                    </strong>
                                    <small class="text-muted ms-2"><?= date('F d, Y h:i A', strtotime($comments[$i]['created_at'])); ?></small>
                                </div>
                            </div>
                            <div class="rating d-flex align-items-center">
                                <span class="me-2">Rating:</span>
                                <?php 
                                $rating_value = (int) $comments[$i]['rating'];
                                for ($j = 1; $j <= 5; $j++) {
                                    echo '<i class="bi bi-star' . ($j <= $rating_value ? '-fill' : '') . ' text-warning"></i>';
                                }
                                ?>
                                <span class="ms-2"><?= htmlspecialchars($comments[$i]['rating']); ?>/5</span>
                            </div>
                            <p class="mt-3"><?= htmlspecialchars($comments[$i]['comment']); ?></p>
                        </div>
                    <?php endfor; ?>
                </div>

                <!-- See More / See Less Button -->
                <button id="see-more-btn" class="btn btn-outline-primary see-more-btn" onclick="loadMoreComments()">See More</button>
            </div>
        <?php else: ?>
            <p class="text-muted">No ratings yet. Be the first to share your thoughts!</p>
        <?php endif; ?>
    </div>
</section>


<script>
    let currentCommentIndex = 5; // Starting point for showing comments
    const totalComments = <?= count($comments); ?>; // Total number of comments
    const commentsContainer = document.getElementById('comment-list');
    const seeMoreButton = document.getElementById('see-more-btn');
    let allComments = <?= json_encode($comments); ?>; // Get all comments from PHP

    // Sort Comments based on selected criteria
    function sortComments() {
        const sortValue = document.getElementById('sort-comments').value;

        // Sorting based on the selected criteria
        if (sortValue === 'newest') {
            allComments.sort((a, b) => new Date(b.created_at) - new Date(a.created_at)); // Sort by newest
        } else if (sortValue === 'oldest') {
            allComments.sort((a, b) => new Date(a.created_at) - new Date(b.created_at)); // Sort by oldest
        } else if (sortValue === 'highest') {
            allComments.sort((a, b) => b.rating - a.rating); // Sort by highest rating
        } else if (sortValue === 'lowest') {
            allComments.sort((a, b) => a.rating - b.rating); // Sort by lowest rating
        }

        // After sorting, reset the comments view
        currentCommentIndex = 5; // Reset the comment index to show only the first 5
        renderComments();
    }

    // Render comments
    function renderComments() {
        commentsContainer.innerHTML = ''; // Clear the existing comments
        const commentsToShow = allComments.slice(0, currentCommentIndex); // Show only the first 5 or more
        commentsToShow.forEach((comment, i) => {
            const commentHtml = `
                <div class="rating-item border-bottom pb-3 mb-3">
                    <div class="d-flex align-items-center">
                        <div class="rating-avatar me-3">
                            ${comment.User_id ? `<a href="profile_details.php?uid=${comment.User_id}"><img src="uploads/profile_images/${comment.Profile_picture || 'default-avatar.jpg'}" alt="User Avatar" class="rounded-circle" width="50" height="50"></a>` : `<img src="uploads/profile_images/user_avatar.png" alt="Guest Avatar" class="rounded-circle" width="50" height="50">`}
                        </div>
                        <div>
                            <strong>${comment.User_name ? comment.User_name + ' ' + comment.User_last_name : 'Guest'}</strong>
                            <small class="text-muted ms-2">${new Date(comment.created_at).toLocaleString()}</small>
                        </div>
                    </div>
                    <div class="rating d-flex align-items-center">
                        <span class="me-2">Rating:</span>
                        ${[...Array(5)].map((_, j) => `<i class="bi bi-star${j < comment.rating ? '-fill' : ''} text-warning"></i>`).join('')}
                        <span class="ms-2">${comment.rating}/5</span>
                    </div>
                    <p class="mt-3">${comment.comment}</p>
                </div>
            `;
            commentsContainer.innerHTML += commentHtml;
        });

        // Update "See More" or "See Less" button visibility
        if (currentCommentIndex >= allComments.length) {
            seeMoreButton.style.display = 'none';
        } else {
            seeMoreButton.style.display = 'inline-block';
            seeMoreButton.innerText = 'See More';
            seeMoreButton.setAttribute('onclick', 'loadMoreComments()');
        }
    }

    // Load More Comments
    function loadMoreComments() {
        currentCommentIndex += 5;
        renderComments();
    }

    // Initialize the view with first 5 comments
    renderComments();
</script>





</body>
    <!-- JavaScript to Toggle the Form -->
     <script>
    document.getElementById('rateButton').addEventListener('click', function(e) {
        e.preventDefault();
        const form = document.getElementById('ratingForm');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
        this.scrollIntoView({ behavior: 'smooth' });
    });

  
    window.addEventListener('DOMContentLoaded', (event) => {
        const ratingForm = document.getElementById('ratingForm');
        ratingForm.classList.add('fade-in');
    });
</script>
</html>
