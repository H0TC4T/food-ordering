<?php
// Include the database connection
include('../db.php');

// Fetch orders from the database (Pending or In Progress orders)
$sql = "SELECT * FROM orders WHERE status = 'Pending' OR status = 'In Progress' ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Error fetching orders: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitchen Orders</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        /* Kitchen page specific styles */
        .kitchen-alert {
            background: var(--accent-red);
            color: var(--text-white);
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0% { background-color: var(--accent-red); }
            50% { background-color: #ff9999; }
            100% { background-color: var(--accent-red); }
        }

        .logout-btn {
            position: absolute;
            top: var(--spacing-lg);
            right: var(--spacing-lg);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="d-flex justify-between align-center">
            <h1>Kitchen Orders</h1>
            <a href="../logout.php" class="btn btn-secondary logout-btn">Logout</a>
        </div>
        
        <?php
        // Show success or error messages based on the URL parameters
        if (isset($_GET['success'])) {
            echo "<div class='alert alert-success'>Order marked as ready!</div>";
        } elseif (isset($_GET['error'])) {
            echo "<div class='alert alert-danger'>There was an error updating the order.</div>";
        }
        ?>

        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Food & Drinks</th>
                        <th>Table No.</th>
                        <th>Remarks</th>
                        <th>Order Type</th>
                        <th>Status</th>
                        <th>Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <?php
                        $createdAt = strtotime($row['created_at']);
                        $currentTime = time();
                        $timeDifference = $currentTime - $createdAt;
                        $warning = $timeDifference > 30 * 60; // 30 minutes in seconds
                        ?>
                        <tr <?php echo $warning ? 'class="kitchen-alert"' : ''; ?>>
                            <td><?php echo $row['order_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['food_and_drinks']); ?></td>
                            <td><?php echo htmlspecialchars($row['table_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['remarks']) ?: 'No remarks'; ?></td>
                            <td><?php echo htmlspecialchars($row['order_type']); ?></td>
                            <td>
                                <span class="badge badge-<?php 
                                    echo $row['status'] === 'Ready to Serve' ? 'success' : 
                                        ($row['status'] === 'In Progress' ? 'warning' : 'info'); 
                                ?>">
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('Y-m-d H:i:s', strtotime($row['created_at'])); ?></td>
                            <td>
                                <?php if ($row['status'] != 'Ready to Serve'): ?>
                                    <a href="javascript:void(0);" class="btn btn-success" onclick="markReady(<?php echo $row['order_id']; ?>)">Mark as Ready</a>
                                <?php else: ?>
                                    <span class="text-muted">Already Ready</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function playWarningSound() {
            var audio = new Audio('warning.mp3'); // Ensure the correct path
            audio.loop = true; // Set the audio to loop
            audio.play().catch(err => console.error('Error playing audio:', err));
        }

        function notifyWaiter(orderId) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "notify_waiter.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    alert("Waiter has been notified.");
                }
            };
            xhr.send("order_id=" + orderId);
        }

        function markReady(orderId) {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "mark_ready.php?order_id=" + orderId, true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                var response = JSON.parse(xhr.responseText);

                if (response.success) {
                    // If there is a warning flag, play the warning sound
                    if (response.warning) {
                        playWarningSound();
                    } else {
                        stopWarningSound(); // Ensure the sound stops if no warning
                    }
                    notifyWaiter(orderId);
                    location.reload();
                } else {
                    alert("Failed to mark the order as ready.");
                }
            } catch (e) {
                console.error("Error parsing response:", e);
            }
        }
    };
    xhr.send();
}


        function stopWarningSound() {
            var audio = new Audio('warning.mp3');
            audio.pause(); // Stop playing
            audio.currentTime = 0; // Reset to the beginning
        }
    </script>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
