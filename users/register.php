<?php
session_start();
include "../classes/db.php";

$errors = []; // Initialize an empty array to collect errors

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    // Sanitize inputs
    $fname = trim($_POST['fname']);
    $sname = trim($_POST['sname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $cpass = $_POST['cpass'];
    $phone = trim($_POST['phone']);

    // Validation
    if (empty($fname) || empty($sname) || empty($email) || empty($password) || empty($cpass) || empty($phone)) {
        $errors[] = "All fields are required.";
    }

    if (strlen($fname) < 3) $errors[] = "First name must have at least 3 characters.";
    if (strlen($sname) < 3) $errors[] = "Last name must have at least 3 characters.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";
    
    // Check for existing email
    $stmt = $conn->prepare("SELECT Email FROM users WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) $errors[] = "Email is already registered.";
    $stmt->close();

    if (!preg_match("/^[0-9]{11}$/", $phone)) $errors[] = "Phone number must be 11 digits.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = "Password must include an uppercase letter, a number, and a special character.";
    }
    if ($password !== $cpass) $errors[] = "Passwords do not match.";

    // Profile Picture Upload
    $profile_picture_path = NULL; // Default to NULL if no image is uploaded
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/profile_images/';
        $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
        $fileName = $_FILES['profile_picture']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExtension, $allowedExtensions)) {
            if ($_FILES['profile_picture']['size'] <= 5 * 1024 * 1024) { // Max 5MB
                $newFileName = uniqid('profile_', true) . '.' . $fileExtension;
                $destPath = $uploadDir . $newFileName;

                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $profile_picture_path = $newFileName;
                } else {
                    $errors[] = "Error uploading profile picture.";
                }
            } else {
                $errors[] = "Profile picture size exceeds 5MB.";
            }
        } else {
            $errors[] = "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
        }
    }

    // If no errors, proceed with registration
    if (empty($errors)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT); // Hash password
        $stmt = $conn->prepare("INSERT INTO users (First_name, Last_name, Email, User_password, Profile_picture, phone) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $fname, $sname, $email, $passwordHash, $profile_picture_path, $phone);

        if ($stmt->execute()) {
            $_SESSION['User_id'] = $conn->insert_id; // Store User ID in session
            $_SESSION['success_message'] = "Register successful! Login";
            header("Location: ../index.php?modal=login"); // Redirect to dashboard
            exit();
        } else {
            $errors[] = "Error: " . $stmt->error;
        }
    }

    // If errors exist, pass them to the session and redirect
    $_SESSION['errors'] = $errors;
    header("Location: ../index.php#registerModal");
    exit();
}

// No need to output form here, as PHP logic is handled above
?>
<style>
    /* General styles */
body {
    font-family: 'Arial', sans-serif;
    background-color: white;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background-color: #f5f5f5;
}

/* Container for the form */
.register-form-container {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    width: 350px;
    padding: 40px;
    animation: fadeIn 0.5s ease-in-out;
}

/* Form header */
h2 {
    text-align: center;
    font-size: 24px;
    margin-bottom: 20px;
    font-weight: 600;
    color: #6a4e23;
    animation: slideIn 0.6s ease-in-out;
}

/* Label and Input */
label {
    font-size: 14px;
    color: #6a4e23;
    margin-bottom: 5px;
    display: block;
}

input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 16px;
    transition: all 0.3s ease;
}

input:focus {
    border-color: #6a4e23;
    outline: none;
    box-shadow: 0 0 5px rgba(106, 78, 35, 0.5);
}

/* Submit button */
button {
    width: 100%;
    padding: 12px;
    background-color: #6a4e23;
    border: none;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    border-radius: 4px;
}

button:hover {
    background-color: #8c6339;
}

/* Animation Effects */
@keyframes fadeIn {
    0% {
        opacity: 0;
        transform: translateY(-20px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideIn {
    0% {
        transform: translateX(-100px);
        opacity: 0;
    }
    100% {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Effect when input is focused */
input:focus + label {
    font-weight: bold;
    color: #6a4e23;
}

</style>
<div class="register-form-container">
  <form action="register.php" method="POST" enctype="multipart/form-data" class="register-form">
    <h2>Create an Account</h2>
    
    <label for="fname">First Name</label>
    <input type="text" id="fname" name="fname" required>
    
    <label for="sname">Last Name</label>
    <input type="text" id="sname" name="sname" required>
    
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>
    
    <label for="phone">Phone Number</label>
    <input type="text" id="phone" name="phone" required>
    
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
    
    <label for="cpass">Confirm Password</label>
    <input type="password" id="cpass" name="cpass" required>
    
    <label for="profile_picture">Profile Picture</label>
    <input type="file" id="profile_picture" name="profile_picture">
    
    <button type="submit" name="register">Register</button>
  </form>
</div>
