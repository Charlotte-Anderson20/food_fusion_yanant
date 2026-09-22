<?php
include("classes/db.php");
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
        $profile_picture = '../images/default-profile.png';  // Adjust the path to your default image
    } else {
        $profile_picture = '../uploads/profile_images/' . basename($profile_picture); // Use the actual profile picture path
    }
} else {
    $first_name = $last_name = '';
    $profile_picture = '../images/default-profile.png'; // Default image for logged-out users
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<style>
     /* General Body and Navbar Style */
    body {
        font-family: 'Poppins', sans-serif; /* Clean, modern font for body */
        background-color: #fff !important; /* Soft background for the page */
        margin: 0;
        padding: 0;
      }
      
      /* Navigation Bar */
      .navbar {
        background-color: #ffffff; /* Clean white background */
        border-bottom: 2px solid #B98D65; /* Woody brown border */
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        position: sticky !important;
        top: 0!important;
        z-index: 1000!important; /* Ensures the nav stays on top of other elements */
      }
      
      /* Navbar Brand */
      .navbar .navbar-brand {
        color: #4E3629; /* Woody brown color for brand text */
        font-family: 'Playfair Display', serif; /* Elegant serif font */
        font-size: 1.8rem;
        font-weight: bold;
        letter-spacing: 0.5px;
        text-decoration: none; /* No underline */
        transition: color 0.3s ease;
      }
      
      .navbar .navbar-brand:hover {
        color: #8E6C4F; /* Slightly lighter woody brown on hover */
      }
      
      /* Navbar Links */
      .navbar .nav-link {
        color: #6A4E3C; /* Woody brown for links */
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
        font-weight: 500;
        padding: 8px 15px;
        text-decoration: none; /* No underline */
        border-radius: 5px; /* Smooth corners for hover effect */
        transition: background-color 0.3s ease, color 0.3s ease;
      }
      
      /* Hover Effect */
      .navbar .nav-link:hover {
        background-color: #F7E8DE; /* Soft woody beige for hover background */
        color: #4E3629; /* Woody brown on hover */
      }
      
      /* Dropdown Menu */
      .navbar .dropdown-menu {
        background-color: #ffffff; /* Clean white background */
        border: 1px solid #B98D65; /* Woody border */
        border-radius: 5px; /* Rounded edges */
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow */
      }
      
      .navbar .dropdown-item {
        color: #4E3629; /* Woody brown text */
        font-family: 'Poppins', sans-serif;
        padding: 10px 15px;
        transition: background-color 0.3s ease, color 0.3s ease;
      }
      
      .navbar .dropdown-item:hover {
        background-color: #F7E8DE; /* Soft woody beige background */
        color: #4E3629; /* Woody brown text on hover */
      }
      
      /* Woody Color Theme */
      .text-wood {
        color: #8e6e53; /* Warm woody brown */
      }
      
     /* Unique Button Styles */
.custom-btn-wood {
    background-color: #8e6e53;
    border: none;
    color: white;
    padding: 12px 30px;
    border-radius: 30px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}
      
.custom-btn-wood:hover {
    background-color: #6f4b3d;
}

/* Profile Section */
.custom-user-profile {
    padding: 10px;
    border: 1px solid #D0A78E;
    border-radius: 20px;
    background-color: #f7f0ec;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: box-shadow 0.3s, transform 0.3s;
    cursor: pointer;
}

.custom-user-profile:hover {
    background-color: #D0A78E;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.custom-user-profile img {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #ccc;
}

.custom-user-profile span {
    font-weight: 600;
    font-size: 14px;
    color: #4E3629;
}
      /* Unique Buttons */
.btn-custom-primary {
    background-color: #D0A78E !important;
    color: #FFF4E6 !important;
    border-radius: 20px;
    font-weight: 600;
    font-size: 14px;
    padding: 8px 20px;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.btn-custom-primary:hover {
    background-color: #C0A08A !important;
    transform: translateY(-2px);
}

.btn-custom-outline {
    font-size: 12px;
    padding: 5px 10px;
    border: 1px solid #D0A78E !important;
    color: #D0A78E !important;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.btn-custom-outline:hover {
    background-color: #D0A78E !important;
    color: #FFF4E6 !important;
    transform: translateY(-2px);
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
/* Login Modal */

  /* General Modal Styling */
  #loginModal .modal-content,
  #registerModal .modal-content {
    background: #fefefe;
    border-radius: 15px;
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
    border: none;
    overflow: hidden;
}

#loginModal .modal-header,
#registerModal .modal-header{
    background: #d4a373; /* Woody color */
    color: white;
    border-bottom: none;
    padding: 20px;
    text-align: center;
}

#loginModal .modal-header .modal-title,
#registerModal .modal-header .modal-title {
    font-family: 'Poppins', sans-serif;
    font-size: 1.5rem;
    font-weight: bold;
}

#loginModal .modal-body,
#registerModal .modal-body {
    padding: 30px;
    background: #fef9f3; /* Light woody tone */
}

/* Input Boxes */
#loginModal .input-box,
#registerModal .input-box {
    position: relative;
    margin-bottom: 20px;
}

#loginModal .input-box input,
#registerModal .input-box input {
    width: 100%;
    padding: 12px 40px 12px 40px; /* Adjusted padding to account for left and right icons */
    border-radius: 25px;
    border: 1px solid #d4a373;
    background: #fff;
    box-shadow: inset 0px 2px 4px rgba(0, 0, 0, 0.1);
    font-size: 1rem;
    font-family: 'Poppins', sans-serif;
    box-sizing: border-box;
}

.input-box i {
    position: absolute;
    top: 50%;
    left: 15px;/* Left icon */
    transform: translateY(-50%);
    font-size: 1.2rem;
    color: #d4a373;
}

#togglePasswordRegister {
    position: absolute;
    top: 50%;
    left: 15vw;
    transform: translateY(-50%);
    color: #8b6f4d; /* Match the button's wood brown */
    cursor: pointer;
    font-size: 18px;
    transition: color 0.3s ease;
}

#toggleCPasswordRegister{
    position: absolute;
    top: 50%;
    left: 15vw;
    transform: translateY(-50%);
    color: #8b6f4d; /* Match the button's wood brown */
    cursor: pointer;
    font-size: 18px;
    transition: color 0.3s ease;
}

#loginModal .input-box input:focus, 
#registerModal .input-box input:focus{
    outline: none;
    border: 1px solid #bb8b54;
    box-shadow: 0 0 6px rgba(219, 152, 79, 0.5);
}

/* Buttons */
#loginModal .button input[type="submit"] ,
#registerModal .button input[type="submit"]{
    width: 100%;
    padding: 12px 0;
    background: #d4a373;
    color: white;
    font-size: 1.2rem;
    font-family: 'Poppins', sans-serif;
    border: none;
    border-radius: 25px;
    transition: 0.3s ease-in-out;
    cursor: pointer;
}

#loginModal .button input[type="submit"]:hover,
#registerModal .button input[type="submit"]:hover{
    background: #bb8b54;
    box-shadow: 0px 4px 12px rgba(219, 152, 79, 0.4);
}

/* Social Media Icons */
.social-media-icons a img {
    width: 40px;
    height: 40px;
    margin: 0 10px;
    filter: grayscale(100%);
    transition: 0.3s ease-in-out;
}

.social-media-icons a img:hover {
    filter: grayscale(0%);
    transform: scale(1.1);
}

/* Animations */
@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

#loginModal .modal.fade .modal-dialog,
#registerModal .modal.fade .modal-dialog {
    animation: modalFadeIn 0.5s ease-in-out;
}

#loginModal .modal-content,
#registerModal .modal-content {
    transition: 0.4s ease;
}

#loginModal .modal-content:hover,
#registerModal .modal-content:hover {
    transform: scale(1.02);
}


.social-media-icons h4 {
    font-size: 19px; /* Slightly smaller font size for a cleaner look */
    color: #8c6239; /* Woody text color */
    margin-bottom: 15px; /* Increased margin for better spacing */
    text-align: center; /* Center-align the heading */
}

.social-media-icons .icons {
    display: flex;
    justify-content: center;
    gap: 12px; /* Reduced gap for a more compact appearance */
}

.social-media-icons a {
    display: flex; /* Ensures proper alignment of content */
    align-items: center; /* Vertically centers the icon */
    justify-content: center; /* Horizontally centers the icon */
    padding: 8px; /* Keeps a small padding */
    transition: 0.3s ease-in-out;
    text-decoration: none;
    width: 40px; /* Set fixed width for circular shape */
    height: 40px; /* Set fixed height for circular shape */
    background-color: transparent; /* Ensure no background color */
    border-radius: 50%; /* Ensure circular shape */
}

.social-media-icons a img {
    width: 20px; /* Icon size */
    height: 20px; /* Icon size */
    filter: grayscale(100%);
    transition: 0.3s ease-in-out;
}

.social-media-icons a:hover img {
    filter: grayscale(0%);
    transform: scale(1.2); /* Slight zoom effect on hover */
}

.social-media-icons a:hover {
    background-color: #f8e1c7; /* Light background on hover for better contrast */
}


/* Password Toggle Icon (Eye Icon) */
#togglePassword {
    position: absolute;
    top: 50%;
    left: 16vw;
    transform: translateY(-50%);
    color: #8b6f4d; /* Match the button's wood brown */
    cursor: pointer;
    font-size: 18px;
    transition: color 0.3s ease;
}

#togglePassword:hover {
    color: #704e33; /* Darker shade on hover */
}

#togglePasswordRegister {
    position: absolute;
    top: 50%;
    left: 15vw;
    transform: translateY(-50%);
    color: #8b6f4d; /* Match the button's wood brown */
    cursor: pointer;
    font-size: 18px;
    transition: color 0.3s ease;
}

#toggleCPasswordRegister{
    position: absolute;
    top: 50%;
    left: 15vw;
    transform: translateY(-50%);
    color: #8b6f4d; /* Match the button's wood brown */
    cursor: pointer;
    font-size: 18px;
    transition: color 0.3s ease;
}

/* Modal Close Button */
 /* Custom styling for Close Button (Cross Button) */
#loginModal .btn-close,
#registerModal .btn-close{
    background-color: transparent; /* No background */
    border: none; /* Remove default border */
    font-size: 1rem; /* Smaller size for the cross */
    color: #d9534f; /* Soft red color for the cross */
    border-radius: 50%; /* Make it circular */
    width: 28px; /* Fixed width */
    height: 28px; /* Fixed height */
    display: flex; /* Flex to center the cross */
    justify-content: center; /* Center the cross horizontally */
    align-items: center; /* Center the cross vertically */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Soft shadow for depth */
    transition: transform 0.3s, box-shadow 0.3s, background-color 0.3s; /* Smooth transitions */
}

/* Hover effect for Close Button */
#loginModal .btn-close:hover,
#registerModal .btn-close:hover{
    color: #fff; /* White cross color on hover */
    background-color: #d9534f; /* Soft red background on hover */
    transform: scale(1.1); /* Slight scaling effect */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15); /* More prominent shadow on hover */
}

/* Focus effect for accessibility (focus outline change) */
#loginModal .btn-close:focus,
#registerModal .btn-close:focus {
    outline: none; /* Remove default outline */
    box-shadow: 0 0 0 4px rgba(217, 83, 72, 0.5); /* Custom focus outline */
}


/* End */

</style>
<body>
<!-- Hero Section -->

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
           style="padding: 6px 12px; border-radius: 30px; transition: all 0.3s ease-in-out; background: #f8f9fa; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <img src="<?php echo $profile_picture; ?>" alt="Profile" class="rounded-circle"
                 style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #ddd;">
            <span class="ms-2 text-dark" style="font-weight: 600; font-size: 15px; color: #333;">
                <?php echo $first_name . ' ' . $last_name; ?>
            </span>
        </a>
        <a href="logout.php" class="btn btn-outline-danger btn-sm mx-2"
           style="font-size: 13px; padding: 6px 12px; border-radius: 20px; transition: all 0.3s;">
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
</body>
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
</html>



