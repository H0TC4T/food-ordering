<?php
// Start session and include database connection
include('../db.php');

// Check if the menu item ID is provided in the URL
if (isset($_GET['id'])) {
    $item_id = intval($_GET['id']);

    // Fetch the menu item from the database
    $query = "SELECT * FROM menu_items WHERE item_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        echo "Menu item not found!";
        exit();
    }

    $menu_item = $result->fetch_assoc();
} else {
    echo "Invalid request!";
    exit();
}

// Handle form submission for updating menu item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $portion_size = $_POST['portion_size'];

    // Handle image upload
    if ($_FILES['image']['name']) {
        $image = $_FILES['image'];
        $image_name = time() . "_" . basename($image['name']);
        $image_tmp = $image['tmp_name'];
        $image_path = 'uploads/' . $image_name;

        if (move_uploaded_file($image_tmp, $image_path)) {
            $update_query = "UPDATE menu_items SET name = ?, description = ?, category = ?, price = ?, portion_size = ?, image = ? WHERE item_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("sssdssi", $name, $description, $category, $price, $portion_size, $image_name, $item_id);
        } else {
            echo "Error uploading image!";
            exit();
        }
    } else {
        $update_query = "UPDATE menu_items SET name = ?, description = ?, category = ?, price = ?, portion_size = ? WHERE item_id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("sssdsi", $name, $description, $category, $price, $portion_size, $item_id);
    }

    $stmt->execute();
    header("Location: menu.php");
    exit();
}

// Handle delete action
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete'])) {
    $delete_query = "DELETE FROM menu_items WHERE item_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    header("Location: menu.php");
    exit();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu Item</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General Styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
    color: #333;
}

.container {
    width: 80%;
    max-width: 800px;
    margin: 30px auto;
    background-color: #ffffff;
    padding: 20px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

/* Header */
h1 {
    font-size: 28px;
    color: #444;
    margin-bottom: 20px;
    text-align: center;
}

/* Form Styles */
form {
    display: flex;
    flex-direction: column;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
}

input[type="text"],
input[type="number"],
textarea,
select,
input[type="file"] {
    width: 100%;
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

textarea {
    resize: vertical;
    min-height: 80px;
}

button {
    background-color: #007bff;
    color: #ffffff;
    padding: 10px 15px;
    font-size: 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    margin-top: 10px;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #0056b3;
}

/* Button Links */
.btn-primary {
    background-color: #28a745;
    color: white;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    padding: 10px 15px;
    font-size: 16px;
    margin-top: 10px;
}

.btn-primary:hover {
    background-color: #218838;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    padding: 10px 15px;
    font-size: 16px;
    margin-top: 10px;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

/* Image Styles */
img {
    border-radius: 4px;
    margin-top: 10px;
}
    </style>
    <script>
        function togglePortionSize() {
            var category = document.getElementById('category').value;
            var portionSizeDiv = document.getElementById('portion-size-div');
            portionSizeDiv.style.display = (category === "Add-on") ? "none" : "block";
        }

        window.onload = function() {
            togglePortionSize();
        };
    </script>
</head>
<body>
    <div class="container">
        <h1>Edit Menu Item</h1>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="update" value="1">
            <div class="form-group">
                <label for="name">Item Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($menu_item['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" required><?php echo htmlspecialchars($menu_item['description']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category" onchange="togglePortionSize()">
                    <option value="Food" <?php echo ($menu_item['category'] === 'Food') ? 'selected' : ''; ?>>Food</option>
                    <option value="Drinks" <?php echo ($menu_item['category'] === 'Drinks') ? 'selected' : ''; ?>>Drinks</option>
                    <option value="Dessert" <?php echo ($menu_item['category'] === 'Dessert') ? 'selected' : ''; ?>>Dessert</option>
                </select>
            </div>
            <div class="form-group" id="portion-size-div">
                <label for="portion_size">Portion Size</label>
                <select id="portion_size" name="portion_size">
                    <option value="small" <?php echo ($menu_item['portion_size'] === 'small') ? 'selected' : ''; ?>>Small</option>
                    <option value="medium" <?php echo ($menu_item['portion_size'] === 'medium') ? 'selected' : ''; ?>>Medium</option>
                    <option value="large" <?php echo ($menu_item['portion_size'] === 'large') ? 'selected' : ''; ?>>Large</option>
                </select>
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" value="<?php echo htmlspecialchars($menu_item['price']); ?>" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" id="image" name="image">
                <?php if ($menu_item['image']): ?>
                    <img src="uploads/<?php echo htmlspecialchars($menu_item['image']); ?>" width="50">
                <?php endif; ?>
            </div>
            <button type="submit" class="btn-primary">Update</button>
        </form>
        <form method="POST" style="margin-top: 20px;">
            <input type="hidden" name="delete" value="1">
            <button type="submit" class="btn-secondary" onclick="return confirm('Are you sure you want to delete this item?');">Delete</button>
        </form>
        <a href="menu.php" class="btn-secondary">Back to Menu</a>
    </div>
</body>
</html>