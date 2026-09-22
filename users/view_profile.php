<?php
session_start();
include("../classes/db.php"); // Database connection

// Ensure the user is logged in
if (!isset($_SESSION['uid'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

$user_id = $_SESSION['uid']; // Get the logged-in user's ID

// Query to fetch the profile picture
$query = "SELECT Profile_picture FROM users WHERE User_id = ?";
if ($stmt = $conn->prepare($query)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($profile_picture);
    $stmt->fetch();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile Picture</title>
    <style>

                /* General Styles */
 body {
     font-family: 'Poppins', sans-serif;
     background-color: #f9f9f9;
     color: #333;
 }
 
 * {
     box-sizing: content-box; /* Ensures no border-box model is applied */
 }
 
 
 h3, h4, h5 {
     font-family: 'Merriweather', serif;
     font-weight: 600;
     color: #333;
 }

/* USER PROFILE STYLES */
.user-profile {
    display: flex;
    align-items: center;
    cursor: pointer;
    transition: transform 0.3s ease;
    position: relative;
}

.user-profile:hover {
    transform: scale(1.05);
}

.user-image img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 15px;
    transition: border 0.3s ease;
    border: 2px solid transparent;
}

.user-profile:hover .user-image img {
    border-color: #ff69b4; /* Pink border on hover */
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

        

        /* Profile Container */
/* Centered Profile Card */
.profile-card {
    width: 280px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    text-align: center;
    padding: 20px;
    margin: 50px auto;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Subtle Hover Effect */
.profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}

/* Profile Image */
.profile-image img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid rgb(105, 225, 255); /* Soft pink border */
    padding: 5px;
    background: white;
}

/* Profile Details */
.profile-details h2 {
    font-family: 'Merriweather', serif;
    font-size: 20px;
    margin: 15px 0 5px;
    color: #333;
}

.profile-details .message {
    font-size: 14px;
    color: #777;
    font-family: 'Poppins', sans-serif;
}


/* No Profile Message */
.message {
    font-size: 18px;
    color: #777;
    margin-top: 10px;
    font-family: 'Poppins', sans-serif;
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
                                <a href="view_profile.php"><i class="bi bi-image-fill"></i> View Profile</a>
                                <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                            </div>
                        </div>
                    </nav>
                </div>


                <div class="profile-card">
    <div class="profile-image">
        <?php if ($profile_picture): ?>
            <img src="../uploads/profile_images/<?php echo htmlspecialchars($profile_picture); ?>" 
                 alt="Profile Picture">
        <?php else: ?>
            <img src="../uploads/profile_images/default.jpg" alt="Default Profile Picture">
        <?php endif; ?>
    </div>
    <div class="profile-details">
        <h2>Your Profile</h2>
        <p class="message">This is your current profile picture.</p>
    </div>
</div>


</body>
<script>


        function toggleDropdown() {
        const dropdown = document.getElementById('profile-dropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }
    </script>
</html>
