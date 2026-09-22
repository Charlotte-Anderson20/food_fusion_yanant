<?php
session_start();
include "../includes/image_upload_code.php";
require("../classes/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    if (isset($_POST['email']) && isset($_POST['password']) && !empty($_POST['password'])) {
        $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
        $password = trim(mysqli_real_escape_string($conn, $_POST['password']));

        if (isset($_SESSION["locked"])) {
            $difference = time() - $_SESSION["locked"];
            if ($difference > 180) {
                unset($_SESSION["locked"]);
                unset($_SESSION["Failed_attempts"]);
            } else {
                $_SESSION['error_message'] = "Your account is locked. Please try again later.";
                header("Location: ../index.php?modal=login"); // Redirect back to the modal
                exit();
            }
        }

        if (!isset($_SESSION["locked"])) {
            $query = "SELECT * FROM users WHERE Email = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();

                if (password_verify($password, $row['User_password'])) {
                    $_SESSION["Failed_attempts"] = 0;
                    $_SESSION['uid'] = $row['User_id'];
                    $_SESSION['email'] = $row['Email'];
                    $_SESSION['profile_image'] = $row['Profile_picture'];
                    // Set success message
                    $_SESSION['success_message'] = "Login successful! Welcome to your dashboard.";
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $_SESSION["Failed_attempts"] = ($_SESSION["Failed_attempts"] ?? 0) + 1;

                    if ($_SESSION["Failed_attempts"] >= 3) {
                        $_SESSION["locked"] = time();
                        $_SESSION['error_message'] = "Too many failed login attempts. Your account is locked for 3 minutes.";
                    } else {
                        $_SESSION['error_message'] = "Incorrect password!";
                    }
                    header("Location: ../index.php?modal=login");
                    exit();
                }
            } else {
                $_SESSION['error_message'] = "No user found with that email address.";
                header("Location: ../index.php?modal=login");
                exit();
            }
        }
    } else {
        $_SESSION['error_message'] = "Both email and password are required.";
        header("Location: ../index.php?modal=login");
        exit();
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <form action="" method="POST">
                <h2>Login</h2>
                <?php if (isset($error_message)): ?>
                    <p class="error-message"><?php echo $error_message; ?></p>
                <?php endif; ?>

                <!-- Email Input -->
                <div class="input-box">
                    <i class="bi bi-envelope-plus-fill"></i>
                    <input type="email" name="email" placeholder="Email" required />
                </div>

                <!-- Password Input -->
                <div class="input-box">
                    <i class="bi bi-person-lock"></i> <!-- Lock icon -->
                    <input type="password" name="password" id="password" placeholder="Password" required />
                    <i class="bi bi-eye" id="togglePassword" style="cursor: pointer;"></i> <!-- Eye icon -->
                </div>

                <!-- Submit Button -->
                <div class="button">
                    <input type="submit" class="btn" name="login" value="Login" />
                </div>

                <!-- Display error message if exists -->
<?php if (isset($error_message)) { echo "<p>$error_message</p>"; } ?>


                <!-- Group Links -->
                <div class="group">
                <span><a href="#">Forgot Password?</a></span>
                <span><a href="register.php">Don't have an account? Register Now!</a></span>
                <span><a href="../landing.php">Home</a><i class="bi bi-house-heart-fill"></i></span>
            </div>


                <!-- Social Media Icons -->
                <div class="social-media-icons">
                    <h4>Follow us on:</h4>
                    <div class="social-icons">
                        <a href="https://www.facebook.com" target="_blank">
                            <img src="images/facebook.png" alt="Facebook" />
                        </a>
                        <a href="https://www.twitter.com" target="_blank">
                            <img src="images/twitter.png" alt="Twitter" />
                        </a>
                        <a href="https://www.instagram.com" target="_blank">
                            <img src="images/instagram.png" alt="Instagram" />
                        </a>
                        <a href="https://www.linkedin.com" target="_blank">
                            <img src="images/linkedin.png" alt="LinkedIn" />
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordField = document.getElementById('password');
            const icon = this;
            if (passwordField.type === "password") {
                passwordField.type = "text";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            } else {
                passwordField.type = "password";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            }
        });
    </script>
</body>
</html>
