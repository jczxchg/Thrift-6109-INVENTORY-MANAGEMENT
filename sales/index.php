<?php
require_once '../config/database.php';

// Get all recorded sales
$sales = $conn->query("
    SELECT
        id,
        product_code,
        product_name,
        purchase_cost,
        selling_price,
        sold_at
    FROM sales
    ORDER BY sold_at DESC
");

// Calculate total sales
$totalSales = $conn->query("
    SELECT SUM(selling_price) AS total
    FROM sales
")->fetch_assoc()['total'] ?? 0;

// Calculate Total Capital (all products purchased)
$totalCapital = $conn->query("
    SELECT COALESCE(SUM(purchase_cost), 0) AS total
    FROM products
")->fetch_assoc()['total'];

// Calculate Total Profit (sold products only)
$totalProfit = $conn->query("
    SELECT COALESCE(SUM(selling_price - purchase_cost), 0) AS total
    FROM sales
")->fetch_assoc()['total'];

// Count sold items
$totalItems = $conn->query("
    SELECT COUNT(*) AS total
    FROM sales
")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thrift6109 | Sales History</title>
    <link rel="icon" type="image/png" href="../assets/images/logo.png">

    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content">

        <div class="topbar">
            <div>
                <h1>Sales History</h1>
            </div>
            <div class="avatar">A</div>
        </div>

        <div class="welcome-row">
            <div>
                <h2>Recorded Sales</h2>
                <p>Track all items sold</p>
            </div>

            <a href="../inventory/index.php" class="btn btn-primary">
                Back to Inventory
            </a>
        </div>

        <!-- Sales Summary -->
        <div class="row g-3 mb-4">

            <!-- Total Capital -->
            <div class="col-md-6 col-lg-4">
                <div class="panel">
                    <b class="mb-1">Total Capital</b>
                    <h2>₱<?= number_format((float) $totalCapital, 2); ?></h2>
                    <small class="text-muted">All items purchased</small>
                </div>
            </div>

            <!-- Total Profit -->
            <div class="col-md-6 col-lg-4">
                <div class="panel">
                    <b class="mb-1">Total Profit</b>
                    <h2 class="text-success">
                        ₱<?= number_format((float) $totalProfit, 2); ?>
                    </h2>
                    <small class="text-muted">Profit from sold items</small>
                </div>
            </div>

            <!-- Total Revenue -->
            <!-- <div class="col-md-6 col-lg-3">
                <div class="panel">
                    <b class="mb-1">Total Revenue</b>
                    <h2>₱<?= number_format((float) $totalSales, 2); ?></h2>
                    <small class="text-muted">Total selling price</small>
                </div>
            </div> -->

            <!-- Items Sold -->
            <div class="col-md-6 col-lg-4">
                <div class="panel">
                    <b class="mb-1">Items Sold</b>
                    <h2><?= (int) $totalItems; ?></h2>
                    <small class="text-muted">Total recorded sales</small>
                </div>
            </div>

        </div>

        <!-- Sales Table -->
        <div class="panel">

            <div class="panel-heading">
                <div>
                    <h2>Sales Records</h2>
                    <p>List of all successfully recorded sales.</p>
                </div>
            </div>

            <div class="table-responsive">

                <table class="table product-table">

                    <thead>
                        <tr>
                            <th>ITEM CODE</th>
                            <th>ITEM NAME</th>
                            <th>SELLING PRICE</th>
                            <th>CAPITAL</th>
                            <th>PROFIT</th>
                            <th>DATE SOLD</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($sales && $sales->num_rows > 0): ?>

                            <?php while ($sale = $sales->fetch_assoc()): ?>

                                <tr>
                                    <td class="code">
                                        <?= htmlspecialchars($sale['product_code']); ?>
                                    </td>

                                    <td class="product-name">
                                        <?= htmlspecialchars($sale['product_name']); ?>
                                    </td>

                                    <td>
                                        ₱<?= number_format((float) $sale['selling_price'], 2); ?>
                                    </td>

                                    <td class="purchase-cost">
                                        <?= htmlspecialchars($sale['purchase_cost']); ?>
                                    </td>

                                    <td class="text-success fw-semibold">
                                        ₱
                                        <?= number_format(
                                            (float) $sale['selling_price'] - (float) $sale['purchase_cost'],
                                            2
                                        ); ?>
                                    </td>

                                    <td>
                                        <?= date('M d, Y h:i A', strtotime($sale['sold_at'])); ?>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6" class="text-center align-middle py-5">
                                    <span class="text-muted">No sales records found.</span>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>