<?php
session_start();
if (!isset($_SESSION['uid'])) {
    echo "You need to log in to submit a cooking tip.";
    exit; // Stop execution if not logged in
}
include("../classes/db.php"); // Assuming db connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cookingTip = mysqli_real_escape_string($conn, $_POST['cooking_tip']); // Escape special characters
    $userId = $_SESSION['uid']; // Get user ID from session

    // Handle file upload
    if (isset($_FILES['tip_image']) && $_FILES['tip_image']['error'] == 0) {
        $imageName = $_FILES['tip_image']['name'];
        $imageTmpName = $_FILES['tip_image']['tmp_name'];
        $imageSize = $_FILES['tip_image']['size'];
        $imageExt = pathinfo($imageName, PATHINFO_EXTENSION);
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array(strtolower($imageExt), $allowedExts)) {
            $newImageName = uniqid('', true) . '.' . $imageExt;
            $uploadDir = '../uploads/tip_images/';
            $uploadPath = $uploadDir . $newImageName;

            if (move_uploaded_file($imageTmpName, $uploadPath)) {
                // Store image path and tip in the database
                $query = "INSERT INTO cooking_tips (User_id, tip, image_path) VALUES ('$userId', '$cookingTip', '$newImageName')";
                if (mysqli_query($conn, $query)) {
                    header('Location: ../community_cook.php');
                } else {
                    echo "Error: " . mysqli_error($conn);
                }
            } else {
                echo "Error uploading image.";
            }
        } else {
            echo "Invalid file type.";
        }
    } else {
        // If no image was uploaded, insert without the image
        $query = "INSERT INTO cooking_tips (User_id, tip) VALUES ('$userId', '$cookingTip')";
        if (mysqli_query($conn, $query)) {
            header('Location: ../community_cook.php');
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
   
?>
