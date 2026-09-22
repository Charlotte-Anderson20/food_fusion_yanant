<?php
include("classes/db.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Privacy Policy</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



  <!-- Custom CSS for Styling -->
  <style>

    /* General Styling */
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f7f4ef;
    color: #4b3832;
    margin: 0;
    padding: 0;
}


/* Use Google Fonts for a more elegant and calm font style */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600;700&display=swap');

     

/* Container for Privacy Policy */
.privacy-policy-container {
    padding: 40px;
    max-width: 900px;
    margin: 0 auto;
    background-color: transparent; /* Remove background */
    border-radius: 0; /* Remove rounded corners */
    box-shadow: none; /* Remove any shadow */
    font-family: 'Georgia', serif;
    color: #6c4f3d;
}


/* Title Styling */
.privacy-policy-title {
    font-size: 2.5em;
    color: #6c4f3d;  /* Woody color for title */
    text-align: center;
    margin-bottom: 20px;
    font-weight: bold;
}

/* Last Updated Text */
.last-updated {
    text-align: center;
    font-size: 1.1em;
    color: #6c4f3d;
    margin-bottom: 30px;
}

/* Section Headers */
h3 {
    font-size: 1.8em;
    color: #6c4f3d;  /* Woody color */
    margin-top: 40px;
    padding-bottom: 5px;
    border-bottom: 2px solid #6c4f3d;
}

/* Paragraph Text */
p {
    font-size: 1.2em;
    color: #6c4f3d;
    margin-bottom: 20px;
}

/* Links Styling */
a {
    color: #6c4f3d;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

/* List Styling */
ul {
    list-style-type: none;
    padding-left: 0;
}

ul li {
    font-size: 1.2em;
    color: #6c4f3d;
    margin-bottom: 10px;
}

ul li i {
    color: #6c4f3d;
    margin-right: 10px;
}


/* Address Section */
address {
    font-style: normal;
    color: #6c4f3d;
    margin-top: 10px;
}

/* Icons */
.bi {
    margin-right: 10px;
}

  </style>
</head>
<body>
   

 
<!-- Navigation Bar -->
<?php include "includes/nav.php" ?>



<!-- Privacy Policy Content -->
<div class="privacy-policy-container">
    <h1 class="privacy-policy-title"><i class="bi bi-shield-lock"></i> Privacy Policy</h1>
    <p class="last-updated">Last updated: [26.1.2025]</p>

    <p>Your privacy is important to us. This Privacy Policy document explains the types of personal information that is collected and recorded by LetsCook and how we use it.</p>

    <h3><i class="bi bi-person"></i> 1. Information We Collect</h3>
    <p>We collect personal information from users when they visit our website, register an account, or interact with our services. This may include:</p>
    <ul>
        <li><i class="bi bi-person"></i> Name</li>
        <li><i class="bi bi-envelope"></i> Email address</li>
        <li><i class="bi bi-telephone"></i> Phone number</li>
        <li><i class="bi bi-cookie"></i> Cookies and usage data</li>
    </ul>

    <h3><i class="bi bi-tools"></i> 2. How We Use Your Information</h3>
    <p>We use the information we collect to:</p>
    <ul>
        <li><i class="bi bi-check-circle"></i> Provide and personalize our services.</li>
        <li><i class="bi bi-chat-dots"></i> Communicate with you about your account or our services.</li>
        <li><i class="bi bi-bar-chart"></i> Improve our website and services.</li>
        <li><i class="bi bi-clipboard"></i> Comply with legal obligations and resolve disputes.</li>
    </ul>

    <h3><i class="bi bi-broadcast"></i> 3. Cookies and Tracking Technologies</h3>
    <p>We use cookies to enhance your experience on our website. Cookies are small files that are stored on your device and help us track usage, preferences, and website interactions. By using our website, you consent to our use of cookies. For more information, please read our <a href="cookie_policy.php" class="cookie-policy-link">Cookie Policy</a>.</p>

    <h3><i class="bi bi-people"></i> 4. Sharing Your Information</h3>
    <p>We do not sell or rent your personal data to third parties. However, we may share your information with trusted third-party service providers who assist in operating our website and providing services to you. These third parties are obligated to protect your information in a manner consistent with our privacy policy.</p>

    <h3><i class="bi bi-shield-check"></i> 5. Security of Your Information</h3>
    <p>We take reasonable precautions to protect the security of your personal information, including using secure servers, encryption, and other safety measures. However, no method of transmission over the internet is 100% secure, so we cannot guarantee the absolute security of your data.</p>

    <h3><i class="bi bi-person-check"></i> 6. Your Rights</h3>
    <p>Depending on your location, you may have the right to access, correct, delete, or object to the processing of your personal information. If you wish to exercise any of these rights, please contact us at <a href="mailto:support@letscook.com" class="contact-link">support@letscook.com</a>.</p>

    <h3><i class="bi bi-arrow-repeat"></i> 7. Changes to This Privacy Policy</h3>
    <p>We may update this Privacy Policy from time to time. When we make changes, we will update the "Last updated" date at the top of this page. We encourage you to review this policy periodically to stay informed about how we are protecting your information.</p>

    <h3><i class="bi bi-envelope"></i> 8. Contact Us</h3>
    <p>If you have any questions or concerns about this Privacy Policy, please contact us at:</p>
    <address>
        <i class="bi bi-house"></i> Food Fusion<br>
        <i class="bi bi-envelope"></i> Email: <a href="mailto:junopark@foodfusion.com" class="contact-links">junopark@foodfusion.com</a><br>
        <i class="bi bi-geo-alt"></i> Address: [USA]
    </address>
</div>



 <?php include "includes/footer.php"?>

  <!-- Bootstrap JS and custom JS for cookie consent functionality -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
