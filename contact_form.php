<?php
// Include the database connection
include('classes/db.php'); // Assuming db.php contains the $conn connection variable
session_start();
// Initialize the success and error messages
$successMessage = '';
$errorMessage = '';

// Initialize variables to retain form data
$subject = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data with basic validation
    $subject = trim($_POST['subject']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    // Initialize validation flag
    $isValid = true;

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Invalid email address.";
        $isValid = false;
    }

    // Validate subject
    if (empty($subject) || strlen($subject) < 3) {
        $errorMessage = "Subject must be at least 3 characters.";
        $isValid = false;
    }

    // Validate message
    if (empty($message) || strlen($message) < 10) {
        $errorMessage = "Message must be at least 10 characters.";
        $isValid = false;
    }

    // Proceed with database insertion only if validation passes
    if ($isValid) {
        // Sanitize input for database insertion
        $subject = mysqli_real_escape_string($conn, $subject);
        $email = mysqli_real_escape_string($conn, $email);
        $message = mysqli_real_escape_string($conn, $message);

        // Start session and get the user ID if logged in
        
        $user_id = isset($_SESSION['uid']) ? $_SESSION['uid'] : NULL;  // NULL for guests

        // Prepare the insert query: use NULL for User_id if the user is not logged in
        $sql = "INSERT INTO contact_messages (User_id, email, subject, message_text) 
                VALUES (" . ($user_id ? "'$user_id'" : "NULL") . ", '$email', '$subject', '$message')";

        // Execute the query and handle success or failure
        if (mysqli_query($conn, $sql)) {
            $successMessage = "Your message has been sent successfully!";
            // Clear form values after successful submission
            $subject = '';
            $email = '';
            $message = '';
        } else {
            $errorMessage = "Error: " . mysqli_error($conn);
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<title>Contact Us</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <style>
  


body {
            background-color: #f4efe8; /* Calm woody background */
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        .contact-container {
            max-width: 1000px;
            margin: auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .form-container, .info-container {
            flex: 1 1 45%;
            min-width: 300px;
        }

        h2 {
            text-align: center;
            color: #8a6d3b; /* Woody brown */
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-control:focus {
            border-color: #8a6d3b;
            box-shadow: 0 0 5px rgba(138, 109, 59, 0.7);
        }

        .info-box {
            background-color:rgb(247, 233, 215);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .info-box:hover {
            transform: translateY(-5px);
        }

        .info-box i {
            color: #8a6d3b;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .map-container {
            width: 100%;
            height: 300px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .contact-container {
                flex-direction: column;
            }

            .form-container, .info-container {
                flex: 1 1 100%;
            }
        }
    
    .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
            font-weight: bold;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }

    
    </style>
<body>

<!-- Navigation Bar -->
<?php include "includes/nav.php" ?>

  <!-- Show success or error message -->
  <?php if ($successMessage): ?>
                <div class="alert alert-success" role="alert" id="successMessage">
                    <?= $successMessage ?>
                </div>
            <?php elseif ($errorMessage): ?>
                <div class="alert alert-danger" role="alert" id="errorMessage">
                    <?= $errorMessage ?>
                </div>
            <?php endif; ?>

            <div class="container mt-5">
        <div class="contact-container">
            <!-- Form Section -->
            <div class="form-container">
                <h2>Contact Us</h2>
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject of your message" value="<?php echo htmlspecialchars($subject); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Your email" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="4" placeholder="Your message" value="<?php echo htmlspecialchars($message); ?>" required></textarea>
                    </div>
                    <div class="form-group text-center">
    <button type="submit" class="btn btn-woody btn-lg" style="background-color:rgb(245, 221, 189); border: 2px solidrgb(235, 151, 98); color: #333; font-size: 1.2rem; font-weight: 600; padding: 12px 30px; border-radius: 30px; transition: all 0.3s ease;">Send Message</button>
</div>


                </form>
            </div>

            <!-- Info Section -->
            <div class="info-container">
                <div class="info-box">
                    <i class="fas fa-map-marker-alt"></i>
                    <p><strong>Address:</strong><br> 69B 109X110, New York, U.S</p>
                </div>
                <div class="info-box">
                    <i class="fas fa-phone"></i>
                    <p><strong>Phone:</strong><br> +1 (555) 123-4567</p>
                </div>
                <div class="info-box">
                    <i class="fas fa-envelope"></i>
                    <p><strong>Email:</strong><br> junopark@foodfusion.com</p>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="map-container mt-4">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d24167.135085167543!2d-74.0060157!3d40.7127281!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0x94f7e14baefd0858!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sus!4v1600411706975!5m2!1sen!2sus"
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>



  <script>
        // Check if there are any success or error messages and hide them after 5 seconds
        window.onload = function() {
            setTimeout(function() {
                const successMessage = document.getElementById("successMessage");
                const errorMessage = document.getElementById("errorMessage");
                
                if (successMessage) {
                    successMessage.style.display = 'none';
                }
                if (errorMessage) {
                    errorMessage.style.display = 'none';
                }
            }, 5000); // 5000 milliseconds = 5 seconds
        };
    </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

