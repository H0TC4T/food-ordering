<?php
session_start();
include('../db.php');

// Get the table number from the query string
$table_number = isset($_POST['table_number']) ? intval($_POST['table_number']) : null;

// Check if there's an active order
if (empty($_SESSION['order'])) {
    echo "<p>You have no items in your order. Please add items before proceeding.</p>";
    exit();
}

// Get the current order details
$order_items = $_SESSION['order'];
$total_amount = 0;
$food_and_drinks = ''; // To store food and drinks info as text

foreach ($order_items as $item) {
    $total_amount += $item['price'] * $item['quantity'];
    $food_and_drinks .= $item['name'] . ' x ' . $item['quantity'] . '<br>';
    if (!empty($item['addons'])) {
        $food_and_drinks .= 'Add-ons: ' . implode(', ', $item['addons']) . '<br>';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['checkout'])) {
    // Capture form data
    $order_type = isset($_POST['order_type']) ? trim($_POST['order_type']) : '';
    $remarks = isset($_POST['remarks']) ? trim($_POST['remarks']) : '';
    $payment_method = $_POST['payment_method'];
    $status = "Pending";
    $order_date = date('Y-m-d H:i:s');

    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Insert order into the database
        $order_query = "INSERT INTO orders (food_and_drinks, total_amount, order_type, remarks, payment_method, status, order_date, table_number) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($order_query);

        // Concatenate food and drinks
        $food_and_drinks = '';
        foreach ($_SESSION['order'] as $item) {
            $food_and_drinks .= $item['name'] . ' x ' . $item['quantity'] . ', ';
            if (!empty($item['addons'])) {
                $food_and_drinks .= 'Add-ons: ' . implode(', ', $item['addons']) . ', ';
            }
        }
        $food_and_drinks = rtrim($food_and_drinks, ', '); // Remove trailing comma

        $stmt->bind_param(
            "sdsssssi", 
            $food_and_drinks,
            $total_amount,
            $order_type,
            $remarks,
            $payment_method,
            $status,
            $order_date,
            $table_number
        );
        
        // Execute the statement
        $stmt->execute();
        
        // Commit the transaction
        $conn->commit();

        // Clear the order from session
        unset($_SESSION['order']);
        header("Location: order_confirmation.php?table_number=$table_number");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        echo "Error: " . $e->getMessage();
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Add your custom styles here */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
        }
        .order-summary {
            background-color: white;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .order-summary h2 {
            font-size: 24px;
            color: #333;
        }
        .order-item {
            margin: 10px 0;
        }
        .order-item p {
            margin: 5px 0;
        }
        .total-amount {
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }
        .checkout-form input[type="text"], .checkout-form input[type="email"], .checkout-form select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
        }
        .checkout-form button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        .checkout-form button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Checkout</h1>

        <!-- Order Summary -->
        <div class="order-summary">
            <h2>Order Summary</h2>

            <?php foreach ($order_items as $item): ?>
                <div class="order-item">
                    <p><strong><?php echo htmlspecialchars($item['name']); ?></strong></p>
                    <p>Quantity: <?php echo $item['quantity']; ?></p>
                    <p>Price: $<?php echo number_format($item['price'], 2); ?></p>
                    <p><strong>Total: $<?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong></p>
                    
                    <!-- Display Add-ons -->
                    <?php if (!empty($item['addons'])): ?>
                        <p><strong>Add-ons:</strong> <?php echo implode(', ', $item['addons']); ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="total-amount">
                <p>Total Amount: $<?php echo number_format($total_amount, 2); ?></p>
            </div>
        </div>

        <!-- Checkout Form -->
        <form method="POST" action="checkout.php" class="checkout-form">
            <h2>Enter Your Details</h2>
            <label for="payment_method">Payment Method</label>
            <select id="payment_method" name="payment_method" required>
                <option value="Credit Card">Credit Card</option>
                <option value="Cash on Delivery">Cash</option>
                <option value="E-Wallet">E-Wallet</option>
            </select>

            <!-- Order Type -->
            <label for="order_type">Dining Option:</label>
            <select name="order_type" id="order_type" required>
                <option value="Dine-in">Dine-in</option>
                <option value="Takeaway">Takeaway</option>
            </select>

            <!-- Remarks -->
            <label for="remarks">Remarks</label>
            <textarea id="remarks" name="remarks" placeholder="Add any special instructions (optional)"></textarea>

            <!-- Hidden table_number field -->
            <input type="hidden" name="table_number" value="<?php echo $table_number; ?>">

            <!-- Submit Button -->
            <button type="submit" name="checkout">Submit Order</button>
        </form>
    </div>
</body>
</html>
