<?php
require_once 'config/database.php';

// Get Dashboard Bible Verse
$verseResult = $conn->query("
    SELECT verse, reference
    FROM dashboard_verse
    WHERE id = 1
");

$dashboardVerse = $verseResult->fetch_assoc();

// Total registered products
$totalProducts = $conn->query("
    SELECT COUNT(*) AS total
    FROM products
")->fetch_assoc()['total'];

// Total available stock
$totalProfit = $conn->query("
    SELECT COALESCE(SUM(selling_price - purchase_cost), 0) AS total
    FROM sales
")->fetch_assoc()['total'];

// Total sales revenue
$totalSales = $conn->query("
    SELECT COALESCE(SUM(selling_price), 0) AS total
    FROM sales
")->fetch_assoc()['total'];

// Total items sold
$itemsSold = $conn->query("
    SELECT COUNT(*) AS total
    FROM sales
")->fetch_assoc()['total'];

// Get product distribution by category
$categoryStats = $conn->query("
    SELECT
        COALESCE(categories.category_name, 'Uncategorized') AS category_name,
        SUM(products.stock) AS total
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.id
    GROUP BY categories.id, categories.category_name
    ORDER BY categories.category_name ASC
");

$categoryLabels = [];
$categoryValues = [];

while ($category = $categoryStats->fetch_assoc()) {
    $categoryLabels[] = $category['category_name'];
    $categoryValues[] = (int) $category['total'];
}

// Get the 5 most recently added products
$recentProducts = $conn->query("
    SELECT
        products.product_code,
        products.product_name,
        products.price,
        products.stock,
        products.image,
        categories.category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.id
    ORDER BY products.created_at DESC
    LIMIT 5
");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thrift6109</title>
    <link rel="icon" type="image/png" href="assets/images/logo.png">

    <!-- Local Bootstrap CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>


<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">


        <!-- Dashboard Header -->
        <div class="topbar">

            <div>
                <div class="eyebrow">Thrift_6109 INVENTORY MANAGEMENT</div>
                <h1>Dashboard</h1>
            </div>

            <div class="topbar-meta">
                <span id="currentDate" class="fw-bold"></span>
                <div class="avatar">Admin</div>
            </div>
        </div>
        <div class="daily-verse">
            "<?= htmlspecialchars($dashboardVerse['verse'] ?? ''); ?>"
            <small>
                — <?= htmlspecialchars($dashboardVerse['reference'] ?? ''); ?>
            </small>
        </div>

        <!-- Welcome Section -->
        <div class="welcome-row">

            <div>
                <h2>Welcome back, Admin! 👋</h2>
            </div>

        </div>

        <!-- Dashboard Statistics -->
        <div class="stats-grid">

            <div class="stat-card bg-warning">
                <div class="stat-icon blue">📦</div>
                <b>Total Items</b>
                <h3><?= (int) $totalProducts; ?></h3>
                <p style="color: white;">Registered items</p>
            </div>

            <div class="stat-card" style="background-color: #20c997;">
                <div class="stat-icon purple">📊</div>
                <b>Total Profit</b>
                <h3>₱<?= number_format((float) $totalProfit, 2); ?></h3>
            </div>

            <div class="stat-card" style="background-color: #0dcaf0">
                <div class="stat-icon orange">💰</div>
                <b>Total Sales</b>
                <h3>₱<?= number_format((float) $totalSales, 2); ?></h3>
                <p style="color: white;">Total sales revenue</p>
            </div>

            <div class="stat-card" style="background-color: #f94449">
                <div class="stat-icon green">🛍️</div>
                <b>Items Sold</b>
                <h3><?= (int) $itemsSold; ?></h3>
                <p style="color: white;">Successfully sold items</p>
            </div>

        </div>


        <!-- Charts Section -->
        <div class="charts-grid">

            <!-- Stock Movement Chart -->
            <div class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Stock Overview</h2>
                        <p>Monthly stock movement</p>
                    </div>
                    <span class="tag">Monthly</span>
                </div>

                <div class="chart-area">
                    <canvas id="movementChart"></canvas>
                </div>

                <p id="movementMessage" class="chart-message">
                    Chart.js is unavailable.
                </p>
            </div>

            <!-- Stock Distribution Chart -->
            <div class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Stock Distribution</h2>
                        <p>Inventory by category</p>
                    </div>
                    <span class="tag">Categories</span>
                </div>

                <div class="chart-area doughnut-area">
                    <canvas id="categoryChart"></canvas>
                </div>

                <p id="categoryMessage" class="chart-message">
                    Chart.js is unavailable.
                </p>
            </div>

        </div>


        <!-- Recent Products -->
        <div class="panel">
            <div class="panel-heading">
                <div>
                    <h2>Recent Products</h2>
                    <code>Latest products added</code>
                </div>
                <a href="inventory/" class="tag">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product Code</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <!-- <th>Stock</th> -->
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($recentProducts && $recentProducts->num_rows > 0): ?>
                            <?php while ($product = $recentProducts->fetch_assoc()): ?>
                                <?php
                                $stock = (int) $product['stock'];
                                $status = ($stock > 0) ? 'Available' : 'Sold';
                                $statusClass = ($stock > 0) ? 'available' : 'out';
                                ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($product['image'])): ?>
                                            <img src="uploads/products/<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                                alt="<?= htmlspecialchars($product['product_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                                style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                        <?php else: ?>
                                            <span class="text-muted">No image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="code"><?= htmlspecialchars($product['product_code']); ?></td>
                                    <td class="product-name"><?= htmlspecialchars($product['product_name']); ?></td>
                                    <td><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></td>
                                    <td>₱<?= number_format((float) $product['price'], 2); ?></td>
                                    <!-- <td><?= $stock; ?></td> -->
                                    <td>
                                        <span class="stock-badge <?= $statusClass; ?>">
                                            <?= $status; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No products found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Dashboard Footer -->
        <footer class="footer-note">
            © 2026 Thrift6109 Inventory Management System
            <span>|</span>
            All Rights Reserved.
        </footer>

    </div>

    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/chartjs/chart.umd.min.js"></script>
    <!-- Temporary Dashboard Data -->
    <script>
        window.dashboardData = {
            months: ["January", "February", "March", "April", "May", "June"],
            stockIn: [120, 150, 180, 140, 200, 230],
            stockOut: [80, 100, 130, 110, 160, 170],

            categoryLabels: <?= json_encode($categoryLabels); ?>,
            categoryValues: <?= json_encode($categoryValues); ?>
        };
    </script>

    <!-- Dashboard Charts -->
    <script src="assets/js/dashboard.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const dateElement = document.getElementById("currentDate");

            if (dateElement) {
                dateElement.textContent = new Date().toLocaleDateString(
                    "en-PH",
                    {
                        year: "numeric",
                        month: "long",
                        day: "numeric"
                    }
                );
            }
        });
    </script>
</body>

</html>