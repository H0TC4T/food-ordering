<?php
session_start();
include('../db.php'); // Connect to your database

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Validate table number from query string
$table_number = isset($_GET['table_number']) ? intval($_GET['table_number']) : null;
if ($table_number === null || $table_number <= 0) {
    echo "<script>alert('Invalid access! Please scan the QR code to access the menu.');</script>";
    exit();
}

// Store table number in session
$_SESSION['table_number'] = $table_number;

// Get cart item count
$cart_item_count = isset($_SESSION['order']) ? count($_SESSION['order']) : 0;

// Get selected category from query string
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'all';

// Fetch menu items based on the selected category
$sql = $selected_category === 'all' ? 
    "SELECT * FROM menu_items" : 
    "SELECT * FROM menu_items WHERE category = ?";
$stmt = $conn->prepare($sql);

if ($selected_category !== 'all') {
    $stmt->bind_param("s", $selected_category);
}

$stmt->execute();
$result = $stmt->get_result();
$menu_items = ($result && $result->num_rows > 0) ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Fetch all distinct categories for the navigation bar
$category_query = "SELECT DISTINCT category FROM menu_items";
$category_result = $conn->query($category_query);
$categories = ($category_result && $category_result->num_rows > 0) ? $category_result->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Menu - Table No <?php echo $table_number; ?></title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        /* Menu page specific styles */
        .action-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-lg);
        }

        .cart-button, .view-order-button {
            position: relative;
            display: inline-block;
        }

        .cart-icon, .view-order-icon {
            width: 50px;
            height: 50px;
            object-fit: contain;
            cursor: pointer;
            transition: transform var(--transition-fast);
        }

        .cart-icon:hover, .view-order-icon:hover {
            transform: scale(1.1);
        }

        .cart-count {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--accent-red);
            color: var(--text-white);
            font-size: var(--font-size-xs);
            font-weight: 600;
            padding: 2px 5px;
            border-radius: 50%;
            transform: translate(50%, -50%);
            box-shadow: var(--shadow-sm);
        }

        .menu-items {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--spacing-lg);
        }

        .menu-item {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            text-align: center;
            transition: all var(--transition-normal);
            cursor: pointer;
        }

        .menu-item:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .menu-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .menu-item-content {
            padding: var(--spacing-lg);
        }

        .menu-item h3 {
            font-size: var(--font-size-lg);
            color: var(--text-primary);
            margin: var(--spacing-md) 0;
        }

        .menu-item-price {
            font-size: var(--font-size-lg);
            font-weight: 600;
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Food Menu - Table No: <?php echo $table_number; ?></h1>
        <div class="action-buttons">
            <!-- Cart Button -->
            <div class="cart-button">
                <a href="cart.php?table_number=<?php echo $table_number; ?>">
                    <img src="cart-icon.png" alt="Cart" class="cart-icon">
                </a>
                <span class="cart-count"><?php echo $cart_item_count; ?></span>
            </div>
            <!-- View Order Button -->
            <div class="view-order-button">
                <a href="view_order.php?table_number=<?php echo $table_number; ?>">
                    <img src="view-order-icon.png" alt="View Order" class="view-order-icon">
                </a>
            </div>
        </div>
        <!-- Category Navigation Bar -->
        <div class="nav-bar">
            <a href="menu.php?table_number=<?php echo $table_number; ?>&category=all" 
            class="nav-link <?php echo $selected_category === 'all' ? 'active' : ''; ?>">All</a>
            <?php foreach ($categories as $category): ?>
                <a href="menu.php?table_number=<?php echo $table_number; ?>&category=<?php echo urlencode($category['category']); ?>" 
                class="nav-link <?php echo $selected_category === $category['category'] ? 'active' : ''; ?>" 
                aria-label="Filter by <?php echo htmlspecialchars($category['category']); ?>">
                <?php echo htmlspecialchars($category['category']); ?>
                </a>
            <?php endforeach; ?>
        </div>
        <!-- Menu Items -->
        <div class="menu-items">
            <?php foreach ($menu_items as $item): ?>
                <div class="menu-item">
                    <a href="food_details.php?item_id=<?php echo $item['item_id']; ?>&table_number=<?php echo $table_number; ?>">
                        <img src="<?php echo $item['image'] ? '../Counter/uploads/' . htmlspecialchars($item['image']) : 'default-placeholder.png'; ?>" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="menu-item-content">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="menu-item-price">RM <?php echo number_format($item['price'], 2); ?></p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
