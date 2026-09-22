<?php
// Include necessary files (e.g., database connection, session start)
session_start();
include('classes/db.php'); // Include your DB connection file


// Check if the user is logged in
$is_logged_in = isset($_SESSION['uid']);
  

// Function to fetch user profile once
function getUserProfile($conn, $user_id) {
    $query = "SELECT u.First_name, u.Last_name, u.Profile_picture
              FROM users u
              WHERE u.User_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Fetch user profile if logged in
$user_profile = null;
if (isset($_SESSION['uid'])) {
    $user_profile = getUserProfile($conn, $_SESSION['uid']);
}

// Fetch cooking tips
function getCookingTips($conn) {
    $query = "SELECT ct.tip_id, ct.tip, ct.image_path, u.First_name, u.Last_name
              FROM cooking_tips ct
              JOIN users u ON ct.User_id = u.User_id
              ORDER BY ct.added_on DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->get_result();
}


// Fetch cooking experiences
function getCookingExperiences($conn) {
    $query = "SELECT ce.experience_id, ce.experience, u.First_name, u.Last_name, ce.added_on
              FROM cooking_experiences ce
              JOIN users u ON ce.User_id = u.User_id
              ORDER BY ce.added_on DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->get_result();
}

// Fetch cooking tips and experiences
$cooking_tips = getCookingTips($conn);
$cooking_experiences = getCookingExperiences($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Cookbook</title>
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
    <!-- Custom CSS -->
    <link rel="stylesheet" href="community.css">
</head>
<body>

<!-- Navigation Bar -->
<?php include "includes/nav.php" ?>

<!-- Header Section with Video -->
<div class="header-video">
    <video autoplay muted loop>
        <source src="videos/pasta.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="header-caption">
        <h1>Welcome to Food Fusion</h1>
    </div>
</div>




  <!-- Display User Info if logged in -->
<!-- Display User Info if logged in -->
<?php if ($user_profile): ?>
  <div class="user-info">
    <img src="uploads/profile_images/<?= $user_profile['Profile_picture'] ?>" alt="Profile Picture" class="profile-img" />
    <p class="username"><?= $user_profile['First_name'] ?> <?= $user_profile['Last_name'] ?> <i class="bi bi-person-circle"></i></p>
  </div>
<?php endif; ?>

<div class="container mt-5">
    <div class="row text-center">
        <!-- View Recipe List Card -->
        <div class="col-md-3 mb-4"> <!-- Adjusted for 4 cards in a row -->
            <div class="recipe-card">
                <img src="images/Recipes-Banner.jpg" class="card-img-top" alt="Recipe List">
                <div class="card-body">
                    <h4 class="card-title">View Recipe List</h4>
                    <p class="card-text">Browse through a variety of recipes.</p>
                    <a href="search.php" class="btn btn-woody">View Recipes</a>
                </div>
            </div>
        </div>

        <!-- Share Recipe Card (only for logged-in users) -->
        <div class="col-md-3 mb-4"> <!-- Adjusted for 4 cards in a row -->
            <div class="share-card">
                <img src="images/share.webp" class="card-img-top" alt="Share Recipe">
                <div class="card-body">
                    <h4 class="card-title">Share Your Recipe</h4>
                    <p class="card-text">Submit your own delicious recipes to the community.</p>
                    <?php if(isset($_SESSION['uid'])): ?>
                        <a href="users/recipe_add_card.php" class="btn btn-woody">Share Your Recipe</a>
                    <?php else: ?>
                        <button class="btn btn-woody" id="shareRecipeBtn">Share Your Recipe</button>
                        <div id="loginError" class="alert alert-danger mt-3">
                            Please log in to share your recipe.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>


<!-- Share Cooking Tips Card -->
<div class="col-md-3 mb-4">
    <div class="share-card">
        <img src="assets/images/cooking_tips.webp" class="card-img-top" alt="Share Cooking Tips">
        <div class="card-body">
            <h4 class="card-title">Share Cooking Tips</h4>
            <p class="card-text">Share your best cooking tips with the community.</p>
            <?php if(isset($_SESSION['uid'])): ?>
                <!-- Show button if user is logged in -->
                <button class="btn btn-woody" onclick="openModal('cookingTipsModal')">Share Cooking Tips</button>
            <?php else: ?>
                <!-- Show login message if user is not logged in -->
                <p class="text-danger mt-2">Please log in to share your cooking tips.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Share Cooking Experience Card -->
<div class="col-md-3 mb-4">
    <div class="share-card">
        <img src="assets/images/cooking_ex.avif" class="card-img-top" alt="Share Cooking Experience">
        <div class="card-body">
            <h4 class="card-title">Share Cooking Experience</h4>
            <p class="card-text">Tell us about your memorable cooking experiences.</p>
            <?php if(isset($_SESSION['uid'])): ?>
                <!-- Show button if user is logged in -->
                <button class="btn btn-woody" onclick="openModal('experienceModal')">Share Cooking Experience</button>
            <?php else: ?>
                <!-- Show login message if user is not logged in -->
                <p class="text-danger mt-2">Please log in to share your cooking experience.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modals -->
<div id="cookingTipsModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('cookingTipsModal')">&times;</span>
        <h2>Share Your Cooking Tips</h2>
        <form method="POST" action="users/submit_cooking_tips.php" enctype="multipart/form-data">
        <textarea name="cooking_tip" rows="4" placeholder="Share your cooking tip here..."></textarea>
        <input type="file" name="tip_image" accept="image/*">
        <button type="submit" class="btn">Submit Tip</button>
</form>

    </div>
</div>

<div id="experienceModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('experienceModal')">&times;</span>
        <h2>Share Your Cooking Experience</h2>
        <form method="POST" action="users/submit_experience.php">
    <textarea name="experience_text" rows="4" placeholder="Share your cooking experience here..."></textarea>
    <button type="submit" class="btn">Submit Experience</button>
</form>

    </div>
</div>



<script>
  document.getElementById('open-modal-btn').addEventListener('click', function() {
    // Check if the user is logged in (for example, by checking session or cookie)
    const isLoggedIn = false; // Replace with actual check, e.g., `sessionStorage.getItem('uid')` or `cookie` check
    
    if (!isLoggedIn) {
      // Display a message if the user is not logged in
      alert('You need to log in to share the recipe.');
      
      // Redirect the user to the login page
      window.location.href = 'users/login.php';
    } else {
      // If logged in, redirect to the recipe sharing page
      window.location.href = 'users/recipe_add_card.php';
    }
  });

  function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = "flex"; // Show modal
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = "none"; // Hide modal
    }
}

// Close modal when clicking outside the modal content
window.onclick = function (event) {
    const cookingModal = document.getElementById("cookingTipsModal");
    const experienceModal = document.getElementById("experienceModal");

    if (event.target === cookingModal) {
        closeModal("cookingTipsModal");
    }
    if (event.target === experienceModal) {
        closeModal("experienceModal");
    }
};

</script>




<!-- Include FontAwesome for reactor icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<!-- Display Cooking Tips -->
<div class="section cooking-tips-section">
    <h3 class="cooking-tips-title">Cooking Tips from Our Community <i class="fas fa-lightbulb"></i>:</h3>
    <?php if ($cooking_tips->num_rows > 0): ?>
        <div class="tips">
            <?php while ($row = $cooking_tips->fetch_assoc()): ?>
                <div class="tip-card">
                    <h4><?= $row['First_name'] ?> <?= $row['Last_name'] ?> says: <i class="fas fa-comments"></i></h4>
                    <p class="tip-text">
                        <span class="preview-text"><?= substr($row['tip'], 0, 100) ?>...</span>
                        <span class="full-text" style="display: none;"><?= $row['tip'] ?></span>
                        <span class="see-toggle" onclick="toggleTip(this)">See more</span>
                    </p>
                    <?php if ($row['image_path']): ?>
                        <img src="uploads/tip_images/<?= $row['image_path'] ?>" alt="Cooking Tip Image" class="tip-image">
                    <?php endif; ?>
                    <div class="reactors">
                        <button class="reactor" onclick="handleReactorClick('like', <?= $row['tip_id'] ?>)">
                            <i class="fas fa-thumbs-up"></i> Like
                        </button>
                        <button class="reactor" onclick="handleReactorClick('heart', <?= $row['tip_id'] ?>)">
                            <i class="fas fa-heart"></i> Heart
                        </button>
                        <button class="reactor" onclick="openCommentModal(<?= $row['tip_id'] ?>)">
                            <i class="fas fa-comment"></i> Comment
                        </button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>No cooking tips available.</p>
    <?php endif; ?>
</div>


<!-- Modal (hidden by default) -->
<div id="comment-modal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeCommentModal()">&times;</span>
        <h2>Leave a Comment</h2>
        <textarea id="comment-text" placeholder="Write a comment..."></textarea>
        <button onclick="submitComment()">Submit Comment</button>
        <div id="comments-list"></div> <!-- For showing comments -->
    </div>
</div>


<!-- Display Culinary Experiences -->
<div class="section culinary-experiences-section">
    <h3 class="cooking-tips-title">Culinary Experiences Shared by Our Community <i class="fas fa-user-alt"></i>:</h3>
    <?php if ($cooking_experiences->num_rows > 0): ?>
        <div class="tips">
            <?php while ($row = $cooking_experiences->fetch_assoc()): ?>
                <div class="tip-card">
                    <h4><?= htmlspecialchars($row['First_name']) ?> <?= htmlspecialchars($row['Last_name']) ?> shares: <i class="fas fa-share-alt"></i></h4>
                    <p class="tip-text">
                        <span class="preview-text"><?= substr($row['experience'], 0, 100) ?>...</span>
                        <span class="full-text" style="display: none;"><?= $row['experience'] ?></span>
                        <span class="see-toggle" onclick="toggleExperience(this)">See more</span>
                    </p>
                    <small>Added on: <?= $row['added_on'] ?> <i class="fas fa-calendar-alt"></i></small>
                    <div class="reactors">
                        <button class="reactor" onclick="handleReactorClick('like', <?= $row['experience_id'] ?>)">
                            <i class="fas fa-thumbs-up"></i> Like
                        </button>
                        <button class="reactor" onclick="handleReactorClick('heart', <?= $row['experience_id'] ?>)">
                            <i class="fas fa-heart"></i> Heart
                        </button>
                        <button class="reactor" onclick="openCommentModal(<?= $row['experience_id'] ?>)">
                            <i class="fas fa-comment"></i> Comment
                        </button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>No culinary experiences shared yet.</p>
    <?php endif; ?>
</div>

<!-- Latest Recipes -->
<section id="latest-recipes" class="featured-recipes">
<h3 class="recipes-section-title">Latest Recipes</h3>
<div class="recipe-cards-container">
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
      ?>
            <div class="single-recipe-card">
                <div class="recipe-card-content">
                    <img src='<?php echo $imagePath; ?>' alt='<?php echo $recipeTitle; ?>' class="recipe-image">
                    <div class="recipe-card-body">
                        <div class="user-details">
                            <a href='profile_details.php?uid=<?php echo htmlspecialchars($userId); ?>' class="user-profile-link">
                                <img src='<?php echo $profilePicture; ?>' alt='<?php echo $username; ?>' class="user-profile-pic">
                                <p><strong>Posted By:</strong> <?php echo $username; ?></p>
                            </a>
                        </div>
                        <h5 class="recipe-title"><?php echo $recipeTitle; ?></h5>
                        <div class="cuisine-details">
                            <p><strong>Cuisine:</strong> <i class="bi bi-globe"></i> <?php echo $cuisine; ?></p>
                        </div>
                        <p class="text-muted"><small>Posted on: <?php echo $createdAt; ?></small></p>

                        <a href='recipe_details.php?recipe_id=<?php echo $row['Recipe_id']; ?>' class='btn btn-outline-woody mt-3'>View Details</a>
                    </div>
                </div>
            </div>
      <?php
         }
      } else {
         echo "<p class='text-center'>No latest recipes found.</p>";
      }
      ?>
   </div>
</section>




<div id="featured-recipes">
   <h3 class="recipes-section-title">Featured Recipes</h3>
   <div class="recipe-cards-container">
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
         <div class="single-recipe-card">
            <div class="recipe-card-content">
                <img src='<?php echo $imagePath; ?>' alt='<?php echo $recipeTitle; ?>' class="recipe-image">
                <div class="recipe-card-body">
                    <div class="user-details">
                        <a href='profile_details.php?uid=<?php echo htmlspecialchars($userId); ?>' class="user-profile-link">
                            <img src='<?php echo $profilePicturePath; ?>' alt='<?php echo $username; ?>' class="user-profile-pic">
                            <p><strong>Posted By:</strong> <?php echo $username; ?></p>
                        </a>
                    </div>
                    <h5 class="recipe-title"><?php echo $recipeTitle; ?></h5>
                    <div class="cuisine-details">
                        <p><strong>Cuisine:</strong> <i class="bi bi-globe"></i> <?php echo $cuisine; ?></p>
                    </div>

                    <div class="rating-details">
                        <strong>Rating:</strong> <?php echo $averageRating; ?>
                        <span class="stars-rating">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $starRating) {
                                    echo "<i class='bi bi-star-fill text-warning'></i>";
                                } else {
                                    echo "<i class='bi bi-star'></i>";
                                }
                            }
                            ?>
                        </span>
                    </div>

                    <a href='recipe_details.php?recipe_id=<?php echo $row['Recipe_id']; ?>' class='btn btn-outline-woody mt-3'>View Details</a>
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
</div>

<!-- Community Modal -->
<div class="community-overlay" id="communityModal">
    <div class="community-box">
        <div class="community-header">
            <i class="bi bi-person-circle"></i> Welcome to the Community!
        </div>
        <div class="community-body">
            <p><i class="bi bi-emoji-smile"></i> Join us to unlock amazing features, connect with others, and share your experiences.</p>
            <p><strong>Log in now</strong> to start enjoying the full benefits!</p>
        </div>
        <div class="community-footer">
            <button id="btnLogin" class="community-btn btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
            <button id="btnRegister" class="community-btn btn-register">
                <i class="bi bi-person-add"></i> Register
            </button>
        </div>
        <div id="btnClose" class="community-footer">
            <button class="btn-close"><i class="bi bi-x-circle"></i> Close</button>
        </div>
    </div>
</div>



<script>
    document.addEventListener("DOMContentLoaded", function () {
    var isLoggedIn = <?php echo isset($is_logged_in) && $is_logged_in ? 'true' : 'false'; ?>;
    var communityModal = document.getElementById("communityModal");
    var btnLogin = document.getElementById("btnLogin");
    var btnRegister = document.getElementById("btnRegister");
    var btnClose = document.getElementById("btnClose");

    // Show the community modal only if the user is not logged in
    if (!isLoggedIn && communityModal) {
        communityModal.style.display = "flex";  // Flex to center the modal
        communityModal.classList.add("show");
    }

    // Button Click Actions
    if (btnLogin) {
        btnLogin.addEventListener("click", function () {
            communityModal.classList.remove("show");
            openLoginModal();
        });
    }

    if (btnRegister) {
        btnRegister.addEventListener("click", function () {
            communityModal.classList.remove("show");
            openRegisterModal();
        });
    }

    if (btnClose) {
        btnClose.addEventListener("click", function () {
            communityModal.classList.remove("show");
        });
    }

    // Function to trigger the login modal
    function openLoginModal() {
        console.log("Triggering Login Modal...");
        var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
    }

    // Function to trigger the register modal
    function openRegisterModal() {
        console.log("Triggering Register Modal...");
        var registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
        registerModal.show();
    }
});

</script>


<script>
    // Get modal and buttons
var modal = document.getElementById("share-modal");
var openBtn = document.getElementById("open-modal-btn");
var closeBtn = document.getElementById("close-btn");

// Open the modal when the button is clicked
openBtn.onclick = function() {
    modal.style.display = "block";
}

// Close the modal when the close button is clicked
closeBtn.onclick = function() {
    modal.style.display = "none";
}

// Close the modal when clicking anywhere outside the modal content
window.onclick = function(event) {
    if (event.target === modal) {
        modal.style.display = "none";
    }
}

</script>


    <?php include "./includes/footer.php" ?>

</body>
<!-- JavaScript to handle reactor click events -->
<!-- JavaScript to handle reactor click events and comment submission -->
<script>
function handleReactorClick(reaction, id) {
    const userId = <?php echo isset($_SESSION['uid']) ? $_SESSION['uid'] : 'null'; ?>;
    if (!userId) {
        alert("Please log in to react.");
        return;
    }

    fetch('reaction_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ reaction: reaction, id: id, user_id: userId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert("You reacted with a " + reaction + "!");
        } else {
            alert("Failed to save reaction.");
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error saving reaction. Please try again.");
    });
}

// Function to open the comment modal
function openCommentModal(itemId) {
    // Set the current item ID in the modal for reference
    document.getElementById('comment-text').setAttribute('data-item-id', itemId);

    // Show the modal
    document.getElementById('comment-modal').style.display = 'block';

    // Load the comments for the selected item
    loadComments(itemId);
}

// Function to close the comment modal
function closeCommentModal() {
    // Hide the modal
    document.getElementById('comment-modal').style.display = 'none';
}

// Function to submit the comment
function submitComment() {
    const itemId = document.getElementById('comment-text').getAttribute('data-item-id');
    const commentText = document.getElementById('comment-text').value;
    const userId = <?php echo isset($_SESSION['uid']) ? $_SESSION['uid'] : 'null'; ?>;

    if (!userId) {
        alert("Please log in to comment.");
        return;
    }

    if (commentText.trim() === '') {
        alert("Please enter a comment.");
        return;
    }

    // Send the comment to the server
    fetch('comment_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ comment_text: commentText, item_id: itemId, user_id: userId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Clear the comment field and reload the comments
            document.getElementById('comment-text').value = '';
            loadComments(itemId);
        } else {
            alert("Failed to submit comment.");
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error submitting comment. Please try again.");
    });
}

// Function to load comments for a specific item
function loadComments(itemId) {
    fetch('load_comments.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ item_id: itemId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const commentsDiv = document.getElementById('comments-list');
            commentsDiv.innerHTML = ''; // Clear existing comments
            
            data.comments.forEach(comment => {
                const commentElement = document.createElement('div');
                commentElement.classList.add('comment');
                
                // Create the user profile picture element
                const profilePic = document.createElement('img');
                profilePic.src = comment.profile_picture;
                profilePic.alt = `${comment.username}'s profile picture`;
                profilePic.classList.add('profile-pic'); // You can add custom CSS for styling
                
                // Add comment and profile picture to the comment element
                commentElement.innerHTML = `<p><strong>${comment.username}:</strong> ${comment.comment_text}</p>`;
                commentElement.prepend(profilePic); // Prepend profile picture before the comment text
                
                commentsDiv.appendChild(commentElement);
            });
        } else {
            alert("Failed to load comments.");
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error loading comments. Please try again.");
    });
}

// See more / see less function
function toggleTip(element) {
    let previewText = element.previousElementSibling.previousElementSibling;
    let fullText = element.previousElementSibling;

    if (fullText.style.display === "none") {
        fullText.style.display = "inline";
        previewText.style.display = "none";
        element.textContent = "See less";
    } else {
        fullText.style.display = "none";
        previewText.style.display = "inline";
        element.textContent = "See more";
    }
}

function toggleExperience(element) {
    let previewText = element.previousElementSibling.previousElementSibling;
    let fullText = element.previousElementSibling;

    if (fullText.style.display === "none") {
        fullText.style.display = "inline";
        previewText.style.display = "none";
        element.textContent = "See less";
    } else {
        fullText.style.display = "none";
        previewText.style.display = "inline";
        element.textContent = "See more";
    }
}
</script>
</html>