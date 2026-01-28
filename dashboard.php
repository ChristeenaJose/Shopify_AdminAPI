<?php
require_once 'auth.php';
requireLogin();

$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
$join_date = date('F j, Y'); // Just for display
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Premium App</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .dashboard-grid {
            display: grid;
            gap: 2rem;
        }

        .logout-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            text-decoration: none;
            color: var(--text-secondary);
            font-size: 0.9rem;
            padding: 8px 16px;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
        }
    </style>
</head>

<body>
    <a href="logout.php" class="logout-btn">Logout</a>

    <div class="container">
        <div class="card">
            <div class="profile-info">
                <div class="avatar">
                    <?= strtoupper(substr($user_name, 0, 1)) ?>
                </div>
                <h2>
                    <?= htmlspecialchars($user_name) ?>
                </h2>
                <p style="color: var(--text-secondary)">
                    <?= htmlspecialchars($user_email) ?>
                </p>
            </div>

            <div class="action-section">
                <button id="updateBtn" class="btn">Update Product Details</button>
                <a href="products.php" class="btn btn-secondary"
                    style="height: auto; line-height: normal; display: block; box-sizing: border-box;">Fetch Products
                    Link Check</a>
                <button onclick="window.open('api/shopify_update.php', '_blank')" class="btn btn-secondary">Direct API
                    Link Check</button>

                <div id="apiStatus" class="status-indicator">
                    Ready to sync with Shopify
                </div>
            </div>
        </div>
    </div>

    <script>
        const btn = document.getElementById('updateBtn');
        const status = document.getElementById('apiStatus');

        btn.addEventListener('click', async () => {
            // UI Loading State
            btn.disabled = true;
            btn.style.opacity = '0.7';
            btn.innerText = 'Updating...';
            status.innerHTML = 'Connecting to Shopify Admin API...';
            status.className = 'status-indicator status-loading';

            try {
                const response = await fetch('api/shopify_update.php');
                const data = await response.json();

                if (data.success) {
                    status.innerHTML = '✔ ' + data.message;
                    status.className = 'status-indicator status-success';
                } else {
                    status.innerHTML = '⚠ ' + data.message;
                    status.className = 'status-indicator status-error';
                }
            } catch (error) {
                status.innerHTML = '❌ Network Error';
                status.className = 'status-indicator status-error';
            } finally {
                btn.disabled = false;
                btn.style.opacity = '1';
                btn.innerText = 'Update Product Details';
            }
        });
    </script>
</body>

</html>