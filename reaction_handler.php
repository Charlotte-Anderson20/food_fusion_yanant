<?php
// Ensure that the request is coming in as POST and JSON data
header('Content-Type: application/json');
$input = json_decode(file_get_contents("php://input"), true);

// Check if data is received correctly
if (isset($input['reaction']) && isset($input['id']) && isset($input['user_id'])) {
    $reaction = $input['reaction'];
    $id = $input['id'];  // Tip or Experience ID
    $user_id = $input['user_id'];  // User ID from session

    // Your database connection
    include('classes/db.php');  // Make sure to include your DB connection

    // Prepare and execute query based on the type of reaction
    // You should have a reactions table to store this information
    $stmt = $conn->prepare("INSERT INTO reactions (reaction_type, item_id, user_id) VALUES (?, ?, ?)");
    $stmt->bind_param('sii', $reaction, $id, $user_id);  // 'sii' means string, integer, integer
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(["status" => "success", "message" => "Reaction saved successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to save reaction"]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid data received"]);
}
?>
