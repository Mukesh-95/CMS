<?php
    session_start();
    include '../connection.php';
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM userRegister WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        echo "<script>alert('Login successful!'); window.location='product.php';</script>";
    } else {
        echo "<script>alert('Invalid username or password!'); window.location='index.php';</script>";
    }   
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/script.js" defer></script>
</head>
<body class="auth-page">
    <img src="../images/canteen-logo.png" alt="Canteen Logo" class="logo">
    <form action="" method="post" class="auth-form">
        <h1>Login</h1>
        <label for="username">Username</label>
        <input type="text" name="username" id="username">
        <label for="password">Password</label>
        <input type="password" name="password" id="password">
        <input type="submit" value="Login" class="btn-primary">
        <p>Don't have an account? <a href="register.php">Register</a></p>
        <div class="back-link">
            <a href="../admin/admin.php">Admin Login</a>
        </div>
    </form>
</body>
</html>