<?php
// Include the database connection
include('../db.php');

// Check if the order_id is sent via POST
if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Prepare the notification content
    $subject = "Order #$order_id is Ready to Serve";
    $message = "The food for Order #$order_id is now ready to serve. Please check the kitchen.";

    // Example: Send an email notification to the waiter
    $to = "eugenekheohkaisean@gmail.com";  // Replace with the actual waiter's email address
    $headers = "noobypro33@gmail.com"; // Replace with your email
    mail($to, $subject, $message, $headers);

    // You can also log the notification or trigger another action, like updating a dashboard
    echo "Notification sent to waiter for Order #$order_id";
}
?>
