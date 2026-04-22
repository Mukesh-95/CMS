<?php
session_start();
include '../connection.php';

// Handle Status Update
if (isset($_GET['action']) && $_GET['action'] == 'update_status' && isset($_GET['id']) && isset($_GET['status'])) {
    $orderId = intval($_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    
    $updateSql = "UPDATE orders SET status = '$status' WHERE id = $orderId";
    if (mysqli_query($conn, $updateSql)) {
        header("Location: admin.php"); // Refresh to show changes
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

// Handle Payment Status Update
if (isset($_GET['action']) && $_GET['action'] == 'mark_paid' && isset($_GET['id'])) {
    $orderId = intval($_GET['id']);
    $updateSql = "UPDATE orders SET payment_status = 'Paid' WHERE id = $orderId";
    if (mysqli_query($conn, $updateSql)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: admin.php");
    exit();
}

// Handle Login
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_SESSION['admin_logged_in'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}

// Check Login State
$isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

if ($isLoggedIn) {
    include '../connection.php';
$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/script.js" defer></script>
</head>
<body class="<?php echo !$isLoggedIn ? 'auth-page' : 'admin-page'; ?>">
    <?php if (!$isLoggedIn): ?>
        <img src="../images/canteen-logo.png" alt="Canteen Logo" class="logo">
        <form method="post" class="auth-form">
            <h1>Admin Login</h1>
            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
            <input type="submit" value="Login" class="btn-primary btn-admin">
            <div class="back-link">
                <a href="../user/index.php">Back to Home</a>
            </div>
        </form>
    <?php else: ?>
        <div class="container">
            <div class="header">
                <h1>Order Management</h1>
                <div class="actions">
                    <a href="add_product.php" class="action-btn add-btn">Add Product</a>
                    <a href="admin.php?action=logout" class="action-btn logout-btn">Logout</a>
                </div>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer Name</th>
                            <th>Customer Phone</th>
                            <th>Items</th>
                            <th>Total Price</th>
                            <th>Method</th>
                            <th>Payment Status</th>
                            <th>Status</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                $orderId = $row['id'];
                                
                                // Fetch items from order_items table
                                $itemsQuery = "SELECT * FROM order_items WHERE order_id = $orderId";
                                $itemsResult = mysqli_query($conn, $itemsQuery);
                                
                                echo "<tr>";
                                echo "<td>#" . $row['id'] . "</td>";
                                echo "<td>" . (isset($row['customer_name']) ? htmlspecialchars($row['customer_name']) : 'N/A') . "</td>";
                                echo "<td>" . (isset($row['customer_phone']) ? htmlspecialchars($row['customer_phone']) : 'N/A') . "</td>";
                                echo "<td><ul class='items-list'>";
                                
                                if (mysqli_num_rows($itemsResult) > 0) {
                                    // New way: fetch from order_items table
                                    while ($item = mysqli_fetch_assoc($itemsResult)) {
                                        echo "<li>" . htmlspecialchars($item['item_name']) . " x " . $item['item_qty'] . "</li>";
                                    }
                                } else {
                                    // Fallback: try to decode legacy JSON if available
                                    if (!empty($row['items'])) {
                                        $items = json_decode($row['items'], true);
                                        if ($items) {
                                            foreach ($items as $item) {
                                                echo "<li>" . htmlspecialchars($item['name']) . " x " . $item['qty'] . " (Legacy)</li>";
                                            }
                                        }
                                    }
                                }
                            $paymentMethod = isset($row['payment_method']) ? $row['payment_method'] : 'N/A';
                            $paymentStatus = isset($row['payment_status']) ? $row['payment_status'] : 'N/A';
                            $status = isset($row['status']) ? $row['status'] : 'N/A';
                            
                            echo "</ul></td>";
                            echo "<td class='total'>Rs " . $row['total_price'] . "</td>";
                            echo "<td>" . htmlspecialchars($paymentMethod) . "</td>";
                            echo "<td>";
                            if ($paymentStatus == 'Amount yet to be paid') {
                                echo "<span style='color: #ff6b6b; font-weight: bold;'>$paymentStatus</span><br>";
                                echo "<a href='admin.php?action=mark_paid&id=$orderId' style='display:inline-block; margin-top:5px; background: #28a745; color: white; padding: 5px 10px; text-decoration: none; border-radius: 5px; font-size: 11px;'>Mark as Paid</a>";
                            } elseif ($paymentStatus == 'Paid through online' || $paymentStatus == 'Paid') {
                                echo "<span style='color: #2ecc71; font-weight: bold;'>$paymentStatus</span>";
                            } else {
                                echo htmlspecialchars($paymentStatus);
                            }
                            echo "</td>";
                            
                            // Status Column
                            echo "<td>";
                            if ($status == 'started_cooking') {
                                echo "<span style='color: orange; font-weight: bold;'>Started Cooking</span><br>";
                                echo "<a href='admin.php?action=update_status&id=$orderId&status=ready' style='display:inline-block; margin-top:5px; background: #ffb300; color: white; padding: 5px 10px; text-decoration: none; border-radius: 5px; font-size: 11px;'>Mark as Ready</a>";
                            } elseif ($status == 'ready') {
                                echo "<span style='color: #2ecc71; font-weight: bold;'>Ready</span>";
                            } else {
                                echo $status;
                            }
                            echo "</td>";

                            echo "<td>" . $row['created_at'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center;'>No orders found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            
            <!-- Product Management Section -->
            <div class="header" style="margin-top: 50px;">
                <h1>Remove Product</h1>
            </div>
            
             <?php
            $sql_products = "SELECT * FROM products ORDER BY id ASC";
            $result_products = mysqli_query($conn, $sql_products);
            ?>

            <form action="delete_product.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" style="background: rgba(255, 255, 255, 0.1); padding: 20px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.2);">
                <label for="product_id" style="color: white; margin-bottom: 10px; display: block;">Choose a product:</label>
                <select name="product_id" id="product_id" required style="width: 100%; padding: 10px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #ccc;">
                    <option value="" disabled selected>Select a product to delete</option>
                    <?php
                    if (mysqli_num_rows($result_products) > 0) {
                        while ($row = mysqli_fetch_assoc($result_products)) {
                            echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
                        }
                    } else {
                        echo "<option value='' disabled>No products available</option>";
                    }
                    ?>
                </select>
                <input type="submit" value="Delete Product" class="action-btn cancel-btn" style="width: auto; cursor: pointer;">
            </form>
        </div>
    <?php endif; ?>
</body>
</html>
<?php
if ($isLoggedIn) {
    mysqli_close($conn);
}
?>
