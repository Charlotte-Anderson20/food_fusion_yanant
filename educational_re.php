<?php
include 'classes/db.php';
session_start();

// Fetch all classifications from the culinary column
$classification_query = "SELECT DISTINCT classification FROM resources WHERE resources_type = 'educational'";
$classification_result = $conn->query($classification_query);

// Fetch only videos
$video_query = "SELECT * FROM resources WHERE resources_type = 'educational' AND (file_path LIKE '%.mp4')";
$educational_videos = $conn->query($video_query);

// Fetch only PDFs
$pdf_query = "SELECT * FROM resources WHERE resources_type = 'educational' AND (file_path LIKE '%.pdf')";
$educational_pdfs = $conn->query($pdf_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Culinary Resources</title>
    <link rel="stylesheet" href="assets/css/culinary.css">
    <title>Recipe Collections</title>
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
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>
<body>

<!-- Navigation Bar -->
<?php include "includes/nav.php" ?>


<!-- Header Section with Video -->
<div class="header-video">
    <video autoplay muted loop>
        <source src="videos/energy.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="header-caption">
        <h1>Welcome to Food Fusion</h1>
    </div>
</div>

<!-- Container -->
<div class="container">
    <h1 class="title">Educational Resources</h1>

    <!-- Displaying Classifications as Filter Buttons -->
    <div class="classification-buttons">
    <button class="btn btn-outline-primary classification-button" data-classification="all">ALL</button>
    <?php while ($classification = $classification_result->fetch_assoc()) { ?>
        <button class="btn btn-outline-primary classification-button" data-classification="<?php echo $classification['classification']; ?>">
            <?php echo $classification['classification']; ?>
        </button>
    <?php } ?>
</div>


    <!-- Displaying Videos -->
    <h2 class="section-title">Educational Videos</h2>
    <div class="resources-grid" id="video-resources">
        <?php while ($video = $educational_videos->fetch_assoc()) { ?>
            <div class="resource-card video-card" data-classification="<?php echo $video['classification']; ?>">
                <div class="resource-content">
                    <h5 class="resource-title"><?php echo $video['title']; ?></h5>
                    <p class="resource-description"><?php echo $video['description']; ?></p>
                    <div class="video-container">
                        <video controls class="video-player">
                            <source src="<?php echo $video['file_path']; ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <a href="download.php?file=<?php echo basename($video['file_path']); ?>" class="download-button">
                        <i class="bi bi-arrow-down-circle"></i> Download Video
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>

    <!-- Displaying PDFs -->
    <h2 class="section-title">Educational</h2>
    <div class="resources-grid" id="pdf-resources">
        <?php while ($pdf = $educational_pdfs->fetch_assoc()) { ?>
            <div class="resource-card pdf-card" data-classification="<?php echo $pdf['classification']; ?>">
                <div class="card-image-container">
                    <img src="<?php echo $pdf['image_path']; ?>" alt="Culinary PDF" class="resource-image">
                </div>
                <div class="resource-content">
                    <h5 class="resource-title"><?php echo $pdf['title']; ?></h5>
                    <p class="resource-description"><?php echo $pdf['description']; ?></p>
                    <a href="download.php?file=<?php echo basename($pdf['file_path']); ?>" class="download-button" target="_blank">
                        <i class="bi bi-file-earmark-pdf"></i> Download
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>

</div>
<?php include "includes/footer.php" ?>
<script>
// JavaScript to filter resources based on selected classification
document.querySelectorAll('.classification-button').forEach(button => {
    button.addEventListener('click', function() {
        const classification = this.getAttribute('data-classification');
        
        // Show all resources if "ALL" is clicked
        if (classification === "all") {
            document.querySelectorAll('.resource-card').forEach(card => {
                card.style.display = 'block';
            });
        } else {
            // Show the relevant resources and hide others
            document.querySelectorAll('.resource-card').forEach(card => {
                if (card.getAttribute('data-classification') === classification) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    });
});

</script>


</body>
</html>
