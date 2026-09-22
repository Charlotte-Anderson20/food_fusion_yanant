<?php
session_start();
include('../classes/db.php');

if (!isset($_SESSION['uid'])) {
    echo "You are not logged in.";
    exit();
}

$user_id = $_SESSION['uid'];

// Fetch comments and user details for the user's recipes
$sql_comments = "
SELECT rr.comment, rr.created_at, r.Recipe_title, u.First_name, u.Last_name, u.Profile_picture
FROM recipe_ratings rr
JOIN recipes r ON rr.Recipe_id = r.Recipe_id
JOIN users u ON rr.User_id = u.User_id
WHERE r.User_id = ? AND rr.comment IS NOT NULL
";

$stmt_comments = $conn->prepare($sql_comments);
$stmt_comments->bind_param("i", $user_id);
$stmt_comments->execute();
$result_comments = $stmt_comments->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Comments</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(to right, #f9f6f2, #fdfdfd);
    color: #444;
    margin: 0;
    padding: 20px;
}

/* Section Title */
.section-title {
    text-align: center;
    font-size: 28px;
    font-weight: 700;
    color: #6a4e23;
    margin-bottom: 25px;
}

/* Comments Container */
.comments-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    max-width: 1200px;
    margin: 0 auto;
}

/* Comment Card */
.comment-card {
    width: 32%;
    background: #fff;
    border-radius: 14px;
    padding: 18px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    overflow: hidden;
    border-top: 4px solid #d4a373;
}

.comment-card:hover {
    transform: translateY(-6px);
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.15);
}

/* Comment Header */
.comment-header {
    display: flex;
    align-items: center;
    margin-bottom: 12px;
}

.comment-user-image {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #d4a373;
    margin-right: 12px;
}

.comment-user-info {
    display: flex;
    flex-direction: column;
}

.comment-user-name {
    font-weight: 600;
    font-size: 17px;
    color: #3e3e3e;
}

.comment-date {
    font-size: 13px;
    color: #8a7f6f;
}

/* Comment Body */
.recipe-title {
    font-size: 18px;
    font-weight: 600;
    color: #3e4b59;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
}

.recipe-title i {
    margin-right: 6px;
    color: #d4a373;
}

.comment-text {
    font-size: 15px;
    color: #555;
    line-height: 1.5;
    background: rgba(212, 163, 115, 0.1);
    padding: 12px;
    border-radius: 8px;
    font-style: italic;
}

/* No Comments */
.no-comments {
    text-align: center;
    font-size: 16px;
    color: #888;
    width: 100%;
}

/* Responsive for smaller screens */
@media screen and (max-width: 1024px) {
    .comment-card {
        width: 48%;
    }
}

@media screen and (max-width: 768px) {
    .comment-card {
        width: 100%;
    }
}

         


         /* Profile dropdown */
         .profile-dropdown {
            position: absolute;
            top: 60px;
            right: 10px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            display: none;
            z-index: 1000;
        }

        .profile-dropdown a {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            color: #555;
            text-decoration: none;
            border-bottom: 1px solid #f1f1f1;
            transition: background-color 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .profile-dropdown a:hover {
            background-color: #f8f9fa;
        }

        .profile-dropdown a:last-child {
            border-bottom: none;
        }

        .profile-dropdown a i {
            margin-right: 10px;
        }

        /* Profile styling */
        .user-profile {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .user-image img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #ddd;
        }

        .user-name {
            font-size: 16px;
            font-weight: 600;
            color: #5f4b3f;
            margin-left: 10px;
            font-family: 'Poppins', sans-serif;
        }

        .table tbody td {
            vertical-align: middle;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 p-0">
                <div class="leftbar">
                    <?php include '../includes/leftbar.php'; ?>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-4 dashboard-content">
                <?php include '../includes/dashprofile.php'; ?>

                <!-- Profile Dropdown -->
                <div class="dashboard-header">
                    <nav class="navbar">
                        <div class="navbar-container position-relative">
                            <div class="user-profile" onclick="toggleDropdown()">
                                <div class="user-image">
                                    <img src="<?php echo isset($profileImage) && $profileImage ? $imagePath : '../uploads/profile_images/default.jpg'; ?>" alt="Profile Image" class="rounded-circle">
                                </div>
                                <span class="user-name ms-2"><?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></span>
                            </div>

                            <div id="profile-dropdown" class="profile-dropdown">
                                <a href="edit_profile.php"><i class="bi bi-pencil-square"></i> Edit Profile</a>
                                <a href="changepassword.php"><i class="bi bi-lock"></i> Change Password</a>
                                <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                            </div>
                        </div>
                    </nav>
                </div>

                <h2 class="section-title">Comments on My Recipes</h2>

<div class="comments-container">
    <?php
    if ($result_comments->num_rows > 0) {
        while ($row = $result_comments->fetch_assoc()) {
            $profile_picture = $row['Profile_picture'] ? "../uploads/profile_images/" . $row['Profile_picture'] : 'https://via.placeholder.com/50';
    ?>
            <div class="comment-card">
                <div class="comment-header">
                    <img src="<?php echo $profile_picture; ?>" alt="User Image" class="comment-user-image">
                    <div class="comment-user-info">
                        <span class="comment-user-name"><?php echo htmlspecialchars($row['First_name'] . ' ' . $row['Last_name']); ?></span>
                        <span class="comment-date"><i class="bi bi-calendar"></i> <?php echo htmlspecialchars($row['created_at']); ?></span>
                    </div>
                </div>
                <div class="comment-body">
                    <h4 class="recipe-title"><i class="bi bi-bookmark-star-fill"></i> <?php echo htmlspecialchars($row['Recipe_title']); ?></h4>
                    <p class="comment-text"><i class="bi bi-chat-left-quote-fill"></i> <?php echo htmlspecialchars($row['comment']); ?></p>
                </div>
            </div>
    <?php
        }
    } else {
        echo "<p class='no-comments'>No comments found.</p>";
    }
    ?>
</div>

</body>

<script>
    function toggleDropdown() {
        const dropdown = document.getElementById('profile-dropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }
</script>
</html>
