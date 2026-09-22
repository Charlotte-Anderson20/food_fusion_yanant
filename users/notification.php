<?php
// Include the database connection
include("../classes/db.php");
session_start();

// Check if user is logged in
if (!isset($_SESSION['uid'])) {
    header("Location: login.php"); // Redirect to login if user is not logged in
    exit;
}

$uid = $_SESSION['uid']; // Get the logged-in user's ID

// Query to get notifications for the user (recipe creator)
$query = "SELECT * FROM notifications WHERE User_id = ? ORDER BY Created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $uid); // Assuming $uid is the logged-in user ID (recipe creator)
$stmt->execute();
$result = $stmt->get_result();

// Check if there are any notifications
if ($result->num_rows > 0) {
    echo '<div class="container mt-4">';
    echo '<h3>Your Notifications</h3>';
    while ($notification = $result->fetch_assoc()) {
        // Display basic notification details
        echo '<div class="notification-card mb-3 p-3 border rounded bg-light shadow-sm">';
        echo '<p><strong>' . htmlspecialchars($notification['Notification_type']) . ':</strong> ' . htmlspecialchars($notification['Message']) . '</p>';
        echo '<p><small>Received at: ' . $notification['Created_at'] . '</small></p>';
        
        // Handle notifications based on type (Like or Comment)
        if ($notification['Notification_type'] == 'Like') {
            // For 'Like' notification, get the user who liked the recipe
            $reactorQuery = "SELECT u.First_name, u.Last_name, u.Profile_picture 
                             FROM users u 
                             JOIN recipe_ratings r ON u.User_id = r.User_id 
                             WHERE r.Recipe_id = ? AND r.User_id != ?";
            $reactorStmt = $conn->prepare($reactorQuery);
            $reactorStmt->bind_param("ii", $notification['Recipe_id'], $uid);
            $reactorStmt->execute();
            $reactorResult = $reactorStmt->get_result();

            if ($reactorResult->num_rows > 0) {
                $reactor = $reactorResult->fetch_assoc();
                $profileImage = !empty($reactor['Profile_picture']) ? '../uploads/profile_images/' . $reactor['Profile_picture'] : 'default-profile.png';
                echo '<div class="d-flex align-items-center">';
                echo '<img src="' . $profileImage . '" alt="Profile" class="rounded-circle" width="50" height="50" style="object-fit: cover; margin-right: 10px;">';
                echo '<strong>' . htmlspecialchars($reactor['First_name']) . ' ' . htmlspecialchars($reactor['Last_name']) . '</strong>';
                echo '</div>';
            }
        } elseif ($notification['Notification_type'] == 'Comment') {
            // For 'Comment' notification, get the comment and the user who commented
            $commentQuery = "SELECT u.First_name, u.Last_name, u.Profile_picture, r.comment 
                             FROM recipe_ratings r
                             JOIN users u ON r.User_id = u.User_id
                             WHERE r.Recipe_id = ? AND r.User_id != ? AND r.comment IS NOT NULL";
            $commentStmt = $conn->prepare($commentQuery);
            $commentStmt->bind_param("ii", $notification['Recipe_id'], $uid);
            $commentStmt->execute();
            $commentResult = $commentStmt->get_result();

            if ($commentResult->num_rows > 0) {
                $comment = $commentResult->fetch_assoc();
                $profileImage = !empty($comment['Profile_picture']) ? '../uploads/profile_images/' . $comment['Profile_picture'] : 'default-profile.png';
                echo '<div class="d-flex align-items-center">';
                echo '<img src="' . $profileImage . '" alt="Profile" class="rounded-circle" width="50" height="50" style="object-fit: cover; margin-right: 10px;">';
                echo '<strong>' . htmlspecialchars($comment['First_name']) . ' ' . htmlspecialchars($comment['Last_name']) . '</strong>';
                echo '</div>';
                echo '<p><strong>Comment:</strong> ' . htmlspecialchars($comment['comment']) . '</p>';
            }
        }

        // End notification card
        echo '</div>';
    }
    echo '</div>';
} else {
    echo '<p>No new notifications.</p>';
}

// Mark notifications as read when the user views them
$query = "UPDATE notifications SET Status = 'read' WHERE User_id = ? AND Status = 'unread'";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $uid); // Assuming $uid is the logged-in user ID (recipe creator)
$stmt->execute();
?>


<style>
    /* Container for notifications */
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        font-family: 'Arial', sans-serif;
    }

    /* Heading for the notifications section */
    .container h3 {
        text-align: center;
        font-size: 28px;
        color: #333;
        margin-bottom: 30px;
    }

    /* Notification card styling */
    .notification-card {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        padding: 20px;
        margin-bottom: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* Hover effect for notification cards */
    .notification-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    /* Profile image */
    .notification-card img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 50%;
        margin-right: 15px;
    }

    /* Flex container for reactor info */
    .d-flex {
        display: flex;
        align-items: center;
    }

    /* Notification message */
    .notification-card p {
        color: #555;
        font-size: 16px;
        margin: 5px 0;
    }

    /* Styling for notification type */
    .notification-card strong {
        font-weight: bold;
        color: #007bff; /* Blue for notification type */
    }

    /* Styling for notification time */
    .notification-card small {
        font-size: 12px;
        color: #888;
        margin-top: 10px;
    }

    /* Read notification style */
    .notification-card.read {
        background-color: #f7f7f7;
    }

    /* Unread notification border */
    .notification-card.unread {
        border-left: 5px solid #28a745;
    }

    /* Specific styling for Like notifications */
    .notification-card.Like {
        background-color: #e7f9e6;
    }

    /* Specific styling for Comment notifications */
    .notification-card.Comment {
        background-color: #f8d7da;
    }

    /* Responsive design for smaller screens */
    @media (max-width: 768px) {
        .notification-card {
            padding: 15px;
        }
        .notification-card img {
            margin-right: 10px;
        }
        .notification-card p {
            font-size: 14px;
        }
        .notification-card small {
            font-size: 11px;
        }
    }
</style>
