<?php
$servername = "localhost";
$username = "root"; // Change to your database username
$password = ""; // Change to your database password
$dbname = "food_fusion_yanant"; // Change to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set some connection parameters to avoid timeouts
$conn->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);

// Set the character set to avoid encoding issues
if (!$conn->set_charset("utf8mb4")) {
    die("Error loading character set utf8mb4: " . $conn->error);
}

// Check if the server connection is still valid
if (!$conn->ping()) {
    // Reconnect if the server connection is lost
    if (!$conn->real_connect($servername, $username, $password, $dbname)) {
        die("Reconnection failed: " . $conn->connect_error);
    }
}

// echo "Connected successfully";
?>
