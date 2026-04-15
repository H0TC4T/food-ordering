<?php
// Include database connection
include('../db.php');



// Fetch all orders (including pending, in progress, and ready orders)
$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boss/Counter - View Orders</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        /* Admin page specific styles */
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-xl);
        }

        .admin-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--spacing-md);
            margin-top: var(--spacing-xl);
        }

        .admin-actions .btn {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="admin-header">
            <h1>Boss/Counter - Orders Progress</h1>
            <form action="../logout.php" method="post">
                <button type="submit" class="btn btn-secondary">Logout</button>
            </form>
        </div>
        
        <div class="card">
            <h2>Current Orders</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Status</th>
                        <th>Table No.</th>
                        <th>Order Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['order_id']; ?></td>
                            <td>
                                <span class="badge badge-<?php 
                                    echo $row['status'] === 'Ready to Serve' ? 'success' : 
                                        ($row['status'] === 'In Progress' ? 'warning' : 'info'); 
                                ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td><?php echo $row['table_number']; ?></td>
                            <td><?php echo $row['order_type']; ?></td>
                            <td>
                                <a href="view_order.php?order_id=<?php echo $row['order_id']; ?>" class="btn btn-primary btn-sm">View Order</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div class="admin-actions">
            <a href="generate_qr.php" class="btn btn-primary">QR Code Generator</a>
            <a href="report.php" class="btn btn-info">Show Report</a>
            <a href="menu.php" class="btn btn-warning">View Menu</a>
            <a href="add_user.php" class="btn btn-success">Add User</a>
        </div>
    </div>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
