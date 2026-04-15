<?php
session_start();
include('../db.php');

// Get the table number from the query string
$table_number = isset($_GET['table_number']) ? intval($_GET['table_number']) : null;

// Ensure cart exists in session
if (!isset($_SESSION['order'])) {
    $_SESSION['order'] = [];
}

// Handle adding an item to the cart along with add-ons
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $item_id = $_POST['item_id'];
    $quantity = $_POST['quantity'];
    $addons = isset($_POST['addons']) ? $_POST['addons'] : []; // Get selected add-ons
    
    // Get item details from database
    $query = "SELECT * FROM menu WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();
    
    // Add item to session with add-ons
    $_SESSION['order'][$item_id] = [
        'name' => $item['name'],
        'price' => $item['price'],
        'quantity' => $quantity,
        'addons' => $addons,  // Store add-ons
        'image' => $item['image']
    ];

    header("Location: cart.php?table_number=$table_number");
    exit();
}

// Remove item
if (isset($_GET['remove_item_id'])) {
    $remove_item_id = $_GET['remove_item_id'];
    unset($_SESSION['order'][$remove_item_id]);
    header("Location: cart.php?table_number=$table_number&message=Item Removed");
    exit();
}

// Calculate total
$total_amount = 0;
foreach ($_SESSION['order'] as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        /* Cart page specific styles */
        .cart-summary {
            padding: 0;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: var(--spacing-lg);
            padding: var(--spacing-lg);
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            margin-bottom: var(--spacing-md);
        }

        .cart-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: var(--radius-md);
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }

        .quantity-section {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }

        .quantity-section input {
            width: 60px;
            text-align: center;
        }

        .total-amount {
            font-size: var(--font-size-2xl);
            color: var(--text-primary);
            font-weight: 600;
            margin: var(--spacing-xl) 0;
            text-align: center;
            padding: var(--spacing-lg);
            background: var(--light-gray);
            border-radius: var(--radius-md);
        }

        .back-to-menu {
            display: inline-block;
            margin-top: var(--spacing-lg);
            text-align: center;
        }

        @media (max-width: 768px) {
            .cart-item {
                flex-direction: column;
                align-items: flex-start;
                text-align: center;
            }

            .cart-item img {
                align-self: center;
            }

            .cart-item-controls {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Shopping Cart - Table No: <?php echo $table_number; ?></h1>

        <?php if (isset($_GET['message'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['message']); ?></div>
        <?php endif; ?>

        <div class="cart-summary">
            <h2>Your Cart</h2>

            <?php if (empty($_SESSION['order'])): ?>
                <div class="card">
                    <p class="text-center">Your cart is empty. <a href="menu.php?table_number=<?php echo $table_number; ?>" class="btn btn-primary">Go back to the menu</a></p>
                </div>
            <?php else: ?>
                <?php foreach ($_SESSION['order'] as $item_id => $item): ?>
                    <div class="cart-item">
                        <img src="../Counter/uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="cart-item-info">
                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p class="text-muted">Price: RM <?php echo number_format($item['price'], 2); ?></p>
                        </div>
                        <div class="cart-item-controls">
                            <form method="POST" action="cart.php?table_number=<?php echo $table_number; ?>" class="quantity-section">
                                <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
                                <label for="quantity_<?php echo $item_id; ?>">Qty:</label>
                                <input type="number" id="quantity_<?php echo $item_id; ?>" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="form-control form-control-sm" required>
                                <button type="submit" name="update_quantity" class="btn btn-sm btn-primary">Update</button>
                            </form>
                            <a href="cart.php?remove_item_id=<?php echo $item_id; ?>&table_number=<?php echo $table_number; ?>" class="btn btn-sm btn-danger">Remove</a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="total-amount">
                    <p>Total Amount: RM <?php echo number_format($total_amount, 2); ?></p>
                </div>

                <form action="checkout.php" method="POST">
                    <input type="hidden" name="table_number" value="<?php echo $table_number; ?>">
                    <button type="submit" name="proceed_to_checkout" class="btn btn-success btn-lg btn-block">Proceed to Checkout</button>
                </form>
            <?php endif; ?>
            
            <div class="text-center">
                <a href="menu.php?table_number=<?php echo htmlspecialchars($table_number); ?>" class="btn btn-outline">Back to Menu</a>
            </div>
        </div>
    </div>
</body>
</html>





