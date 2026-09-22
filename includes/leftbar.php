<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
     /* Add Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap');

/* Sidebar Styling */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 220px; /* Reduced width */
    height: 100%;
    background-color: #F5F5F5; /* Woody light tone */
    box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    padding: 15px; /* Reduced padding */
    border-right: 3px solid #D0C8B2; /* Woody border */
    transition: all 0.3s ease;
    font-family: 'Poppins', sans-serif; /* Poppins font */
}

.sidebar-header h3 {
    color: #8E6E53; /* Woody header color */
    font-size: 1.5rem; /* Reduced font size */
    text-align: center;
    font-weight: 500; /* Medium weight */
    letter-spacing: 0.5px;
    margin-bottom: 15px; /* Reduced bottom margin */
}

/* Sidebar Links */
.menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.menu li {
    margin-bottom: 12px; /* Reduced margin */
}

.menu li a {
    text-decoration: none;
    font-size: 14px; /* Smaller font size */
    color: #241f01; /* Light off-white for contrast */
    display: flex;
    align-items: center;
    padding: 8px 15px; /* Smaller padding */
    border-radius: 5px;
    transition: background-color 0.3s ease, color 0.3s ease;
    font-family: 'Poppins', sans-serif;
}

.menu li a:hover {
    background-color: #6b4f31; /* Darker brown on hover */
    color: #fff;
}

.menu li a i {
    margin-right: 8px; /* Reduced margin */
    font-size: 18px; /* Slightly smaller icon */
}

/* Toggle Button */
.sidebar-toggle {
    display: none;
    background-color: transparent;
    border: none;
    font-size: 28px; /* Smaller toggle icon */
    color: #8E6E53; /* Match with header color */
}

/* Responsive Sidebar */
@media (max-width: 992px) {
    .sidebar {
        position: absolute;
        width: 100%;
        display: none;
    }

    .sidebar-toggle {
        display: block;
        position: absolute;
        top: 10px;
        left: 10px;
    }
    
    .sidebar.show {
        display: block;
    }

    .sidebar-header h3 {
        font-size: 1.5rem;
    }
    
    .sidebar .menu li {
        padding: 8px 18px; /* Adjust padding for mobile */
    }
}

/* Main Content Styling */
.dashboard-content {
    margin-left: 240px; /* Adjusted for reduced sidebar width */
    padding: 20px;
    transition: margin-left 0.3s ease;
    font-family: 'Poppins', sans-serif;
}

@media (max-width: 992px) {
    .dashboard-content {
        margin-left: 0;
    }
}


/* Responsive Sidebar */
@media (max-width: 992px) {
    .sidebar {
        position: absolute;
        width: 100%;
        display: none;
    }

    .sidebar-toggle {
        display: block;
        position: absolute;
        top: 10px;
        left: 10px;
    }
    
    .sidebar.show {
        display: block;
    }

    .sidebar-header h3 {
        font-size: 1.5rem;
    }
    
    .sidebar .menu li {
        padding: 10px 20px;
    }
}

/* Main Content Styling */
.dashboard-content {
    margin-left: 270px;
    padding: 20px;
    transition: margin-left 0.3s ease;
}

@media (max-width: 992px) {
    .dashboard-content {
        margin-left: 0;
    }
}

/* Style for the media icon container */
.media-icon {
    display: flex;
    gap: 12px; /* Reduced gap between icons */
    justify-content: center;
    align-items: center;
}

/* General style for each social media link */
.social-icon {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 40px; /* Smaller width and height for a more subtle design */
    height: 40px;
    border-radius: 50%; /* Make the icons round */
    background-color: #ccc; /* Default background */
    transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease; /* Faster transitions */
    text-decoration: none;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Subtle shadow */
}

/* Hover effect */
.social-icon:hover {
    transform: translateY(-2px); /* Smaller lift effect */
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15); /* Slightly stronger shadow on hover */
}

/* Facebook Icon */
.facebook {
    background-color: #3b5998; /* Facebook blue */
}

.facebook:hover {
    background-color: #3b5998cc; /* Slightly lighter blue */
}

/* Twitter Icon */
.twitter {
    background-color: #1da1f2; /* Twitter blue */
}

.twitter:hover {
    background-color: #1da1f2cc; /* Slightly lighter blue */
}

/* Instagram Icon */
.instagram {
    background-color: #e4405f; /* Instagram pink */
}

.instagram:hover {
    background-color: #e4405fcc; /* Slightly lighter pink */
}

/* YouTube Icon */
.youtube {
    background-color: #ff0000; /* YouTube red */
}

.youtube:hover {
    background-color: #ff0000cc; /* Slightly lighter red */
}

/* Icon color */
.social-icon i {
    color: white; /* White icon color */
    font-size: 20px; /* Smaller icon size */
}

/* Optional: Slightly larger icon on hover */
.social-icon:hover i {
    font-size: 22px; /* Subtle increase in icon size on hover */
}

    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <!-- Toggle Button in Sidebar -->
        <button class="sidebar-toggle" id="toggleSidebar" onclick="toggleSidebar()">☰</button>

        <div class="sidebar-header">
            <h3>Food Fusion</h3>
        </div>
        <ul class="menu">
            <li><a href="../users/dashboard.php"><i class="bi bi-bar-chart-line"></i>Dashboard</a></li>
            <!-- dropdown menu for list recipes -->
           <!-- Dropdown for "Lists your recipes" -->
<li class="dropdown">
    <a href="javascript:void(0)" class="dropdown-toggle">
        <i class="bi bi-book"></i> Lists your recipes
    </a>
    <ul class="dropdown-menu">
        <li><a href="../users/recipe_add_card.php">Add Recipe</a></li>
        <li><a href="../users/manage_recipe.php">Manage Recipes</a></li>
    </ul>
</li>

            <li><a href="../users/add_ingredient_form.php">  <i class="bi bi-basket"></i>Add Ingredients</a></li>
            <li><a href="../users/instruction.php"><i class="bi bi-bag-plus"></i>Add Instructions</a></li>
            <li class="dropdown">
    <a href="javascript:void(0)" class="dropdown-toggle">
        <i class="bi bi-book"></i> Achievements
    </a>
    <ul class="dropdown-menu">
        <li><a href="../users/dash_rating_display.php">Ratings</a></li>
        <li><a href="../users/dash_comment_display.php">Comments</a></li>
    </ul>
</li>
            <li><a href="../users/favorites.php"><i class="bi bi-heart-fill"></i> Favorite</a></li>
            <li><a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            <li><a href="../index.php"><i class="bi bi-house-fill"></i> Home</a></li>
        </ul>

        <!-- Upload Section -->
        <!-- <div class="upload-section">
            <img src="../assets/images/salad1.png" alt="Salad" class="img-fluid mb-3" style="max-width: 100px;">
            <p>Share your own Recipe with the community</p>
            <button class="upload-btn">
                <a href="../users/recipe_add_card.php" class="text-decoration-none text-white">Upload Now</a>
            </button>
        </div> -->

        <!-- Social Media Icons -->
        <div class="media-icon">
                <a href="#" class="social-icon facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" class="social-icon twitter"><i class="bi bi-twitter"></i></a>
                <a href="#" class="social-icon instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" class="social-icon youtube"><i class="bi bi-youtube"></i></a>
            </div>
</div>

    <!-- Bootstrap JS and Bootstrap Bundle for responsive features -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
          function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('show');
}


 // Get all dropdown toggle elements
 const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

// Add event listener to each dropdown toggle
dropdownToggles.forEach(toggle => {
    toggle.addEventListener('click', function(event) {
        // Prevent default action (e.g., navigation)
        event.preventDefault();

        // Get the next sibling (the <ul> dropdown-menu)
        const dropdownMenu = this.nextElementSibling;

        // Toggle the display of the dropdown menu
        dropdownMenu.classList.toggle('show');
    });
});

    </script>
</body>
</html>
