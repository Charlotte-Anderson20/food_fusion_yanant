<?php
header('Content-Type: application/json');
$input = json_decode(file_get_contents("php://input"), true);

if (isset($input['item_id'])) {
    $itemId = $input['item_id'];

    include('classes/db.php'); // Database connection

    // Load comments for the specific tip or experience, including the profile picture
    $stmt = $conn->prepare("SELECT c.comment_text, u.First_name, u.Last_name, u.Profile_picture
                            FROM comments c 
                            JOIN users u ON c.user_id = u.User_id 
                            WHERE c.item_id = ? 
                            ORDER BY c.created_at DESC");
    $stmt->bind_param("i", $itemId);
    $stmt->execute();
    $result = $stmt->get_result();

    $comments = [];
    while ($row = $result->fetch_assoc()) {
        $profilePicturePath = !empty($row['Profile_picture']) ? '../uploads/profile_images/' . basename($row['Profile_picture']) : '../uploads/profile_images/default-profile.jpg';

        $comments[] = [
            'username' => $row['First_name'] . ' ' . $row['Last_name'],
            'comment_text' => $row['comment_text'],
            'profile_picture' => $profilePicturePath
        ];
    }

    echo json_encode(["status" => "success", "comments" => $comments]);

    $stmt->close();
} else {
    echo json_encode(["status" => "error"]);
}
?>
