<?php
session_start();
include "config.php";

$new_name = ""; // Default in case no file uploaded
   
if (isset($_FILES['fileToUpload']) && $_FILES['fileToUpload']['name'] != '') {
    $errors = array();

    $file_name = $_FILES['fileToUpload']['name'];
    $file_size = $_FILES['fileToUpload']['size'];
    $file_tmp  = $_FILES['fileToUpload']['tmp_name'];

    $tmp = explode('.', $file_name);
    $file_ext = strtolower(end($tmp));
    $extensions = array("jpeg", "jpg", "png");

    if (!in_array($file_ext, $extensions)) {
        $errors[] = "This extension is not allowed, please choose a JPG or PNG file.";
    }

    if ($file_size > 2097152) {
        $errors[] = "File size must be 2MB or lower.";
    }

    $new_name = time() . "-" . basename($file_name);
    $target = "upload/" . $new_name;

    if (empty($errors)) {
        if (!move_uploaded_file($file_tmp, $target)) {
            die("Failed to upload image.");
        }
    } else {
        print_r($errors);
        die();
    }
}

// Get post data
$title = mysqli_real_escape_string($conn, $_POST['post_title']);
$description = mysqli_real_escape_string($conn, $_POST['postdesc']);
$category = mysqli_real_escape_string($conn, $_POST['category']);
$date = date("d M, Y");
$author = $_SESSION['user_id'];

// Prepare SQL query
$sql = "INSERT INTO post (title, description, category, post_date, author, post_img) 
        VALUES ('{$title}', '{$description}', {$category}, '{$date}', {$author}, '{$new_name}');";

$sql .= "UPDATE category SET post = post + 1 WHERE category_id = {$category}";

// Execute
if (mysqli_multi_query($conn, $sql)) {
    header("Location: {$hostname}/admin/post.php");
} else {
    echo "<div class='alert alert-danger'>Query Failed: " . mysqli_error($conn) . "</div>";
}
?>
