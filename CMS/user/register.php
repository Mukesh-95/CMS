<?php
    include '../connection.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];

        $stmt = $conn->prepare("INSERT INTO userRegister (username, password, phone, email) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $password, $phone, $email);

        if ($stmt->execute()) {
            echo "<script>alert('Registration successful! Please login.'); window.location='index.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/script.js" defer></script>
</head>
<body class="auth-page">
    <img src="../images/canteen-logo.png" alt="Canteen Logo" class="logo">
    <form action="" method="post" class="auth-form">
        <h1>Register</h1>
        <label for="username">Username</label>
        <input type="text" name="username" id="username">
        <label for="password">Password</label>
        <input type="password" name="password" id="password">
        <label for="phone">Phone</label>
        <input type="text" name="phone" id="phone">
        <label for="email">Email</label>
        <input type="email" name="email" id="email">
        <input type="submit" value="Register" class="btn-primary">
        <p>Already have an account? <a href="index.php">Login</a></p>   
    </form>
</body>
</html>