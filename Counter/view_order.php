<?php
session_start();
include('../db.php');

// Get the order ID from the URL
if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    die("Invalid order ID.");
}

$order_id = intval($_GET['order_id']);

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order'])) {
    $delete_query = "DELETE FROM orders WHERE order_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $order_id);

    if ($stmt->execute()) {
        // Redirect to the orders list page after deletion
        header("Location: boss.php?message=Order deleted successfully");
        exit();
    } else {
        $error = "Failed to delete the order. Please try again.";
    }
    $stmt->close();
}

// Fetch the order details
$order_query = "SELECT * FROM orders WHERE order_id = ?";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Order not found.");
}

$order = $result->fetch_assoc();

// Close the statement and connection
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order #<?php echo $order_id; ?></title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Styles are unchanged */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1, h2 {
            text-align: center;
            color: #333;
        }

        .btn {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            font-size: 16px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .order-summary {
            margin-top: 20px;
        }

        .order-summary p {
            font-size: 18px;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Order #<?php echo $order_id; ?></h1>

        <h2>Order Summary</h2>
        <div class="order-summary">
            <p><strong>Table Number:</strong> <?php echo htmlspecialchars($order['table_number']); ?></p>
            <p><strong>Order Type:</strong> <?php echo htmlspecialchars($order['order_type']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></p>
            <p><strong>Total Amount:</strong> $<?php echo number_format($order['total_amount'], 2); ?></p>
            <p><strong>Created At:</strong> <?php echo htmlspecialchars($order['created_at']); ?></p>
        </div>

        <?php if (isset($error)): ?>
            <p style="color: red; text-align: center;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST" action="" style="text-align: center; margin-top: 20px;">
            <a href="boss.php" class="btn">Back to Orders</a>
            <button type="submit" name="delete_order" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this order?');">Delete Order</button>
        </form>
    </div>
</body>
</html>
