<?php
session_start(); // Start the session

if (isset($_SESSION['uid'])) {
    $user_id = $_SESSION['uid']; // Get the user ID from the session

    // Include database connection
    include("../classes/db.php");

    // Fetch the user's details
    $sql = "SELECT First_name, Last_name, Email, phone, profile_picture FROM users WHERE User_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $first_name = $user['First_name'];
    $last_name = $user['Last_name'];
    $email = $user['Email'];
    $phone = $user['phone'];
    $profile_picture = $user['profile_picture'] ?: 'default.jpg'; // Default image if none is set

} else {
    header("Location: login.php");
    exit;
}

// Handle the form submission for profile details update (name, email, phone, profile picture)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input fields
    $new_first_name = trim($_POST['first_name']);
    $new_last_name = trim($_POST['last_name']);
    $new_email = trim($_POST['email']);
    $new_phone = trim($_POST['phone']);

    // Update user details (name, email, phone)
    $sql_update_user = "UPDATE users SET First_name = ?, Last_name = ?, Email = ?, phone = ? WHERE User_id = ?";
    $stmt_update_user = $conn->prepare($sql_update_user);
    $stmt_update_user->bind_param("ssssi", $new_first_name, $new_last_name, $new_email, $new_phone, $user_id);

    if ($stmt_update_user->execute()) {
        $_SESSION['update_success'] = "Profile updated successfully!";
    } else {
        echo "Error: Could not update profile details.";
    }

    // Handle the profile picture upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        // File properties
        $file_name = $_FILES['profile_picture']['name'];
        $file_tmp_name = $_FILES['profile_picture']['tmp_name'];
        $file_size = $_FILES['profile_picture']['size'];
        $file_error = $_FILES['profile_picture']['error'];

        // Get file extension
        $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Define allowed file types
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        // Define maximum file size (5MB)
        $max_file_size = 5 * 1024 * 1024;

        // Upload directory
        $upload_dir = "../uploads/profile_images/";

        // Generate unique file name to avoid conflicts
        $unique_file_name = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $upload_dir . $unique_file_name;

        // File validation
        if (!in_array($file_extension, $allowed_extensions)) {
            echo "Error: Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
            exit;
        }

        if ($file_size > $max_file_size) {
            echo "Error: File size exceeds the maximum limit of 5MB.";
            exit;
        }

        // Attempt to move the uploaded file to the target directory
        if (move_uploaded_file($file_tmp_name, $target_file)) {
            // File uploaded successfully
            $uploaded_file_path = $unique_file_name; // This is the file name to save in the database

            // Save the path in the database for the current user
            $sql_update_picture = "UPDATE users SET Profile_picture = ? WHERE User_id = ?";
            $stmt_update_picture = $conn->prepare($sql_update_picture);
            $stmt_update_picture->bind_param("si", $uploaded_file_path, $user_id);

            if ($stmt_update_picture->execute()) {
                $_SESSION['update_success'] = "Profile picture updated successfully!";
            } else {
                echo "Error: Could not update the profile picture in the database.";
            }
        } else {
            echo "Error: Failed to upload the file. Please try again.";
        }
    }
    header("Location: edit_profile.php"); // Redirect to reload page and show updated profile
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <!-- <link rel="stylesheet" href="../assets/css/dashboard.css"> -->
    <link rel="stylesheet" href="../assets/css/editprofile.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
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

            <div class="content">
                <!-- Success Message Display -->
               <!-- Success Message Display -->
<?php if (isset($_SESSION['update_success'])): ?>
    <div class="alert alert-success" id="successMessage">
        <?php echo $_SESSION['update_success']; ?>
    </div>
    <?php unset($_SESSION['update_success']); ?>
<?php endif; ?>

                <div class="edit-profile-card">
                    <h2>Edit Profile</h2>
                    <form action="edit_profile.php" method="POST" enctype="multipart/form-data">
                        <div class="input-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($first_name); ?>" required>
                        </div>
                        <div class="input-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($last_name); ?>" required>
                        </div>
                        <div class="input-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>
                        <div class="input-group">
                            <label for="phone">Phone</label>
                            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>
                        </div>
                        <div class="input-group">
                            <label for="profile_picture">Profile Picture</label>
                            <input type="file" id="profile_picture" name="profile_picture" accept="image/*" onchange="previewImage(event)">
                            <div class="profile-preview">
                                <img src="<?php echo isset($profile_picture) && $profile_picture ? '../uploads/profile_images/'.$profile_picture : '../uploads/profile_images/default.jpg'; ?>" alt="Profile Image" id="profilePreview" class="rounded-circle">
                            </div>
                        </div>
                        <button type="submit" class="save-btn">Save Changes</button>
                    </form>
                </div>
            </div>

            <script>
        function toggleDropdown() {
        const dropdown = document.getElementById('profile-dropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }

    function previewImage(event) {
    const file = event.target.files[0];
    const reader = new FileReader();

    reader.onload = function(e) {
        const preview = document.getElementById('profilePreview');
        preview.src = e.target.result;
    }

    if (file) {
        reader.readAsDataURL(file);
    }
}



</script>

<script>
// Check if the success message is displayed
window.onload = function() {
    var successMessage = document.getElementById('successMessage');
    if (successMessage) {
        // Hide the success message after 3 seconds (3000 milliseconds)
        setTimeout(function() {
            successMessage.style.display = 'none';
        }, 3000);
    }
}
</script>
        </div>
    </div>
</div>
</body>
</html>
