<?php
include('classes/db.php');
session_start();

// Handle search queries
$searchQuery = $_POST['search'] ?? '';
$category = $_POST['category'] ?? '';
$cuisine = $_POST['cuisine'] ?? '';
$difficulty = $_POST['difficulty'] ?? '';


$sql = "SELECT * FROM recipes WHERE 1";

if ($searchQuery) {
    $sql .= " AND Recipe_Title LIKE '%" . mysqli_real_escape_string($conn, $searchQuery) . "%'";
}
if ($category) {
    $sql .= " AND Category_id = '" . mysqli_real_escape_string($conn, $category) . "'";
}
if ($cuisine) {
    $sql .= " AND Cuisine_id = '" . mysqli_real_escape_string($conn, $cuisine) . "'";
}
if ($difficulty) {
    $sql .= " AND Difficulty_id = '" . mysqli_real_escape_string($conn, $difficulty) . "'";
}

$result = mysqli_query($conn, $sql);
$recipes = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Recipes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
    /* General Body and Navbar Style */
    body {
        font-family: 'Poppins', sans-serif; /* Clean, modern font for body */
        background-color: #fff !important; /* Soft background for the page */
        margin: 0;
        padding: 0;
      }
    
      /* Woody Color Theme */
      .text-wood {
        color: #8e6e53; /* Warm woody brown */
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
        color: #D0A78E; /* Lighter brown on hover */
      }


/* Responsive Adjustments */

/* Small screen devices (phones) */
@media (max-width: 576px) {
    .navbar .navbar-brand {
      font-size: 1.5rem;
    }
    
    .navbar .nav-link {
      font-size: 0.9rem;
      padding: 8px 10px;
    }
  
    .user-profile {
      padding: 8px;
      font-size: 12px;
    }
  
    .btn.custom-btn {
      font-size: 12px;
      padding: 6px 15px;
    }
  }
  
  /* Tablet devices */
  @media (max-width: 768px) {
    .navbar .navbar-brand {
      font-size: 1.7rem;
    }
  
    .navbar .nav-link {
      font-size: 0.95rem;
    }
  
    .user-profile {
      font-size: 13px;
      padding: 10px;
    }
  
    .btn.custom-btn {
      font-size: 13px;
      padding: 7px 18px;
    }
  }
  
  /* Laptop devices */
  @media (max-width: 1024px) {
    .navbar .navbar-brand {
      font-size: 1.8rem;
    }
  
    .navbar .nav-link {
      font-size: 1rem;
      padding: 8px 15px;
    }
  
    .user-profile {
      padding: 12px;
    }
  
    .btn.custom-btn {
      font-size: 14px;
      padding: 8px 20px;
    }
  }


/* Woody Color Theme */
.text-wood {
    color: #8e6e53; /* Warm woody brown */
}

button.btn-wood {
    background-color: #8e6e53; /* Woody brown for buttons */
    border: none;
    color: white;
    padding: 12px 30px;
    border-radius: 30px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

button.btn-wood:hover {
    background-color: #6f4b3d; /* Darker woody brown for hover */
}

/* Search form styling */
.search-form .form-control, .search-form .form-select {
    border-radius: 8px;
    border: 1px solid #e1e1e1;
    transition: border 0.3s ease;
}

.search-form .form-control:focus, .search-form .form-select:focus {
    border-color: #8e6e53;
}

/* Header styling */
h1 {
    color: #8e6e53; /* Woody tone for heading */
    font-weight: 600;
    transition: color 0.3s ease;
}

h1:hover {
    color: #6f4b3d; /* Darker woody tone for hover */
}

/* Recipe card styling */
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
}

.card:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

.card-img-top {
    border-radius: 10px 10px 0 0;
    object-fit: cover;
    height: 200px;
}

/* Recipe title styling */
.card-title {
    font-weight: 600;
    font-size: 1.2rem;
    color: #4a4a4a;
}

/* Card hover effect on button */
.card .btn-wood {
    transition: background-color 0.3s ease;
}

.card .btn-wood:hover {
    background-color: #6f4b3d;
}

/* Responsiveness */
@media (max-width: 768px) {
    .col-md-3 {
        margin-bottom: 15px;
    }

    .card {
        margin-bottom: 20px;
    }

    .text-center button {
        width: 100%;
    }
}

.view-recipe-btn {
    display: inline-block;
    padding: 10px 20px;
    font-size: 16px;
    font-weight: 600;
    color: #fff;
    background-color: #ff6f61; /* A warm pink tone */
    border-radius: 25px;
    text-align: center;
    transition: background-color 0.3s ease, transform 0.3s ease;
    text-decoration: none;
}

.view-recipe-btn:hover {
    background-color: #e85a4f; /* Slightly darker shade of pink on hover */
    transform: scale(1.05);
}

.view-recipe-btn:focus {
    outline: none;
    box-shadow: 0 0 10px rgba(255, 111, 97, 0.7); /* Subtle focus shadow */
}

    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <?php include "includes/nav.php" ?>
    <?php include "includes/header.php" ?>
<div class="container mt-5">
    <h1 class="text-center mb-4 text-wood">Search Recipes</h1>
    <form method="POST" class="mb-4 search-form">
        <div class="row justify-content-center">
            <div class="col-md-3 mb-3">
                <input type="text" name="search" class="form-control" placeholder="Search by title" value="<?php echo htmlspecialchars($searchQuery); ?>">
            </div>
            <div class="col-md-3 mb-3">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php
                    $categories = mysqli_query($conn, "SELECT * FROM categories");
                    while ($cat = mysqli_fetch_assoc($categories)) {
                        echo "<option value='{$cat['Category_id']}'" . ($cat['Category_id'] == $category ? ' selected' : '') . ">{$cat['Category_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <select name="cuisine" class="form-select">
                    <option value="">All Cuisines</option>
                    <?php
                    $cuisines = mysqli_query($conn, "SELECT * FROM cuisine");
                    while ($c = mysqli_fetch_assoc($cuisines)) {
                        echo "<option value='{$c['Cuisine_id']}'" . ($c['Cuisine_id'] == $cuisine ? ' selected' : '') . ">{$c['Cuisine_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <select name="difficulty" class="form-select">
                    <option value="">All Difficulties</option>
                    <?php
                    $difficulties = mysqli_query($conn, "SELECT * FROM difficulty");
                    while ($d = mysqli_fetch_assoc($difficulties)) {
                        echo "<option value='{$d['Difficulty_id']}'" . ($d['Difficulty_id'] == $difficulty ? ' selected' : '') . ">{$d['Difficulty_level']}</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="text-center mt-3">
            <button type="submit" class="btn btn-wood">Search</button>
        </div>
    </form>

    <div class="row">
    <?php if ($recipes): ?>
        <?php foreach ($recipes as $recipe): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-wood rounded">
                    <img src="assets/upload_recipe/<?php echo htmlspecialchars($recipe['recipe_image']); ?>" class="card-img-top" alt="Recipe Image">
                    <div class="card-body">
                        <h5 class="card-title text-truncate"><?php echo htmlspecialchars($recipe['Recipe_Title']); ?></h5>
                        <p class="card-text text-truncate"><?php echo htmlspecialchars(substr($recipe['Recipe_Description'], 0, 100)); ?>...</p>
                        <a href="recipe_details.php?recipe_id=<?php echo $recipe['Recipe_id']; ?>" class="view-recipe-btn">View Recipe</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center">No recipes found.</p>
        <?php endif; ?>
    </div>
</div>
<?php include "includes/footer.php" ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
