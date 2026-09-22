<?php
require("classes/db.php");

// Default search term
$searchTerm = '';

// Check if search term is provided
if (isset($_POST['search_term'])) {
    $searchTerm = mysqli_real_escape_string($conn, $_POST['search_term']);
}

// Fetch culinary resources based on search term
$query = "SELECT * FROM resources WHERE resource_type = 'culinary' AND (title LIKE '%$searchTerm%' OR classification LIKE '%$searchTerm%')";
$result = mysqli_query($conn, $query);

// Display resources or a no results message
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "
        <div class='resource-item'>
            <img src='{$row['image_path']}' alt='{$row['title']}' class='img-fluid'>
            <h4>{$row['title']}</h4>
            <p>{$row['text']}</p>
            <a href='{$row['file_path']}' target='_blank' class='btn btn-primary'>View Resource</a>
        </div>";
    }
} else {
    echo "<p>No culinary resources found.</p>";
}
?>
