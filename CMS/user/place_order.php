<?php
include '../connection.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get JSON input
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (isset($data['cart']) && !empty($data['cart'])) {
        $cartItems = json_encode($data['cart']);
        $totalPrice = $data['total'];

        // Get customer info
        session_start();
        $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
        $phone = 'N/A';

        if ($username !== 'Guest') {
            $userStmt = $conn->prepare("SELECT phone FROM userRegister WHERE username = ?");
            $userStmt->bind_param("s", $username);
            $userStmt->execute();
            $userResult = $userStmt->get_result();
            if ($userRow = $userResult->fetch_assoc()) {
                $phone = $userRow['phone'];
            }
            $userStmt->close();
        }

        // Get payment info
        $paymentMethod = isset($data['payment_method']) ? $data['payment_method'] : 'COD';
        $paymentStatus = ($paymentMethod === 'G-pay') ? 'Paid through online' : 'Amount yet to be paid';

        // Insert into orders table (without items JSON)
        $stmt = $conn->prepare("INSERT INTO orders (customer_name, customer_phone, items, total_price, payment_method, payment_status, status) VALUES (?, ?, '', ?, ?, ?, 'started_cooking')");
        $stmt->bind_param("ssdss", $username, $phone, $totalPrice, $paymentMethod, $paymentStatus);

        if ($stmt->execute()) {
            $orderId = $stmt->insert_id;
            
            // Insert each item into order_items table
            $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, item_name, item_price, item_qty) VALUES (?, ?, ?, ?)");
            
            $cart = json_decode($cartItems, true); // Decode the JSON string back to array to iterate
            
            foreach ($cart as $item) {
                $name = $item['name'];
                $price = $item['price'];
                $qty = $item['qty'];
                // Note: Image is intentionally not stored
                
                $itemStmt->bind_param("isdi", $orderId, $name, $price, $qty);
                $itemStmt->execute();
            }
            $itemStmt->close();

            echo json_encode(['success' => true, 'message' => 'Order placed successfully!']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}

mysqli_close($conn);
?>
