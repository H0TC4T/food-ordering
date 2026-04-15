<?php
// Start session and check if the user is an admin


// Include database connection
include('../db.php');

// Fetch all menu items from the database
$query = "SELECT * FROM menu_items ORDER BY item_id DESC";
$result = $conn->query($query);

// Handle delete request
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];

    // Delete the menu item from the database
    $delete_query = "DELETE FROM menu_items WHERE item_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();

    // Redirect back to the menu page after deletion
    header("Location: menu.php");
    exit();
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Body and Container */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: #333;
    line-height: 1.6;
}

.container {
    width: 80%;
    margin: 30px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Heading */
h1 {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 20px;
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 12px;
    text-align: left;
}

th {
    background-color: #f4f4f4;
}

/* Buttons */
.btn-primary, .btn-secondary, .btn-danger {
    background-color: #007bff;
    color: white;
    font-size: 1rem;
    padding: 10px 20px;
    border-radius: 4px;
    text-decoration: none;
    display: inline-block;
    margin: 5px 0;
}

.btn-primary:hover, .btn-secondary:hover, .btn-danger:hover {
    background-color: #0056b3;
}

.btn-danger {
    background-color: #dc3545;
}

.btn-danger:hover {
    background-color: #c82333;
}

/* Image in Table */
img {
    border-radius: 4px;
}

/* Alert Styling */
.alert {
    padding: 15px;
    margin-bottom: 20px;
    text-align: center;
    border-radius: 5px;
}

.alert.success {
    background-color: #d4edda;
    color: #155724;
}

.alert.error {
    background-color: #f8d7da;
    color: #721c24;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        width: 95%;
    }

    table {
        font-size: 0.9rem;
    }

    h1 {
        font-size: 1.5rem;
    }
}

    </style>
</head>
<body>
    <div class="container">
        <h1>Menu Management</h1>
        
        <!-- Add New Menu Item Button -->
        <a href="addmenu.php" class="btn-primary">Add New Menu Item</a>

        <!-- Menu Items Table -->
        <table>
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Portion Size</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['description']); ?></td>
                            <td><?php echo htmlspecialchars($row['category']); ?></td>
                            <td><?php echo htmlspecialchars($row['price']); ?></td>
                            <td><?php echo htmlspecialchars($row['portion_size']); ?></td>
                            <td>
                                <?php if ($row['image']): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Image" width="50" height="50">
                                <?php else: ?>
                                    No Image
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Edit Link -->
                                <a href="editmenu.php?id=<?php echo $row['item_id']; ?>" class="btn-secondary"><button>Edit</button></a>

                                <!-- Delete Link -->
                                <a href="menu.php?delete=<?php echo $row['item_id']; ?>" class="btn-danger" onclick="return confirm('Are you sure you want to delete this item?')"><button>Delete</button></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No menu items found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="boss.php" class="btn-secondary">Back to Dashboard</a>
    </div>
</body>
</html>
