<?php
// Start session and check if the user is an admin


// Include database connection
include('../db.php');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $portion_size = isset($_POST['portion_size']) ? $_POST['portion_size'] : ''; // Optional portion size

    // Handle image upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $imageName = $_FILES['image']['name'];
        $imageTmpName = $_FILES['image']['tmp_name'];
        $imageSize = $_FILES['image']['size'];
        $imageError = $_FILES['image']['error'];

        // Validate the image (size and extension)
        $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $allowedExtensions = array('jpg', 'jpeg', 'png', 'gif');
        
        if (in_array($imageExt, $allowedExtensions) && $imageSize < 5000000) { // Max size: 5MB
            $imageNewName = uniqid('', true) . "." . $imageExt;
            $imageDestination = 'uploads/' . $imageNewName;

            if (move_uploaded_file($imageTmpName, $imageDestination)) {
                $image = $imageNewName; // Store image name in the database
            } else {
                $error = "There was an error uploading the image.";
            }
        } else {
            $error = "Invalid image type or size. Allowed types: JPG, JPEG, PNG, GIF. Max size: 5MB.";
        }
    }

    // Validate the inputs (basic validation)
    if (empty($name) || empty($description) || empty($price) || empty($category)) {
        $error = "All fields are required.";
    } else {
        // Insert the new menu item into the database
        $stmt = $conn->prepare("INSERT INTO menu_items (name, description, price, category, portion_size, image) 
                                VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsds", $name, $description, $price, $category, $portion_size, $image);

        if ($stmt->execute()) {
            $success = "New menu item added successfully!";
        } else {
            $error = "Failed to add menu item. Please try again.";
        }

        // Close the statement
        $stmt->close();
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Menu Item</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Basic Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Body Styling */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: #333;
    line-height: 1.6;
}

/* Container for the form */
.container {
    width: 50%;
    margin: 50px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Heading Style */
h1 {
    text-align: center;
    font-size: 2rem;
    color: #333;
    margin-bottom: 20px;
}

/* Form Group */
.form-group {
    margin-bottom: 20px;
}

/* Form Labels */
label {
    font-weight: bold;
    display: block;
    margin-bottom: 8px;
}

/* Input fields */
input[type="text"],
input[type="number"],
textarea,
select,
input[type="file"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 1rem;
}

/* Textarea styling */
textarea {
    height: 100px;
    resize: vertical;
}

/* Buttons Styling */
button {
    background-color: #28a745;
    color: white;
    font-size: 1rem;
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
    text-align: center;
}

/* Hover Effect for Buttons */
button:hover {
    background-color: #218838;
}

/* Secondary Button */
.btn-secondary {
    display: inline-block;
    text-align: center;
    background-color: #007bff;
    color: white;
    padding: 10px 15px;
    border-radius: 4px;
    margin-top: 20px;
    font-size: 1rem;
    text-decoration: none;
}

.btn-secondary:hover {
    background-color: #0056b3;
}

/* Alert Styling */
.alert {
    padding: 15px;
    margin-bottom: 20px;
    text-align: center;
    border-radius: 5px;
}

/* Success Alert */
.alert.success {
    background-color: #d4edda;
    color: #155724;
}

/* Error Alert */
.alert.error {
    background-color: #f8d7da;
    color: #721c24;
}

/* Portion Size Dropdown (Hidden initially for add-ons) */
#portion-size-div {
    display: block; /* Visible by default, hidden if category is Add-on */
}

/* Responsive Design for Mobile */
@media (max-width: 768px) {
    .container {
        width: 90%;
        margin: 20px auto;
    }

    h1 {
        font-size: 1.5rem;
    }

    button {
        font-size: 1rem;
    }

    .btn-secondary {
        font-size: 1rem;
    }
}

    </style>
    <script>
        // JavaScript to toggle portion size visibility based on category selection
        function togglePortionSize() {
            var category = document.getElementById("category").value;
            var portionSizeDiv = document.getElementById("portion-size-div");
            
            if (category === "add_on") {
                portionSizeDiv.style.display = "none"; // Hide portion size for add-ons
            } else {
                portionSizeDiv.style.display = "block"; // Show portion size for other categories
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Add New Menu Item</h1>

        <!-- Display error or success messages -->
        <?php if (isset($error)): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php elseif (isset($success)): ?>
            <div class="alert success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Add Menu Item Form -->
        <form action="addmenu.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Item Name</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" required></textarea>
            </div>

            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" min="0.01" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category" required onchange="togglePortionSize()">
                    <option value="food">Food</option>
                    <option value="drink">Drink</option>
                    <option value="dessert">Dessert</option>
                </select>
            </div>

            <!-- Portion Size (only shown when category is not "Add-on") -->
            <div class="form-group" id="portion-size-div">
                <label for="portion_size">Portion Size</label>
                <select id="portion_size" name="portion_size">
                    <option value="small">Small</option>
                    <option value="medium">Medium</option>
                    <option value="large">Large</option>
                </select>
            </div>

            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" id="image" name="image" accept="image/*">
            </div>

            <button type="submit" class="btn-primary">Add Menu Item</button>
        </form>

        <a href="menu.php" class="btn-secondary">Go Back to Menu</a>
    </div>
</body>
</html>
