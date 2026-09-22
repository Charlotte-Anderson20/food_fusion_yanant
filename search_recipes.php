<?php
// Include the database connection
include('classes/db.php');

// Check if the search query is passed
if (isset($_POST['search'])) {
    $searchQuery = $_POST['search'];

    // Prepare the query to search for recipes based on title, description, category, cuisine, dietary, or difficulty
    $sql = "
        SELECT r.Recipe_id, r.recipe_image, r.Recipe_title
        FROM recipes r
        LEFT JOIN categories c ON r.Category_id = c.Category_id
        LEFT JOIN cuisine cu ON r.Cuisine_id = cu.Cuisine_id
        LEFT JOIN dietary d ON r.Dietary_Id = d.Dietary_Id
        LEFT JOIN difficulty di ON r.Difficulty_id = di.Difficulty_id
        WHERE r.Recipe_title LIKE ? 
        OR r.Recipe_Description LIKE ? 
        OR c.Category_name LIKE ? 
        OR cu.Cuisine_name LIKE ?
        OR d.Dietary_name LIKE ? 
        OR di.Difficulty_level LIKE ?
    ";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        // Handle error in preparation
        echo "Error preparing the SQL statement.";
        exit;
    }

    $searchTerm = '%' . $searchQuery . '%';
    $stmt->bind_param('ssssss', $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();

    $result = $stmt->get_result();

    // Check if there are any results
    if ($result->num_rows > 0) {
        while ($recipe = $result->fetch_assoc()) {
            ?>
            <div class="col-md-4 mb-4">
                <div class="card recipe-card">
                    <img src="assets/upload_recipe/<?php echo htmlspecialchars($recipe['recipe_image']); ?>" class="img-fluid rounded" alt="Recipe Image">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($recipe['Recipe_title']); ?></h5>
                        <a href="recipe_details.php?recipe_id=<?php echo $recipe['Recipe_id']; ?>" class="btn btn-pink">Read More</a>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<p>No recipes found for '$searchQuery'.</p>";
    }
} else {
    echo "<p>Please enter a search term.</p>";
}

$conn->close();
?>
