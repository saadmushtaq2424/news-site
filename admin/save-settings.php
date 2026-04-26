<?php
include "config.php";

// Handle file upload
if (empty($_FILES['logo']['name'])) {
    $file_name = $_POST['old_logo'];
} else {
    $errors = array();

    $file_name = $_FILES['logo']['name'];
    $file_size = $_FILES['logo']['size'];
    $file_tmp = $_FILES['logo']['tmp_name'];
    $exp = explode('.', $file_name);
    $file_ext = strtolower(end($exp));
    $allowed_ext = array("jpeg", "jpg", "png");

    if (!in_array($file_ext, $allowed_ext)) {
        $errors[] = "This extension is not allowed. Please choose a JPG or PNG file.";
    }

    if ($file_size > 2097152) {
        $errors[] = "File size must be 2MB or lower.";
    }

    if (empty($errors)) {
        $file_name = time() . '-' . basename($file_name); // Rename to avoid conflict
        move_uploaded_file($file_tmp, "images/" . $file_name);
    } else {
        print_r($errors);
        die("File upload failed.");
    }
}

// Escape and assign form values
$websitename = mysqli_real_escape_string($conn, $_POST['website_name']);
$footerdesc = mysqli_real_escape_string($conn, $_POST['footer_desc']);

// Update query
$sql = "UPDATE settings SET websitename = '$websitename', logo = '$file_name', footerdesc = '$footerdesc'";

if (mysqli_query($conn, $sql)) {
    header("Location: {$hostname}/admin/settings.php");
    exit;
} else {
    echo "Query Failed: " . mysqli_error($conn);
}
?>
