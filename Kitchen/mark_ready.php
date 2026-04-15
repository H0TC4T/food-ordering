<?php
// Include the database connection
include('../db.php');

if (isset($_GET['order_id'])) {
    $orderId = intval($_GET['order_id']);

    // Update the order status to "Ready to Serve"
    $sql = "UPDATE orders SET status = 'Ready to Serve' WHERE order_id = $orderId";
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true, 'warning' => false]);
    } else {
        echo json_encode(['success' => false, 'warning' => false]);
    }
} else {
    echo json_encode(['success' => false, 'warning' => false]);
}
?>
