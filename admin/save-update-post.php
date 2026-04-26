<?php
include "config.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (empty($_FILES['new-image']['name'])) {
    $image_name = $_POST['old-image'];
} else {
    $errors = array();

    $file_name = $_FILES['new-image']['name'];
    $file_size = $_FILES['new-image']['size'];  
    $file_tmp = $_FILES['new-image']['tmp_name'];  
    $file_type = $_FILES['new-image']['type'];

    $tmp = explode('.', $file_name);
    $file_ext = strtolower(end($tmp));
    $extensions = array("jpeg", "jpg", "png");

    if (!in_array($file_ext, $extensions)) {
        $errors[] = "This extension is not allowed. Please choose a JPG or PNG file.";
    }

    if ($file_size > 2097152) {
        $errors[] = "File size must be 2MB or lower.";
    }

    $new_name = time() . "-" . basename($file_name);
    $target = "upload/" . $new_name;

    $image_name = $new_name;

    if (empty($errors)) {
        if (!move_uploaded_file($file_tmp, $target)) {
            die("Failed to upload file.");
        }
    } else {
        print_r($errors);
        die();
    }
}

// Escape user input
$post_id = mysqli_real_escape_string($conn, $_POST['post_id']);
$title = mysqli_real_escape_string($conn, $_POST['post_title']);
$desc = mysqli_real_escape_string($conn, $_POST['postdesc']);
$category = mysqli_real_escape_string($conn, $_POST['category']);
$old_category = mysqli_real_escape_string($conn, $_POST['old_category']);

// Main update query
$sql = "UPDATE post 
        SET title = '{$title}', description = '{$desc}', category = {$category}, post_img = '{$image_name}' 
        WHERE post_id = {$post_id};";

// If category has changed, adjust category post counts
if ($old_category != $category) {
    $sql .= "UPDATE category SET post = post - 1 WHERE category_id = {$old_category};";
    $sql .= "UPDATE category SET post = post + 1 WHERE category_id = {$category};";      
}

if (mysqli_multi_query($conn, $sql)) {
    header("Location: {$hostname}/admin/post.php");
} else {
    echo "Query Failed: " . mysqli_error($conn);
}
?>
