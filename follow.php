<?php
session_start();
include 'classes/db.php'; // Your database connection

// Check if the user is logged in
if (!isset($_SESSION['uid'])) {
    echo json_encode(["status" => "error", "message" => "You need to be logged in to follow/unfollow."]);
    exit;
}

$loggedInUserId = $_SESSION['uid']; // Logged-in user's ID
$followeeId = isset($_POST['followee_id']) ? $_POST['followee_id'] : null;
$action = isset($_POST['action']) ? $_POST['action'] : null;

// Validate the input
if (!$followeeId || !$action) {
    echo json_encode(["status" => "error", "message" => "Invalid follow action."]);
    exit;
}

// Debugging: Check if variables are being passed correctly
error_log("LoggedInUserId: $loggedInUserId, FolloweeId: $followeeId, Action: $action");

// Prevent users from following themselves
if ($loggedInUserId == $followeeId) {
    echo json_encode(["status" => "error", "message" => "You cannot follow yourself."]);
    exit;
}

// If action is follow, insert the follow into the database
if ($action == 'follow') {
    // Check if already following
    $checkFollowQuery = "SELECT * FROM user_followers WHERE follower_id = ? AND followee_id = ?";
    $stmt = $conn->prepare($checkFollowQuery);
    $stmt->bind_param("ii", $loggedInUserId, $followeeId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "You are already following this user."]);
        exit;
    }

    // Insert the follow
    $query = "INSERT INTO user_followers (follower_id, followee_id, follow_date) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $loggedInUserId, $followeeId);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "You are now following this user."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error following this user."]);
    }
}
// If action is unfollow, delete the follow from the database
elseif ($action == 'unfollow') {
    // Check if already not following
    $checkFollowQuery = "SELECT * FROM user_followers WHERE follower_id = ? AND followee_id = ?";
    $stmt = $conn->prepare($checkFollowQuery);
    $stmt->bind_param("ii", $loggedInUserId, $followeeId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        echo json_encode(["status" => "error", "message" => "You are not following this user."]);
        exit;
    }

    // Delete the follow
    $query = "DELETE FROM user_followers WHERE follower_id = ? AND followee_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $loggedInUserId, $followeeId);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "You have unfollowed this user."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error unfollowing this user."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid action."]);
}

?>
