<?php
// nutrition.php
include 'classes/db.php';

// Get Recipe_id from the URL
if (isset($_GET['recipe_id'])) {
    $recipe_id = intval($_GET['recipe_id']);

    // Fetch recipe title and nutrition data
    $query = "SELECT r.Recipe_title, n.calories, n.protein, n.fat, n.carbohydrates, n.fiber, n.sugar, n.sodium
              FROM recipes r
              JOIN nutrition n ON r.Recipe_id = n.Recipe_id
              WHERE r.Recipe_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $recipe_title = $data['Recipe_title'];
        $nutrition = $data;
    } else {
        die("No nutrition information found for this recipe.");
    }
} else {
    die("Invalid Recipe ID.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #fff4f6;
        color: #333;
    }
    h2 {
        color: #ff69b4;
        font-weight: bold;
    }
    .table {
        background-color: #ffffff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }
    .table-hover tbody tr:hover {
        background-color: #ffe4f2;
        transition: background-color 0.3s ease;
    }
    .alert {
        margin-top: 20px;
    }
</style>

<body>
<body style="background-color: #fff4f6; font-family: Arial, sans-serif;">
<div class="container mt-5">
    <h2 class="text-center mb-4"><?= htmlspecialchars($recipe_title) ?> - Nutrition Information</h2>
    <table class="table table-bordered table-hover table-striped">
        <thead class="table-dark">
            <tr>
                <th>Calories (kcal)</th>
                <th>Protein (g)</th>
                <th>Fat (g)</th>
                <th>Carbohydrates (g)</th>
                <th>Fiber (g)</th>
                <th>Sugar (g)</th>
                <th>Sodium (mg)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= $nutrition['calories'] ?></td>
                <td><?= $nutrition['protein'] ?></td>
                <td><?= $nutrition['fat'] ?></td>
                <td><?= $nutrition['carbohydrates'] ?></td>
                <td><?= $nutrition['fiber'] ?></td>
                <td><?= $nutrition['sugar'] ?></td>
                <td><?= $nutrition['sodium'] ?></td>
            </tr>
        </tbody>
    </table>
</div>
</body>
</html>