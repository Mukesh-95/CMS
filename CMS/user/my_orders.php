<?php
session_start();
include '../connection.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];
$sql = "SELECT * FROM orders WHERE customer_name = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - CMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/script.js" defer></script>
</head>
<body class="user-page">
    <div class="container">
        <div class="header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1 style="color: #ffb300; margin: 0;">My Orders - <?php echo htmlspecialchars($username); ?></h1>
            <a href="product.php" class="btn-primary" style="width: auto; padding: 8px 15px; text-decoration: none;">Back to Shop</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Items</th>
                    <th>Total Price</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody style="color: white;">
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $orderId = $row['id'];
                        
                        // Fetch items from order_items table
                        $itemsQuery = "SELECT * FROM order_items WHERE order_id = $orderId";
                        $itemsResult = mysqli_query($conn, $itemsQuery);
                        
                        echo "<tr>";
                        echo "<td>#" . $row['id'] . "</td>";
                        echo "<td><ul class='items-list'>";
                        
                        if (mysqli_num_rows($itemsResult) > 0) {
                            while ($item = mysqli_fetch_assoc($itemsResult)) {
                                echo "<li>" . htmlspecialchars($item['item_name']) . " x " . $item['item_qty'] . "</li>";
                            }
                        } else {
                            if (!empty($row['items'])) {
                                $items = json_decode($row['items'], true);
                                if ($items) {
                                    foreach ($items as $item) {
                                        echo "<li>" . htmlspecialchars($item['name']) . " x " . $item['qty'] . "</li>";
                                    }
                                }
                            }
                        }
                        
                        echo "</ul></td>";
                        echo "<td class='total'>$" . $row['total_price'] . "</td>";
                        
                        // Payment Column
                        $paymentStatus = isset($row['payment_status']) ? $row['payment_status'] : 'N/A';
                        $paymentMethod = isset($row['payment_method']) ? $row['payment_method'] : 'COD';
                        echo "<td>";
                        if ($paymentStatus == 'Amount yet to be paid') {
                            echo "<span style='color: #ff6b6b; font-weight: bold;'>$paymentStatus</span>";
                        } else {
                            echo "<span style='color: #2ecc71; font-weight: bold;'>$paymentStatus</span>";
                        }
                        echo " <small style='opacity: 0.7;'>($paymentMethod)</small>";
                        echo "</td>";
                        
                        // Status Column
                        echo "<td>";
                        $status = isset($row['status']) ? $row['status'] : 'started_cooking';
                        if ($status == 'started_cooking') {
                            echo "<span style='color: #ffb300; font-weight: bold;'>Started Cooking</span>"; // Yellow/Orange
                        } elseif ($status == 'ready') {
                            echo "<span style='color: #2ecc71; font-weight: bold;'>Food is Ready</span>"; // Green
                        } else {
                            echo htmlspecialchars($status);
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
    </div>
</body>
</html>
<?php
$stmt->close();
mysqli_close($conn);
?>
