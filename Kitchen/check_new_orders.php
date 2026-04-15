<?php
include('../db.php');

header('Content-Type: application/json');

// Get the latest order timestamp from the request (if provided)
$lastCheck = isset($_GET['last_check']) ? $_GET['last_check'] : '1970-01-01 00:00:00';

// Fetch new orders added after the last check
$sql = "SELECT * FROM orders WHERE created_at > '$lastCheck' ORDER BY created_at DESC";
$result = $conn->query($sql);

$newOrders = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $newOrders[] = $row;
    }
}

echo json_encode([
    'success' => true,
    'new_orders' => $newOrders,
    'last_check' => date('Y-m-d H:i:s') // Current server time
]);

$conn->close();
?>
