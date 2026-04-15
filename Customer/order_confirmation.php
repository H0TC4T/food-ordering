<?php
session_start();

// Ensure table_number is retrieved from session or URL
$table_number = isset($_GET['table_number']) ? intval($_GET['table_number']) : null;

if ($table_number === null) {
    // Redirect or show an error if no table number is found
    echo "<p>Error: No table number found. Please try again.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        /* Simple Confirmation Page Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .confirmation-box {
            background-color: white;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .confirmation-box h1 {
            font-size: 24px;
            color: #333;
        }
        .confirmation-box p {
            font-size: 18px;
        }
        .back-to-menu {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-to-menu:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="confirmation-box">
        <h1>Thank you for your order!</h1>
        <p>Your order has been successfully placed and will be processed soon.</p>
        <a href="menu.php?table_number=<?php echo htmlspecialchars($table_number); ?>" class="back-to-menu">Back to Menu</a>
    </div>
</body>
</html>
