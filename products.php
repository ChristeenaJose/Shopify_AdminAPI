<?php
require_once 'auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Premium App</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .container {
            max-width: 800px;
        }

        /* Wider container for grid */

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
            max-height: 60vh;
            overflow-y: auto;
            padding-right: 10px;
            /* Space for scrollbar */
        }

        /* Custom Scrollbar */
        .product-grid::-webkit-scrollbar {
            width: 6px;
        }

        .product-grid::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1);
        }

        .product-grid::-webkit-scrollbar-thumb {
            background: var(--accent-color);
            border-radius: 3px;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            animation: fadeInStagger 0.5s ease forwards;
            opacity: 0;
            cursor: default;
        }

        .product-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            border-color: var(--secondary-accent);
        }

        .product-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #fff;
        }

        .product-id {
            font-size: 0.8rem;
            color: var(--text-secondary);
            font-family: monospace;
        }

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card" style="transform: none; animation: none; opacity: 1;">
            <div class="header-actions">
                <a href="dashboard.php" style="color: var(--text-secondary); text-decoration: none;">← Back to
                    Dashboard</a>
                <h2>Shopify Products</h2>
            </div>

            <div id="loading" class="status-indicator status-loading">Fetching data from Shopify...</div>
            <div id="error" class="status-indicator status-error" style="display: none;"></div>

            <div id="grid" class="product-grid"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const grid = document.getElementById('grid');
            const loading = document.getElementById('loading');
            const errorDiv = document.getElementById('error');

            try {
                const response = await fetch('api/get_products.php');
                const data = await response.json();

                if (data.products) {
                    loading.style.display = 'none';
                    data.products.forEach((product, index) => {
                        const el = document.createElement('div');
                        el.className = 'product-card';
                        el.style.animationDelay = (index * 0.1) + 's';
                        el.innerHTML = `
                            <div class="product-title">${product.title}</div>
                            <div class="product-id">ID: ${product.id}</div>
                        `;
                        grid.appendChild(el);
                    });
                } else {
                    throw new Error(data.message || 'Failed to load products');
                }
            } catch (err) {
                loading.style.display = 'none';
                errorDiv.innerText = 'Error: ' + err.message;
                errorDiv.style.display = 'block';
            }
        });
    </script>
</body>

</html>