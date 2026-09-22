<?php
// Include your database connection
include('classes/db.php');

// Start the session
session_start();

// Function to fetch recipes by category
function fetchRecipesByCategories($categories) {
    global $conn;

    // Prepare placeholders for the number of categories
    $placeholders = implode(',', array_fill(0, count($categories), '?'));
    $query = "
        SELECT r.Recipe_id, r.Recipe_title, r.Recipe_Description, r.recipe_image, c.Category_name 
        FROM recipes r
        INNER JOIN categories c ON r.Category_id = c.Category_id
        WHERE c.Category_name IN ($placeholders)";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters dynamically
    $types = str_repeat('s', count($categories)); // 's' for each category name (string)
    $stmt->bind_param($types, ...$categories);
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }

    return $stmt->get_result();
}

// Set the categories to fetch recipes for
$categories = ['Breakfast'];

// Fetch recipes for the specified categories
$recipes = fetchRecipesByCategories($categories);

// Group recipes by category
$recipes_by_category = [];
while ($recipe = $recipes->fetch_assoc()) {
    $recipes_by_category[$recipe['Category_name']][] = $recipe;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipes by Category</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



    <!-- Custom CSS -->
    <style>
        /* General Body and Navbar Style */
body {
    font-family: 'Poppins', sans-serif; /* Clean, modern font for body */
    background-color: #FAF9F6; /* Soft off-white background for the page */
    margin: 0;
    padding: 0;
}

/* Header Video Styling */
.header-video {
position: relative;
overflow: hidden;
}

.header-video video {
width: 100%;
height: 100vh; /* Full screen height */
object-fit: cover;
filter: brightness(100%) contrast(110%) saturate(120%); /* Maintain natural brightness, enhance contrast and saturation */
}

.header-caption {
position: absolute;
top: 50%;
left: 50%;
transform: translate(-50%, -50%);
color: #fff !important;
text-align: center;
padding: 20px 30px; /* Increase padding for better spacing */
max-width: 80%; /* Slightly reduce the max-width to improve balance */
background: rgba(0, 0, 0, 0.3); /* Light semi-transparent background for readability */
border-radius: 10px; /* Rounded corners for a modern look */
z-index: 1; /* Ensure the caption stays above the video */
}

.header-caption h1 {
font-size: 4.5rem; /* Larger font size for prominence */
font-weight: 700; /* Keep font weight bold but not too heavy */
letter-spacing: 2px; /* Increased letter spacing for legibility */
text-transform: uppercase;
line-height: 1.2; /* Adjust line height for clarity */
}

@media (max-width: 1024px) {
.header-caption h1 {
font-size: 3.5rem; /* Adjust font size for medium screens */
}
}

@media (max-width: 768px) {
.header-caption h1 {
font-size: 2.8rem; /* Adjust font size for mobile screens */
}
.header-caption {
max-width: 90%; /* Adjust the max-width for smaller screens */
padding: 15px 20px; /* Reduce padding for mobile responsiveness */
}
}

/* Add a calm accent font for titles, headers, and larger text */
h1, h2, h3, h4, h5, h6 {
    font-family: 'Playfair Display', serif; /* Elegant serif font for headings */
    font-weight: 700;
    color: #4E3629; /* Dark brown color for headers */
}

h1, h2, h3 {
    letter-spacing: 1px; /* Slight spacing for clarity in larger headings */
}

/* Add space for paragraphs */
p {
    line-height: 1.6;
    font-size: 1rem;
    font-family: 'Poppins', sans-serif;
    color: #4E3629; /* Soft dark color for text */
}

/* A subtle underline for links */
a {
    text-decoration: none;
    color: #4E3629;
    font-weight: 500;
}

a:hover {
    text-decoration: underline;
    color: #8A7F5D; /* Lighter brown on hover */
}


        /* Category Title Styling */
    .category-title {
        font-size: 1.8rem;
        font-weight: bold;
        color: #6D4C41; /* Elegant woody color */
        margin-bottom: 20px;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .category-title i {
        color: #D81B60;
        font-size: 1.6rem;
    }

    /* Recipe Card */
    .recipe-card {
        background: #fff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
        transition: all 0.3s ease-in-out;
        display: flex;
        flex-direction: column;
        height: 100%;
        border: 1px solid #eee;
    }

    .recipe-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    /* Image Styling */
    .recipe-card img {
        width: 100%;
        height: 220px; /* Consistent height */
        object-fit: cover;
        border-top-left-radius: 14px;
        border-top-right-radius: 14px;
    }

    /* Card Body */
    .card-body {
        flex-grow: 1;
        padding: 18px;
        display: flex;
        flex-direction: column;
    }

    .card-title {
        font-size: 1.3rem;
        font-weight: bold;
        color: #5D4037;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-title i {
        color: #8D6E63;
    }

    .card-text {
        font-size: 0.95rem;
        color: #795548;
        flex-grow: 1;
        line-height: 1.6;
    }

    /* Read More Button */
    .btn-pink {
        background: linear-gradient(45deg, #E6B8A2, #D6A692); /* Soft peach & beige */
    color: #4E342E; /* Warm woody brown */
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    box-shadow: 0 3px 6px rgba(230, 184, 162, 0.3);
    transition: all 0.3s ease-in-out;
    }

    .btn-pink:hover {
        background: linear-gradient(45deg, #D6A692, #C69C89); /* Slightly deeper on hover */
    box-shadow: 0 5px 10px rgba(230, 184, 162, 0.4);
    transform: translateY(-2px);
    }

    .btn-pink i {
        font-size: 1rem;
    }

    </style>
</head>
<body>

<!-- Navigation Bar -->
<?php include "includes/nav.php" ?>

<!-- Header Section with Video -->
<div class="header-video">
    <video autoplay muted loop>
        <source src="videos/breakfast.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="header-caption">
        <h1>Breakfast Collections</h1>
    </div>
</div>
    <div class="container py-5">
        <!-- Page Title -->
        <h2 class="text-center mb-5">Recipes by Category</h2>
        
      <!-- Display Recipes Grouped by Category -->
<?php foreach ($recipes_by_category as $category_name => $recipes): ?>
    <h3 class="category-title"><i class="fas fa-utensils"></i> <?php echo htmlspecialchars($category_name); ?> Recipes</h3>
    <div class="row">
        <?php foreach ($recipes as $recipe): ?>
            <div class="col-md-4 mb-4 d-flex">
                <div class="card recipe-card">
                    <img src="assets/upload_recipe/<?php echo htmlspecialchars($recipe['recipe_image']); ?>" alt="Recipe Image">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-leaf"></i> <?php echo htmlspecialchars($recipe['Recipe_title']); ?></h5>
                        <p class="card-text">
                            <i class="fas fa-align-left"></i> <?php echo htmlspecialchars(substr($recipe['Recipe_Description'], 0, 100)); ?>...
                        </p>
                        <a href="recipe_details.php?recipe_id=<?php echo htmlspecialchars($recipe['Recipe_id']); ?>" class="btn btn-pink">
                            <i class="fas fa-book-open"></i> Read More
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

<?php include "includes/footer.php" ?>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
