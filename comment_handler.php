<?php
header('Content-Type: application/json');
$input = json_decode(file_get_contents("php://input"), true);

if (isset($input['comment_text']) && isset($input['item_id']) && isset($input['user_id'])) {
    $commentText = $input['comment_text'];
    $itemId = $input['item_id'];
    $userId = $input['user_id'];

    include('classes/db.php'); // Database connection

    // Insert the comment into the comments table
    $stmt = $conn->prepare("INSERT INTO comments (comment_text, item_id, user_id) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $commentText, $itemId, $userId);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error"]);
}
?>
