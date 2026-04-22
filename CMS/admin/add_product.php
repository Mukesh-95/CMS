<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin.php");
    exit();
}

include '../connection.php';

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    
    // Image Upload Handling
    $target_dir = dirname(__DIR__) . DIRECTORY_SEPARATOR . "images" . DIRECTORY_SEPARATOR;
    if (!is_dir($target_dir)) {
        @mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // 1. Check if PHP encountered any upload errors before doing anything
    if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
        $uploadOk = 0;
        switch ($_FILES["image"]["error"]) {
            case UPLOAD_ERR_INI_SIZE: $error = "File exceeds upload_max_filesize in php.ini."; break;
            case UPLOAD_ERR_FORM_SIZE: $error = "File exceeds MAX_FILE_SIZE in HTML form."; break;
            case UPLOAD_ERR_PARTIAL: $error = "File was only partially uploaded."; break;
            case UPLOAD_ERR_NO_FILE: $error = "No file was uploaded."; break;
            case UPLOAD_ERR_NO_TMP_DIR: $error = "Missing a temporary PHP upload folder. Check php.ini 'upload_tmp_dir'."; break;
            case UPLOAD_ERR_CANT_WRITE: $error = "Failed to write file to temporary disk. Check permissions."; break;
            case UPLOAD_ERR_EXTENSION: $error = "A PHP extension stopped the file upload."; break;
            default: $error = "Unknown PHP upload error."; break;
        }
    } else {
        // 2. File uploaded to temp successfully, now validate it
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if($check === false) {
            $error = "File is not a valid image.";
            $uploadOk = 0;
        }

        // Check file size (limit to 5MB)
        if ($uploadOk && $_FILES["image"]["size"] > 5000000) {
            $error = "Sorry, your file is too large (max 5MB).";
            $uploadOk = 0;
        }

        // Allow certain file formats
        if($uploadOk && !in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
            $error = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            $uploadOk = 0;
        }
    }

    if ($uploadOk == 1) {
        // Suppress the raw PHP warning with @ and handle it gracefully
        if (@move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Store path relative to project root for the database
            $db_image_path = "images/" . basename($_FILES["image"]["name"]);
            
            // Insert into database
            $sql = "INSERT INTO products (name, price, image) VALUES ('$name', '$price', '$db_image_path')";
            
            if (mysqli_query($conn, $sql)) {
                $message = "Product added successfully!";
            } else {
                $error = "Database Error: " . mysqli_error($conn);
                @unlink($target_file); // Revert upload if DB fails
            }
        } else {
            $last_error = error_get_last();
            $error_details = $last_error ? $last_error['message'] : "Path: " . $target_dir;
            $error = "move_uploaded_file failed (Permission denied). Details: " . $error_details;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/script.js" defer></script>
</head>
<body class="admin-page">
    <div class="container">
        <h1>Add New Product</h1>
        
        <?php if (!empty($message)): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($error)): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <label for="name">Product Name</label>
            <input type="text" name="name" id="name" required placeholder="e.g., Burger">

            <label for="price">Price ($)</label>
            <input type="number" name="price" id="price" step="0.01" required placeholder="e.g., 5.99">

            <label for="image">Product Image</label>
            <input type="file" name="image" id="image" required accept="image/*">

            <input type="submit" value="Add Product" class="btn-primary btn-admin">
            
            <div class="back-link">
                <a href="admin.php">← Back to Dashboard</a>
            </div>
        </form>
    </div>

</body>
</html>
