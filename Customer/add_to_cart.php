<?php
session_start();
include('../db.php'); // Database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $food_id = intval($_POST['food_id']);
    $size = htmlspecialchars($_POST['size']);
    $addons = isset($_POST['addons']) ? $_POST['addons'] : [];
    $remarks = htmlspecialchars(trim($_POST['remarks']));

    // Fetch the base price of the selected food
    $query = "SELECT * FROM food_menu WHERE food_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $food_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $food = $result->fetch_assoc();

    if ($food) {
        $base_price = $food['price'];

        // Adjust price based on size
        $price = $base_price + ($size === 'big' ? 2.00 : 0.00);

        // Fetch and calculate add-on prices dynamically
        $addon_query = "SELECT price FROM addons WHERE name = ?";
        $addon_stmt = $conn->prepare($addon_query);

        foreach ($addons as $addon_name) {
            $addon_stmt->bind_param("s", $addon_name);
            $addon_stmt->execute();
            $addon_result = $addon_stmt->get_result();
            $addon = $addon_result->fetch_assoc();
            if ($addon) {
                $price += $addon['price'];
            }
        }

        // Prepare cart item
        $cart_item = [
            'food_id' => $food_id,
            'name' => $food['name'],
            'size' => $size,
            'addons' => $addons,
            'remarks' => $remarks,
            'price' => $price,
            'quantity' => 1, // Default quantity is 1
        ];

        // Add to cart or update existing item
        $exists = false;
        foreach ($_SESSION['order'] as &$existing_item) {
            if ($existing_item['food_id'] === $food_id && $existing_item['size'] === $size) {
                $existing_item['quantity'] += 1;
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            $_SESSION['order'][] = $cart_item;
        }

        header("Location: cart.php"); // Redirect to cart
        exit();
    } else {
        echo "Food item not found.";
    }
} else {
    echo "Invalid request.";
}
?>
