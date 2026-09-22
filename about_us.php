<?php
// Include your database connection
include('classes/db.php');

// Start the session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Food Fusion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
       body {
            background-color: #f9f9f9;
            font-family: 'Arial', sans-serif;
        }
        .about-container {
            text-align: center;
            margin-top: 50px;
        }
        .section-title {
            font-size: 3rem;
            color: #4e342e;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .section-subtitle {
            font-size: 1.3rem;
            color: #795548;
            font-weight: normal;
            margin-bottom: 40px;
        }
        .team-card {
            background-color: #ffffff;
            border: none;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            margin-top: 70px;
        }
        .team-card:hover {
            transform: scale(1.05);
        }
        .team-image {
            border-radius: 50%;
            width: 150px;
            height: 150px;
            object-fit: cover;
            margin-top: -80px;
            border: 5px solid #fff;
        }
        .team-name {
            font-size: 1.5rem;
            font-weight: bold;
            color: #4e342e;
            margin-top: 10px;
        }
        .team-role {
            font-size: 1.1rem;
            color: #9e9e9e;
            margin-bottom: 15px;
        }
        .team-social-icons i {
            font-size: 1.6rem;
            color: #4e342e;
            margin: 0 15px;
            transition: color 0.3s ease;
        }
        .team-social-icons i:hover {
            color: #795548;
        }
        .about-text {
            font-size: 1.1rem;
            color: #4e342e;
            line-height: 1.8;
            max-width: 900px;
            margin: 0 auto;
            margin-top: 50px;
        }
        .about-text span {
            font-weight: bold;
        }
        .animated-title {
            animation: fadeIn 2s ease-in-out;
        }
        .food-image {
            width: 100%;
            height: auto;
            border-radius: 10px;
            margin-top: 40px;
        }
        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Added margin for spacing between team section and about section */
        .team-section {
            margin-bottom: 80px; /* Space added between team members and about text */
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
color: #fff;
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
text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.4); /* Subtle text shadow for better contrast */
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
    </style>
</head>
<body>
<?php include "includes/nav.php" ?>
<!-- Header Section with Video -->
<div class="header-video">
    <video autoplay muted loop>
        <source src="videos/about.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="header-caption">
        <h1>Welcome to Food Fusion</h1>
    </div>
</div>

<div class="container">
    <div class="about-container">
        <h2 class="section-title animated-title">About Us</h2>
        <p class="section-subtitle animated-title">Welcome to Food Fusion, where we bring together the finest culinary arts and creative food experiences to delight your senses.</p>
        
        <div class="row mt-5">
            <!-- Team Member 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="card team-card">
                    <img src="images/team1.png" alt="Team Member 1" class="team-image">
                    <div class="card-body">
                        <h5 class="team-name">Shiaru Diaz</h5>
                        <p class="team-role">Lead Chef & Culinary Expert</p>
                        <div class="team-social-icons">
                            <a href="#" target="_blank"><i class="fab fa-linkedin"></i></a>
                            <a href="#" target="_blank"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="card team-card">
                    <img src="images/team2.avif" alt="Team Member 2" class="team-image">
                    <div class="card-body">
                        <h5 class="team-name">Dave</h5>
                        <p class="team-role">UX/UI Designer & Food Stylist</p>
                        <div class="team-social-icons">
                            <a href="#" target="_blank"><i class="fab fa-linkedin"></i></a>
                            <a href="#" target="_blank"><i class="fab fa-dribbble"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="card team-card">
                    <img src="images/team3.jpg" alt="Team Member 3" class="team-image">
                    <div class="card-body">
                        <h5 class="team-name">Zane</h5>
                        <p class="team-role">Project Manager & Food Technologist</p>
                        <div class="team-social-icons">
                            <a href="#" target="_blank"><i class="fab fa-linkedin"></i></a>
                            <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <p class="about-text animated-title">Food Fusion was founded with a single mission in mind: to create unique and flavorful dishes that blend traditional recipes with modern techniques. Our team of culinary experts, designers, and project managers work together to deliver extraordinary dining experiences that capture the essence of flavor, creativity, and innovation. From experimental cuisines to classic comfort foods, our goal is to bring people together through the love of food.</p>
        
        <img src="images/food.avif" alt="Food Fusion Experience" class="food-image animated-title">
        
        <p class="about-text animated-title"><span>Our Approach</span> is simple yet powerful: we prioritize quality ingredients, precision in execution, and a passion for food that transcends borders. Join us on our journey of culinary exploration and experience the fusion of taste, artistry, and culture that defines Food Fusion.</p>
    </div>
</div>

<?php include "includes/footer.php" ?>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>
