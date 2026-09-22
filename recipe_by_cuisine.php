<?php
// Include the database connection
include('classes/db.php');
session_start();

// Function to fetch recipes based on cuisine name
function fetchRecipesByCuisineName($cuisine_name) {
    global $conn;
    
    $sql = "SELECT r.Recipe_id, r.recipe_image, r.Recipe_title
            FROM recipes r
            JOIN cuisine c ON r.Cuisine_id = c.Cuisine_id
            WHERE c.Cuisine_name = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('s', $cuisine_name);
        $stmt->execute();
        return $stmt->get_result();
    } else {
        die("Query preparation failed: " . $conn->error);
    }
}

$cuisine_name = isset($_GET['cuisine_name']) ? $_GET['cuisine_name'] : '';

if ($cuisine_name) {
    $recipesResult = fetchRecipesByCuisineName($cuisine_name);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipes - <?php echo htmlspecialchars($cuisine_name); ?> Cuisine</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Add custom CSS for modern design -->
    <style>
        /* General Body and Navbar Style */
body {
    font-family: 'Poppins', sans-serif; /* Clean, modern font for body */
    background-color: #FAF9F6; /* Soft off-white background for the page */
    margin: 0;
    padding: 0;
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

        .container {
            margin-top: 20px;
        }

        .recipe-card {
            transition: transform 0.3s ease-in-out;
        }

        .recipe-card:hover {
            transform: translateY(-10px);
        }

        .recipe-image {
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }

        .recipe-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .card-body {
            padding: 1.5rem;
        }

        .btn-primary {
            background-color: #ff6f61;
            border: none;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #ff4b3f;
        }

        .heading {
            font-size: 2rem;
            font-weight: bold;
            color: #ff6f61;
            margin-bottom: 2rem;
        }

        .card {
            border-radius: 10px;
            overflow: hidden;
        }

        .recipe-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<?php include "includes/nav.php" ?>

<div class="container">
    <h2 class="heading text-center">Recipes for <?php echo htmlspecialchars($cuisine_name); ?> Cuisine</h2>

    <?php if (isset($recipesResult) && $recipesResult->num_rows > 0): ?>
        <div class="recipe-cards">
            <?php while ($recipe = $recipesResult->fetch_assoc()): ?>
                <div class="card recipe-card">
                    <img src="<?php echo (isset($recipe['recipe_image']) ? 'assets/upload_recipe/' . basename($recipe['recipe_image']) : 'assets/images/default-recipe.jpg'); ?>" class="card-img-top recipe-image" alt="<?php echo htmlspecialchars($recipe['Recipe_title']); ?>">
                    <div class="card-body text-center">
                        <h5 class="recipe-title"><?php echo htmlspecialchars($recipe['Recipe_title']); ?></h5>
                        <a href="recipe_details.php?recipe_id=<?php echo $recipe['Recipe_id']; ?>" class="btn btn-primary mt-3">View Recipe</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>No recipes found for this cuisine.</p>
    <?php endif; ?>
</div>
<?php include "includes/footer.php" ?>
<!-- Add Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
