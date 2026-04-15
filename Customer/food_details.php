<?php
session_start();
include('../db.php');

$item_id = isset($_GET['item_id']) ? intval($_GET['item_id']) : null;
$table_number = isset($_GET['table_number']) ? intval($_GET['table_number']) : null;

if ($item_id === null || $table_number === null) {
    echo "<script>alert('Invalid item or table number.');</script>";
    exit();
}

// Fetch item details
$sql = "SELECT * FROM menu_items WHERE item_id = $item_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $item = $result->fetch_assoc();
} else {
    echo "<script>alert('Item not found.');</script>";
    exit();
}

// Handle adding item to the cart
if (isset($_POST['add_to_cart'])) {
    $size = $_POST['size'];
    $addons = isset($_POST['addons']) ? $_POST['addons'] : [];
    $remarks = $_POST['remarks'];

    // Price adjustment based on size and addons
    $total_price = $item['price'];
    if ($size === 'big') {
        $total_price += 2.00; // Assume RM2 extra for big size
    }
    foreach ($addons as $addon) {
        if ($addon === 'extra_sauce') $total_price += 0.99;
        if ($addon === 'add_chicken') $total_price += 2.99;
    }

    // Save to session cart
    if (!isset($_SESSION['order'])) {
        $_SESSION['order'] = [];
    }

    // Check if item already exists in the cart
    $item_exists = false;
    foreach ($_SESSION['order'] as &$cart_item) {
        if ($cart_item['name'] == $item['name'] && $cart_item['size'] == $size) {
            $cart_item['quantity'] += 1; // Increase quantity
            $item_exists = true;
            break;
        }
    }

    if (!$item_exists) {
        // Add new item if it doesn't exist
        $cart_item = [
            'name' => $item['name'],
            'size' => $size,
            'addons' => $addons,
            'remarks' => $remarks,
            'price' => $total_price,
            'quantity' => 1,
            'image' => $item['image']
        ];
        $_SESSION['order'][] = $cart_item;
    }

    // Redirect back to menu.php with the table number
    header("Location: menu.php?table_number=" . $table_number);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Details - <?php echo htmlspecialchars($item['name']); ?></title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        img {
            width: 100%;
            max-width: 400px;
            height: auto;
            border-radius: 10px;
        }

        .form-group {
            margin: 10px 0;
        }

        button {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo htmlspecialchars($item['name']); ?></h1>
        <img src="../Counter/uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
        <p>Description: <?php echo htmlspecialchars($item['description']); ?></p>
        <p>Price: RM <?php echo number_format($item['price'], 2); ?></p>

        <form method="POST">
            <!-- Size Option -->
            <div class="form-group">
                <label for="size">Choose Size:</label><br>
                <input type="radio" id="small" name="size" value="small" checked> Small<br>
                <input type="radio" id="big" name="size" value="big"> Big (+RM2.00)<br>
            </div>

            <!-- Add-ons -->
            <div class="form-group">
                <label for="addons">Add-ons:</label><br>
                <input type="checkbox" name="addons[]" value="extra_sauce"> Extra Sauce (+RM0.99)<br>
                <input type="checkbox" name="addons[]" value="add_chicken"> Add Chicken (+RM2.99)<br>
            </div>

            <button type="submit" name="add_to_cart">Add to Cart</button>
        </form>
        <a href="menu.php?table_number=<?php echo $table_number; ?>"><button>Back to Menu</button></a>
    </div>
</body>
</html>
