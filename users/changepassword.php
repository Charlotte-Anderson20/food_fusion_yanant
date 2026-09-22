<?php
session_start(); // Start the session
include('../classes/db.php'); // Include database connection file

// Check if the user is logged in
if (!isset($_SESSION['uid'])) {
    header("Location: ../login.php");
    exit;
}



$user_id = $_SESSION['uid']; // Get User ID from session

// Fetch user's profile picture and username
$sql = "SELECT Profile_picture, First_name, Last_name FROM users WHERE User_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $profile_picture_path = $row['Profile_picture'] ? $row['Profile_picture'] : "../assets/images/default-profile.png";
    $user_name = $row['First_name'] . ' ' . $row['Last_name'];
} else {
    // Default values in case of any issues fetching data
    $profile_picture_path = "../assets/images/default-profile.png";
    $user_name = "User";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <!-- <link rel="stylesheet" href="../assets/css/leftbar.css"> -->
    <link rel="stylesheet" href="../assets/css/change_password.css">
     <!-- Bootstrap CSS -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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

            
    <div class="content">
    <div class="change-password-card">
        <h2>Change Password</h2>
        <!-- Display error message if it exists -->
        <!-- Display error message if it exists -->
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo $_SESSION['error_message']; ?>
        </div>
        <?php unset($_SESSION['error_message']); // Clear error message after display ?>
    <?php endif; ?>

    <!-- Display success message if it exists -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success" role="alert">
            <?php echo $_SESSION['success_message']; ?>
        </div>
        <?php unset($_SESSION['success_message']); // Clear success message after display ?>
    <?php endif; ?>
        <form action="./classes/change_pass.php" method="POST">
            <div class="input-group">
                <label for="current_pass">Current Password</label>
                <input type="password" id="current_pass" name="current_pass" value="<?php echo isset($current_pass) ? $current_pass : ''; ?>" required>
                <i class="bi bi-eye-slash" id="toggleCurrentPass"></i>
            </div>
            <div class="input-group">
                <label for="new_pass">New Password</label>
                <input type="password" id="new_pass" name="new_pass" value="<?php echo isset($new_pass) ? $new_pass : ''; ?>" required>
                <i class="bi bi-eye-slash" id="toggleNewPass"></i>
            </div>
            <div class="input-group">
                <label for="confirm_pass">Confirm Password</label>
                <input type="password" id="confirm_pass" name="confirm_pass" value="<?php echo isset($confirm_pass) ? $confirm_pass : ''; ?>" required>
            </div>
            <button type="submit" class="save-btn">Save Changes</button>
        </form>
    </div>
</div>


<script>
    function toggleDropdown() {
        var dropdown = document.getElementById("profile-dropdown");
        dropdown.style.display = (dropdown.style.display === "block") ? "none" : "block";
    }

    window.onclick = function(event) {
        if (!event.target.matches('.user-profile') && !event.target.matches('.user-profile *')) {
            var dropdown = document.getElementById("profile-dropdown");
            if (dropdown.style.display === "block") {
                dropdown.style.display = "none";
            }
        }
    }

    document.getElementById('toggleCurrentPass').addEventListener('click', function () {
    const passwordInput = document.getElementById('current_pass');
    const isPasswordVisible = passwordInput.type === 'password';

    passwordInput.type = isPasswordVisible ? 'text' : 'password';
    this.classList.toggle('bi-eye');
    this.classList.toggle('bi-eye-slash');

    
});

document.getElementById('toggleNewPass').addEventListener('click', function () {
    const passwordInput = document.getElementById('new_pass');
    const isPasswordVisible = passwordInput.type === 'password';

    passwordInput.type = isPasswordVisible ? 'text' : 'password';
    this.classList.toggle('bi-eye');
    this.classList.toggle('bi-eye-slash');
});
</script>

</body>
</html>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0-alpha1/js/bootstrap.bundle.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0v8Fqk9d2bS6FJQQY7UyD5hMb+6B5e+tv0g6VAKxIEr6CkI2" crossorigin="anonymous"></script>

