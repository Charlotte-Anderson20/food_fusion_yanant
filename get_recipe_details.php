<?php
// Include database connection
include('classes/db.php');

// Get the Recipe_id from the POST request
$requestPayload = file_get_contents("php://input");
$data = json_decode($requestPayload, true);
$recipe_id = $data['Recipe_id'] ?? null;

if ($recipe_id) {
    // Query to fetch recipe details from the community_cookbook table
    $stmt = $conn->prepare("
        SELECT 
            cc.Recipe_Title,
            cc.recipe_image,
            cc.Recipe_Description,
            cc.prepare_time,
            cc.cooking_time,
            cc.yields,
            c.Category_name AS Category,
            cu.Cuisine_type AS Cuisine,
            d.Dietary_pref AS Dietary,
            di.Difficulty_level AS Difficulty
        FROM community_cookbook cc
        LEFT JOIN categories c ON cc.Category_id = c.Category_id
        LEFT JOIN cuisine cu ON cc.Cuisine_id = cu.Cuisine_id
        LEFT JOIN dietary d ON cc.Dietary_Id = d.Dietary_Id
        LEFT JOIN difficulty di ON cc.Difficulty_id = di.Difficulty_id
        WHERE cc.Recipe_id = ?
    ");
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $recipeDetails = $result->fetch_assoc();
        // Debugging: Check the fetched details
        error_log(print_r($recipeDetails, true)); // Log data to PHP error log
        echo json_encode($recipeDetails);
    } else {
        echo json_encode(['error' => 'No recipe found']);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
