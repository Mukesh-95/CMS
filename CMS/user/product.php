<?php
session_start();
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/script.js" defer></script>
</head>
<body class="user-page">
    <div class="head">
        <h1>Rio Canteen</h1>
        <div style="margin-left: auto; display: flex; align-items: center; gap: 20px; padding-right: 30px;">
            <a href="my_orders.php" style="color: white; text-decoration: none; font-weight: bold; font-size: 18px;">My Orders</a>
            <a href="product.php?action=logout" style="color: #ff6b6b; text-decoration: none; font-weight: bold; font-size: 18px;">Logout</a>
            <button class="cart-toggle" id="cartToggle" style="background: transparent; border: none; color: white; font-size: 24px; cursor: pointer; display: flex; align-items: center; gap: 10px;">
                🛒 Cart <span class="cart-count" id="cartCount" style="background: #ffb300; color: white; font-size: 14px; padding: 2px 8px; border-radius: 50%;">0</span>
            </button>
        </div>
    </div>


    <div class="food-items">
        <h2>Food Items</h2> <br>
        <div class="food-list">
            <?php
            include '../connection.php';
            $sql = "SELECT * FROM products ORDER BY id ASC";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="food-item">
                        <img src="../<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p>Price: Rs <?php echo htmlspecialchars($row['price']); ?></p>
                        <div class="qty-box">
                            <button class="qty-btn minus">−</button>
                            <span class="qty">1</span>
                            <button class="qty-btn plus">+</button>
                        </div>
                        <button class="cart">Add to Cart</button>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='color:white; text-align:center;'>No products available.</p>";
            }
            mysqli_close($conn);
            ?>
        </div>
    </div>

    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h2>Your Cart</h2>
            <button class="close-cart" id="closeCart">&times;</button>
        </div>
        <div class="cart-items" id="cartItems">
            <!-- Cart items will be injected here -->
            <p style="color: white; text-align: center; margin-top: 20px;">Your cart is empty.</p>
        </div>
        <div class="cart-footer">
            <div class="total-price">
                <span>Total:</span>
                <span id="cartTotal">Rs 0</span>
            </div>
            <button class="checkout-btn">Checkout</button>
        </div>
    </div>

    <!-- QR Code Modal -->
    <div id="qrModal" class="modal">
        <div class="modal-content">
            <h2>Scan to Pay</h2>
            <img src="../images/QR.jpg" alt="Payment QR Code" style="width: 100%; max-width: 300px; border-radius: 10px; margin-bottom: 20px;">
            <p>Please scan the QR code to complete your payment.</p>
            <br>
            <div class="qr-actions">
                <button class="cancel-btn" id="cancelPayment">Cancel</button>
                <button class="confirm-btn" id="confirmPayment">Confirm Payment</button>
            </div>
        </div>
    </div>

    <!-- Payment Method Modal -->
    <div id="paymentModal" class="payment-modal">
        <div class="payment-modal-content">
            <h2>Choose Payment Method</h2>
            <div class="payment-options">
                <div class="payment-option" id="payCOD">
                    <span style="font-size: 40px;">💵</span>
                    <span>COD</span>
                </div>
                <div class="payment-option" id="payGPay">
                    <span style="font-size: 40px;">📱</span>
                    <span>G-Pay</span>
                </div>
            </div>
            <br>
            <button class="cancel-btn" onclick="document.getElementById('paymentModal').style.display='none'">Cancel</button>
        </div>
    </div>

</body>
</html>
