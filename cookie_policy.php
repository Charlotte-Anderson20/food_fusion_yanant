<?php
include("classes/db.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Privacy Policy</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    

  <!-- Custom CSS for Styling -->
  <style>


    /* General Styling */
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f7f4ef;
    color: #4b3832;
    margin: 0;
    padding: 0;
}


/* Use Google Fonts for a more elegant and calm font style */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600;700&display=swap');

     
      /* Navigation Bar */
.navbar {
    background-color: #ffffff; /* Clean white background */
    border-bottom: 2px solid #B98D65; /* Woody brown border */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Subtle shadow */
    /* position: sticky !important;
    top: 0!important;
    z-index: 1000!important; */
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


/* Adjustments for Small Screens */
@media (max-width: 991px) {
    .navbar .nav-link {
        padding: 10px 15px;
    }
}


    /* Container for Privacy Policy */
.cookie-policy-container {
    padding: 40px;
    max-width: 900px;
    margin: 0 auto;
    background-color: transparent; /* Remove background */
    border-radius: 0; /* Remove rounded corners */
    box-shadow: none; /* Remove any shadow */
    font-family: 'Georgia', serif;
    color: #6c4f3d;
}


/* Title Styling */
.cookie-policy-title {
    font-size: 2.5em;
    color: #6c4f3d;  /* Woody color for title */
    text-align: center;
    margin-bottom: 20px;
    font-weight: bold;
}

/* Last Updated Text */
.last-updated {
    text-align: center;
    font-size: 1.1em;
    color: #6c4f3d;
    margin-bottom: 30px;
}

/* Section Headers */
h3 {
    font-size: 1.8em;
    color: #6c4f3d;  /* Woody color */
    margin-top: 40px;
    padding-bottom: 5px;
    border-bottom: 2px solid #6c4f3d;
}

/* Paragraph Text */
p {
    font-size: 1.2em;
    color: #6c4f3d;
    margin-bottom: 20px;
}

/* Links Styling */
a {
    color: #6c4f3d;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

/* List Styling */
ul {
    list-style-type: none;
    padding-left: 0;
}

ul li {
    font-size: 1.2em;
    color: #6c4f3d;
    margin-bottom: 10px;
}

ul li i {
    color: #6c4f3d;
    margin-right: 10px;
}


/* Address Section */
address {
    font-style: normal;
    color: #6c4f3d;
    margin-top: 10px;
}

/* Icons */
.bi {
    margin-right: 10px;
}

    /* Responsive Design */
    @media (max-width: 768px) {
      header nav ul li {
        display: block;
        margin-right: 0;
        margin-bottom: 10px;
      }
    }
  </style>
</head>
<body>
   

 
<!-- Navigation Bar -->
<?php include "includes/nav.php" ?>
 

  <div class="cookie-policy-container">
    <h1><i class="bi bi-cookie"></i> Cookie Policy</h1>
    <p>Last updated: [26.1.2025]</p>

    <p>This Cookie Policy explains what cookies are, how we use them, and how you can manage your preferences. By using our website, you consent to the use of cookies as described in this policy.</p>

    <h2><i class="bi bi-gear"></i> 1. What Are Cookies?</h2>
    <p>Cookies are small text files stored on your device (computer, tablet, or mobile) when you visit a website. They help websites remember your preferences and track your interactions to improve your experience.</p>

    <h2><i class="bi bi-box-arrow-in-down"></i> 2. Types of Cookies We Use</h2>
    <p>We use the following types of cookies on our website:</p>
    <ul>
        <li><i class="bi bi-lightbulb"></i> <strong>Essential Cookies:</strong> These cookies are necessary for the website to function properly. They enable core functionalities such as security, authentication, and accessibility.</li>
        <li><i class="bi bi-bar-chart"></i> <strong>Performance Cookies:</strong> These cookies help us understand how users interact with our website by collecting information on visitor behavior and usage patterns.</li>
        <li><i class="bi bi-palette"></i> <strong>Functional Cookies:</strong> These cookies allow us to remember your preferences, such as language or region settings, to provide a more personalized experience.</li>
        <li><i class="bi bi-globe"></i> <strong>Advertising Cookies:</strong> These cookies are used to deliver advertisements tailored to your interests and measure the effectiveness of ad campaigns.</li>
    </ul>

    <h2><i class="bi bi-sliders"></i> 3. Managing Your Cookie Preferences</h2>
    <p>You can manage your cookie preferences at any time. Most web browsers allow you to control cookies through their settings. You can:</p>
    <ul>
        <li><i class="bi bi-check-circle"></i> Enable or disable cookies entirely.</li>
        <li><i class="bi bi-trash"></i> Delete existing cookies stored on your device.</li>
        <li><i class="bi bi-shield-check"></i> Block specific cookies or receive notifications before cookies are set.</li>
    </ul>
    <p>Note: Disabling certain cookies may affect the functionality of our website.</p>

    <h2><i class="bi bi-info-circle"></i> 4. Third-Party Cookies</h2>
    <p>Some cookies on our website are placed by third-party service providers to deliver ads, analyze traffic, or enhance website features. These third parties may have their own cookie policies, which you can review on their respective websites.</p>

    <h2><i class="bi bi-pencil-square"></i> 5. Updates to This Cookie Policy</h2>
    <p>We may update this Cookie Policy from time to time. When we make changes, we will revise the "Last updated" date at the top of this page. We encourage you to review this policy periodically to stay informed about our use of cookies.</p>

    <h2><i class="bi bi-envelope"></i> 6. Contact Us</h2>
    <p>If you have any questions or concerns about our use of cookies, please contact us at:</p>
    <address>
        <i class="bi bi-house"></i> Food Fusion<br>
        <i class="bi bi-envelope"></i> Email: <a href="mailto:junopark@foodfusion.com">junopark@foodfusion.com</a><br>
        <i class="bi bi-geo-alt"></i> Address: [USA]
    </address>
</div>



 <?php include "includes/footer.php"?>

  <!-- Bootstrap JS and custom JS for cookie consent functionality -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
