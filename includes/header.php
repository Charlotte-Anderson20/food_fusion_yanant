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
  <link rel="stylesheet" href="../assets/css/header.css"/>
</head>
<body>
<!-- Hero Section -->
<header class="hero-section text-center py-5">
    <div class="container">
        <h1 class="display-4 animate__animated animate__fadeInDown">Welcome to FoodFusion</h1>
        <p class="lead">Discover, Cook, and Share the joy of culinary arts with us!</p>
    </div>

    <!-- Carousel -->
    <div id="foodCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
            <!-- Carousel Item 1 -->
            <div class="carousel-item active">
                <img src="images/hang.jpg" class="d-block w-100" alt="Delicious Pasta">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Delicious Burger</h5>
                    <p>Indulge in the rich flavors of freshly prepared pasta.</p>
                </div>
            </div>
            <!-- Carousel Item 2 -->
            <div class="carousel-item">
                <img src="images/juicy.jpg" class="d-block w-100" alt="Tasty Salad">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Fresh Seafood</h5>
                    <p>A perfect blend of freshness and flavor in every bite.</p>
                </div>
            </div>
            <!-- Carousel Item 3 -->
            <div class="carousel-item">
                <img src="images/dessert.jpg" class="d-block w-100" alt="Delectable Desserts">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Delectable Desserts</h5>
                    <p>End your meal with a sweet indulgence that satisfies every craving.</p>
                </div>
            </div>
        </div>

        <!-- Carousel Controls (optional) -->
        <button class="carousel-control-prev" type="button" data-bs-target="#foodCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#foodCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</header>
</body>
</html>



