<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin.php");
    exit();
}

include '../connection.php';

if (isset($_REQUEST['id']) || isset($_POST['product_id'])) {
    $id = isset($_POST['product_id']) ? intval($_POST['product_id']) : intval($_REQUEST['id']);

    // Fetch image path to delete the file
    $sql_img = "SELECT image FROM products WHERE id = $id";
    $result_img = mysqli_query($conn, $sql_img);
    if ($row_img = mysqli_fetch_assoc($result_img)) {
        $image_path = $row_img['image'];
        // The image path in DB is root-relative (e.g. images/food.jpg)
        // From admin/ folder, we need to go up one level
        $physical_path = "../" . $image_path;
        if (file_exists($physical_path)) {
            unlink($physical_path); // Delete the image file
        }
    }

    // Delete the product from database
    $sql = "DELETE FROM products WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php?msg=Product deleted successfully");
    } else {
        header("Location: admin.php?error=Error deleting product: " . mysqli_error($conn));
    }
} else {
    header("Location: admin.php");
}

mysqli_close($conn);
?>
