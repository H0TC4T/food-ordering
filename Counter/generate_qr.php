<?php

// Function to generate the QR code URL for a table
function generateQRCode($tableNumber) {
    $url = "http://localhost/gg/food/Customer/menu.php?table_number=" . $tableNumber;
    return "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($url);
}

// Check if the table number has been submitted
if (isset($_POST['table_number'])) {
    $tableNumber = $_POST['table_number'];
    $qrCodeUrl = generateQRCode($tableNumber);
} else {
    $qrCodeUrl = '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate QR Code</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* QR Code Section */
form {
    margin-bottom: 20px;
}

input[type="number"] {
    padding: 8px;
    font-size: 16px;
    margin-right: 10px;
}

input[type="submit"] {
    padding: 8px 16px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

input[type="submit"]:hover {
    background-color: #45a049;
}

/* Image display for QR Code */
img {
    margin-top: 20px;
    border: 2px solid #ddd;
    padding: 10px;
    border-radius: 8px;
    max-width: 200px;
}

/* Back Button */
a.btn {
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 16px;
}

a.btn:hover {
    background-color: #0056b3;
}

    </style>
</head>
<body>
    <div class="container">
        <h1>Generate QR Code for Table</h1>
        
        <form action="generate_qr.php" method="POST">
            <label for="table_number">Enter Table Number: </label>
            <input type="number" id="table_number" name="table_number" min="1" required>
            <input type="submit" value="Generate QR Code">
        </form>

        <?php if ($qrCodeUrl): ?>
            <h3>Generated QR Code for Table No. <?php echo $tableNumber; ?></h3>
            <img src="<?php echo $qrCodeUrl; ?>" alt="QR Code for Table <?php echo $tableNumber; ?>">
            <p>Scan this QR code to view the menu for Table No. <?php echo $tableNumber; ?>.</p>
        <?php endif; ?>
        
        <p><a href="boss.php" class="btn">Back to Orders</a></p>
    </div>
</body>
</html>
