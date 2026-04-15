<?php
// Start the session to store the table number after submission
session_start();

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['table_number'])) {
    $table_number = $_POST['table_number'];

    // Validate the table number (ensure it's a positive integer)
    if (is_numeric($table_number) && $table_number > 0) {
        // Store the table number in the session
        $_SESSION['table_number'] = $table_number;

        // Redirect to the menu page with the table number in the URL
        header("Location: menu.php?table_number=" . $table_number);
        exit();
    } else {
        $error_message = "Please enter a valid table number.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Table Number</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        /* Table number page specific styles */
        body {
            background: var(--bg-primary);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .form-container {
            background: var(--white);
            padding: var(--spacing-xxl);
            box-shadow: var(--shadow-xl);
            border-radius: var(--radius-lg);
            max-width: 400px;
            width: 90%;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Enter Your Table Number</h1>
        <form method="POST" action="ask_for_table_number.php">
            <div class="form-group">
                <label for="table_number" class="form-label">Table Number:</label>
                <input type="number" id="table_number" name="table_number" class="form-control" required min="1" placeholder="Enter table number">
            </div>
            
            <button type="submit" class="btn btn-success btn-block">Submit</button>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
