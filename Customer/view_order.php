<?php
session_start();
include('../db.php'); // Database connection

// Ensure the table number is in the session
if (!isset($_SESSION['table_number'])) {
    echo "<p>Error: Table number not found. Please select a table.</p>";
    exit();
}

// Get the table number from the session
$table_number = $_SESSION['table_number'];

// Fetch all orders for the current table number
$query = "SELECT * FROM orders WHERE table_number = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $table_number);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background-color: white;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .order {
            border-bottom: 1px solid #ddd;
            margin-bottom: 15px;
            padding-bottom: 10px;
        }
        .order h3 {
            margin: 0;
            color: #555;
        }
        .order p {
            margin: 5px 0;
            color: #666;
        }
        .status {
            font-weight: bold;
            color: #28a745; /* Green for completed */
        }
        .status.pending {
            color: #ffc107; /* Yellow for pending */
        }
        .status.in-progress {
            color: #17a2b8; /* Blue for in-progress */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Your Orders</h1>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="order">
                    <h3>Order #<?php echo $row['order_id']; ?> - Table #<?php echo htmlspecialchars($row['table_number']); ?></h3>
                    <p><strong>Details:</strong> <?php echo htmlspecialchars($row['quantity']); ?></p>
                    <p><strong>Total:</strong> $<?php echo number_format($row['total_amount'], 2); ?></p>
                    <p><strong>Order Status:</strong> 
                        <span class="status <?php echo strtolower(str_replace(' ', '-', $row['status'])); ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </p>
                    <p><small>Ordered on: <?php echo date('F j, Y, g:i a', strtotime($row['created_at'])); ?></small></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No orders found for this table.</p>
        <?php endif; ?>

        <a href="menu.php?table_number=<?php echo htmlspecialchars($table_number); ?>"><button>Back to Menu</button></a>

        <?php
        $stmt->close();
        $conn->close();
        ?>
    </div>
</body>
</html>
