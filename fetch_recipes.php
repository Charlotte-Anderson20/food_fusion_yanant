<?php
// Include the database connection file
include_once('classes/db.php');

// Fetch recipes from the community_cookbook table
$query = "
    SELECT cc.Recipe_id, cc.Recipe_Title, cc.Recipe_Description, cc.recipe_image, 
           c.Cuisine_name, ca.Category_name, u.First_name, u.Last_name
    FROM community_cookbook cc
    JOIN cuisine c ON cc.Cuisine_id = c.Cuisine_id
    JOIN categories ca ON cc.Category_id = ca.Category_id
    JOIN users u ON cc.User_id = u.User_id
";
$result = $conn->query($query);

// Check if any recipes are found
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Store data from the query result
        $recipe_id = $row['Recipe_id'];
        $recipe_title = $row['Recipe_Title'];
        $cuisine_name = $row['Cuisine_name'];
        $category_name = $row['Category_name'];
        $user_name = $row['First_name'] . ' ' . $row['Last_name'];
        $recipe_image = $row['recipe_image'];

        // Check if the user has liked the recipe (if logged in)
        $liked = false;
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $like_query = "SELECT * FROM recipe_likes WHERE user_id = '$user_id' AND recipe_id = '$recipe_id'";
            $like_result = $conn->query($like_query);
            $liked = $like_result->num_rows > 0;
        }

        // Check if the user has saved the recipe (if logged in)
        $saved = false;
        if (isset($_SESSION['user_id'])) {
            $saved_query = "SELECT * FROM favorites WHERE user_id = '$user_id' AND recipe_id = '$recipe_id'";
            $saved_result = $conn->query($saved_query);
            $saved = $saved_result->num_rows > 0;
        }

// Create recipe card HTML with interactions
// Create recipe card HTML with interactions
echo "
    <div class='custom-recipe-card'>
        <img src='$recipe_image' alt='$recipe_title' class='custom-recipe-image'>
        <div class='custom-recipe-content'>
            <h3 class='custom-recipe-title'>$recipe_title</h3>
            <p class='custom-recipe-cuisine'>$cuisine_name</p>
            <p class='custom-recipe-category'>$category_name</p>
            <p class='custom-recipe-user'>Shared by: $user_name</p>

            <!-- Like Button -->
            <button class='custom-like-btn' data-recipe-id='$recipe_id' " . ($liked ? "disabled" : "") . "><i class='fas fa-thumbs-up'></i></button>

            <!-- Heart Button -->
            <button class='custom-heart-btn' data-recipe-id='$recipe_id'><i class='fa-regular fa-heart'></i></button>

            <!-- Comment Button (to open comments in a popup) -->
            <button class='custom-comment-btn' onclick='openCommentModal($recipe_id)'><i class='fas fa-comments'></i></button>

             <a href='recipe_details.php?recipe_id=<?php echo $recipe[Recipe_id]; ?> class='btn btn-outline-pink mt-3'>
                            <i class='bi bi-eye-fill'></i> View Details
                        </a>

            <!-- Comment Modal (hidden by default) -->
            <div id='comment-modal-$recipe_id' class='custom-comment-modal'>
                <div class='custom-comment-modal-content'>
                    <span class='close' onclick='closeCommentModal($recipe_id)'>&times;</span>
                    <div class='custom-comments-section' id='comments-section-$recipe_id'>";

                        // Fetch existing comments for the recipe
                        $comments_query = "
                        SELECT c.Comment_text, u.First_name, u.Last_name 
                        FROM re_comments c 
                        JOIN users u ON c.User_id = u.User_id 
                        WHERE c.Recipe_id = '$recipe_id'
                        ";

                        $comments_result = $conn->query($comments_query);
                            
                        while ($comment = $comments_result->fetch_assoc()) {
                            echo "
                                <div class='custom-comment'>
                                    <p><strong>{$comment['First_name']} {$comment['Last_name']}:</strong> {$comment['Comment_text']}</p>
                                </div>
                            ";
                        }
                    echo "</div>
                </div>
            </div>
        </div>
    </div>";

    // JavaScript to handle opening and closing the comment modal
    echo "
    <script>
        function openCommentModal(recipeId) {
            document.getElementById('comment-modal-' + recipeId).style.display = 'block';
        }

        function closeCommentModal(recipeId) {
            document.getElementById('comment-modal-' + recipeId).style.display = 'none';
        }
    </script>";
}
}
?>



<style>
    /* General Styling */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f4f4;
    color: #333;
    margin: 0;
    padding: 0;
}

/* Recipe Card (Small Version) */
.custom-recipe-card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 15px;
    margin-bottom: 15px;
    max-width: 300px; /* Small size */
    transition: transform 0.3s ease-in-out;
    overflow: hidden;
}

.custom-recipe-card:hover {
    transform: translateY(-5px);
}

/* Image */
.custom-recipe-image {
    width: 100%;
    height: 180px;  /* Reduced height */
    object-fit: cover;  /* Maintain aspect ratio and cover the area */
    border-radius: 8px;
    transition: transform 0.3s ease;
}

.custom-recipe-image:hover {
    transform: scale(1.05);
}

/* Recipe Content */
.custom-recipe-content {
    padding-top: 10px;
}

.custom-recipe-title {
    font-size: 18px;
    font-family: 'Georgia', serif;
    color: #6f4e37; /* Calm woody color */
    margin-bottom: 10px;
}

.custom-recipe-cuisine,
.custom-recipe-category,
.custom-recipe-user {
    font-size: 14px;
    color: #6f4e37;
}

/* Buttons */
.custom-like-btn,
.custom-heart-btn,
.custom-comment-btn {
    background-color:rgb(194, 235, 175);
    color: white;
    border: none;
    border-radius: 20px;
    padding: 8px 16px;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.3s ease;
    margin: 5px 0;
}

.custom-like-btn:hover,
.custom-heart-btn:hover,
.custom-comment-btn:hover {
    background-color: rgb(194, 235, 175);
    transform: scale(1.05);
}

.custom-like-btn:disabled
 {
    background-color: #c1c1c1;
    cursor: not-allowed;
}

/* Comment Popup */
.custom-comment-popup {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: white;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    border-radius: 10px;
    width: 90%;
    max-width: 500px;
    z-index: 1000;
}

.custom-comment-popup-content {
    max-height: 400px;
    overflow-y: auto;
}

/* Comments Section */
.custom-comments-section {
    margin-top: 10px;
}

.custom-comment {
    padding: 8px;
    background-color: #f9f9f9;
    border-left: 5px solid #6f4e37;
    margin-bottom: 10px;
    border-radius: 8px;
}

/* Close Button */
.close-popup {
    background-color: #e74c3c;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
    margin-top: 10px;
}

.close-popup:hover {
    background-color: #c0392b;
}

/* Comment Form */
.custom-comments-section form {
    margin-top: 15px;
}

.custom-comments-section textarea {
    width: 100%;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
    margin-bottom: 10px;
}

.custom-comments-section button {
    background-color: #6f4e37;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

.custom-comments-section button:hover {
    background-color: #5a3e27;
}



</style>