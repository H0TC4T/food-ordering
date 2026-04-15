<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Ordering System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Simple Homepage Styles */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .homepage-container {
            background: white;
            padding: 3rem 2rem;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }

        .logo {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .subtitle {
            color: #666;
            margin-bottom: 2rem;
            font-size: 1rem;
        }

        .options {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .option-card {
            background: white;
            border: 2px solid #e1e5e9;
            border-radius: 0.75rem;
            padding: 1.5rem;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .option-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            border-color: #667eea;
        }

        .option-icon {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
            display: block;
        }

        .option-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .option-description {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .customer-option {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .customer-option .option-title,
        .customer-option .option-description {
            color: white;
        }

        .customer-option:hover {
            background: #5a6fd8;
            border-color: #5a6fd8;
        }

        .footer {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #e1e5e9;
            color: #666;
            font-size: 0.85rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .homepage-container {
                padding: 2rem 1.5rem;
                margin: 1rem;
            }
            
            h1 {
                font-size: 1.75rem;
            }
            
            .logo {
                font-size: 2.5rem;
            }
            
            .option-card {
                padding: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <div class="homepage-container">
        <div class="logo">🍽️</div>
        <h1>Food Ordering System</h1>
        <p class="subtitle">Welcome! Choose how you'd like to proceed</p>
        
        <div class="options">
            <!-- Customer Option -->
            <a href="Customer/ask_for_table_number.php" class="option-card customer-option">
                <span class="option-icon">👥</span>
                <div class="option-title">Order Food</div>
                <div class="option-description">Browse our menu and place your order from your table</div>
            </a>
            
            <!-- Staff Login Option -->
            <a href="login.php" class="option-card">
                <span class="option-icon">👨‍💼</span>
                <div class="option-title">Staff Login</div>
                <div class="option-description">Access admin panel or kitchen management system</div>
            </a>
        </div>
        
        <div class="footer">
            <p>Scan the QR code at your table or click "Order Food" to get started</p>
        </div>
    </div>

    <script>
        // Simple page load animation
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.homepage-container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                container.style.transition = 'all 0.5s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>
