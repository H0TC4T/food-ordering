<?php
session_start();
include('../db.php');

function fetchSalesData($conn, $interval) {
    // Make sure the interval has a unit (e.g., 'DAY', 'WEEK', 'MONTH')
    $valid_intervals = ['DAY', 'WEEK', 'MONTH'];
    
    // Check if the passed interval is valid
    if (!in_array(strtoupper($interval), $valid_intervals)) {
        die("Invalid interval type provided.");
    }

    // Format the interval as a valid SQL INTERVAL
    $query = "SELECT DATE(order_date) AS date, 
                     SUM(total_amount) AS total_sales, 
                     COUNT(order_id) AS total_orders 
              FROM orders 
              WHERE order_date >= DATE_SUB(NOW(), INTERVAL 1 $interval)
              GROUP BY DATE(order_date) 
              ORDER BY DATE(order_date) DESC";

    $result = $conn->query($query);

    if (!$result) {
        die("Error executing query: " . $conn->error);
    }

    $sales_data = [];
    while ($row = $result->fetch_assoc()) {
        $sales_data[] = $row;
    }

    return $sales_data;
}




// Fetch sales data for different periods
$daily_sales = fetchSalesData($conn, 'DAY');
$weekly_sales = fetchSalesData($conn, 'WEEK');
$monthly_sales = fetchSalesData($conn, 'MONTH');



$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General Styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}

.container {
    width: 90%;
    margin: 0 auto;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

h1 {
    font-size: 36px;
    color: #333;
    text-align: center;
    margin-bottom: 30px;
}

/* Section Headings */
h2 {
    font-size: 28px;
    color: #333;
    margin-top: 30px;
    margin-bottom: 15px;
}

/* Sales Table */
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 30px;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

th, td {
    padding: 12px;
    text-align: left;
    border: 1px solid #ddd;
}

th {
    background-color: #f8f9fa;
    font-weight: bold;
    color: #333;
}

td {
    color: #555;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f1f1f1;
}

/* Empty Data Message */
p {
    font-size: 18px;
    color: #555;
    text-align: center;
    margin-top: 20px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        width: 95%;
    }

    table {
        font-size: 14px;
    }

    th, td {
        padding: 8px;
    }

    h1, h2 {
        font-size: 24px;
    }
}
/* Button Styling */
button {
    background-color: #007bff;
    color: white;
    font-size: 16px;
    padding: 12px 24px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.2s;
}

button:hover {
    background-color: #0056b3;
    transform: scale(1.05);
}

button:focus {
    outline: none;
}

/* Anchor Styling */
a {
    text-decoration: none; /* Remove underline from the link */
}

a:hover button {
    text-decoration: underline; /* Add underline when hovering over the link */
}

    </style>
</head>
<body>
    <div class="container">
        <h1>Sales Report</h1>

        <!-- Daily Sales -->
        <h2>Daily Sales</h2>
        <?php if (!empty($daily_sales)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Total Sales</th>
                        <th>Total Orders</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daily_sales as $sale): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($sale['date']); ?></td>
                            <td>$<?php echo number_format($sale['total_sales'], 2); ?></td>
                            <td><?php echo $sale['total_orders']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No sales data for today.</p>
        <?php endif; ?>

        <!-- Weekly Sales -->
        <h2>Weekly Sales</h2>
        <?php if (!empty($weekly_sales)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Total Sales</th>
                        <th>Total Orders</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($weekly_sales as $sale): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($sale['date']); ?></td>
                            <td>$<?php echo number_format($sale['total_sales'], 2); ?></td>
                            <td><?php echo $sale['total_orders']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No sales data for this week.</p>
        <?php endif; ?>

        <!-- Monthly Sales -->
        <h2>Monthly Sales</h2>
        <?php if (!empty($monthly_sales)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Total Sales</th>
                        <th>Total Orders</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($monthly_sales as $sale): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($sale['date']); ?></td>
                            <td>$<?php echo number_format($sale['total_sales'], 2); ?></td>
                            <td><?php echo $sale['total_orders']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No sales data for this month.</p>
        <?php endif; ?>
        <a href="boss.php"><button>Go Back</button></a>
    </div>
</body>
</html>
