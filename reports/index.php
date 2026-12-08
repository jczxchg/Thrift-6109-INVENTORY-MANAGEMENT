<?php
require_once '../config/database.php';

// Add Savings
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_savings'])) {
    $amount = (float) ($_POST['amount'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if ($amount <= 0 || $description === '') {
        header("Location: index.php?error=invalid");
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO savings (amount, description)
        VALUES (?, ?)
    ");

    $stmt->bind_param("ds", $amount, $description);

    if ($stmt->execute()) {
        header("Location: index.php?success=saved");
        exit;
    }

    die("Failed to save savings: " . $stmt->error);
}

// Total Revenue
$revenueResult = $conn->query("
    SELECT COALESCE(SUM(selling_price), 0) AS total_revenue
    FROM sales
");
$totalRevenue = $revenueResult->fetch_assoc()['total_revenue'];

// Items Sold
$soldResult = $conn->query("
    SELECT COUNT(*) AS total_sold
    FROM sales
");
$totalSold = $soldResult->fetch_assoc()['total_sold'];

// Available Products
$availableResult = $conn->query("
    SELECT COUNT(*) AS total_available
    FROM products
    WHERE stock > 0
");
$totalAvailable = $availableResult->fetch_assoc()['total_available'];

// Total Items Listed (sold + available)
$itemsListedResult = $conn->query("
    SELECT COUNT(*) AS total_items
    FROM products
");

$totalItemsListed = $itemsListedResult->fetch_assoc()['total_items'];
// Total Savings
$savingsResult = $conn->query("
    SELECT COALESCE(SUM(amount), 0) AS total_savings
    FROM savings
");

$totalSavings = $savingsResult->fetch_assoc()['total_savings'];

// Savings History
$savingsHistory = $conn->query("
    SELECT id, amount, description, created_at
    FROM savings
    ORDER BY created_at DESC
");

// Daily Sales Records
$dailySalesResult = $conn->query("
    SELECT
        DATE(sold_at) AS sale_date,
        SUM(selling_price) AS daily_revenue
    FROM sales
    GROUP BY DATE(sold_at)
    ORDER BY sale_date ASC
");

$salesDates = [];
$salesRevenue = [];

while ($row = $dailySalesResult->fetch_assoc()) {
    $salesDates[] = $row['sale_date'];
    $salesRevenue[] = (float) $row['daily_revenue'];
}
?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        Something went wrong. Please check your input and try again.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports | Thrift6109</title>
    <link rel="icon" type="image/png" href="../assets/images/logo.png">

    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="dashboard-layout">

        <?php include '../includes/sidebar.php'; ?>

        <main class="main-content">
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php if ($_GET['success'] === 'saved'): ?>
                        Savings added successfully!
                    <?php elseif ($_GET['success'] === 'deleted'): ?>
                        Savings record deleted successfully!
                    <?php endif; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="topbar">
                <div>
                    <h1>Reports</h1>
                </div>
                <div class="avatar">A</div>
            </div>

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="content-card report-stat-card" style="background-color: #BCBDE2;">
                        <b class="d-block mb-1">Total Revenue</b>
                        <h3>₱<?= number_format((float) $totalRevenue, 2); ?></h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="content-card report-stat-card" style="background-color: #D6938A;">
                        <b class="d-block mb-1">Items Sold</b>
                        <h3><?= number_format((int) $totalSold); ?></h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="content-card report-stat-card" style="background-color: #8B84D7;">
                        <b class="d-block mb-1">Available Items</b>
                        <h3><?= number_format((int) $totalAvailable); ?></h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="content-card report-stat-card" style="background-color: #DCE4E2;">
                        <b class="d-block mb-1">Total Savings</b>
                        <code>Maribank Account</code>

                        <div class="d-flex align-items-center justify-content-between">
                            <h3 class="text-success mb-0">
                                ₱<?= number_format((float) $totalSavings, 2); ?>
                            </h3>

                            <button class="btn btn-primary btn-lg" data-bs-toggle="modal"
                                data-bs-target="#addSavingsModal">
                                <i class="bi bi-plus-lg"></i> Add Savings +
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="content-card report-stat-card" style="background-color: #9CDBD9;">
                        <b class="d-block mb-1">Total Items Listed</b>
                        <h3><?= number_format((int) $totalItemsListed); ?></h3>
                    </div>
                </div>

            </div>
            <div class="content-card report-stat-card">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h4>Sales Performance</h4>
                        <p class="text-muted mb-0">View revenue</p>
                    </div>

                    <select id="salesDateFilter" class="form-select" style="width: 170px;">
                        <option value="7">Last 7 Days</option>
                        <option value="30">Last 30 Days</option>
                        <option value="month">This Month</option>
                        <option value="year">This Year</option>
                    </select>
                </div>

                <div style="height: 320px;">
                    <canvas id="salesPerformanceChart"></canvas>
                </div>
                <!-- Savings History -->
                <div class="content-card report-stat-card mt-4" style="background-color: #F8F8F8;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Savings History</h5>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Action</th>

                                </tr>
                            </thead>

                            <tbody>
                                <?php if ($savingsHistory && $savingsHistory->num_rows > 0): ?>
                                    <?php while ($saving = $savingsHistory->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <?= date('M d, Y', strtotime($saving['created_at'])); ?>
                                            </td>

                                            <td class="text-success fw-semibold">
                                                ₱<?= number_format((float) $saving['amount'], 2); ?>
                                            </td>

                                            <td>
                                                <form method="POST" action="delete_savings.php"
                                                    onsubmit="return confirm('Delete this savings record?');">

                                                    <input type="hidden" name="id" value="<?= (int) $saving['id']; ?>">

                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>

                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            No savings records found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>

        </main>

    </div>

    <script src="../assets/vendor/chartjs/chart.umd.min.js"></script>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const ctx = document.getElementById("salesPerformanceChart");
            const dateFilter = document.getElementById("salesDateFilter");

            const allDates = <?= json_encode($salesDates); ?>;
            const allRevenue = <?= json_encode($salesRevenue); ?>;

            const salesChart = new Chart(ctx, {
                type: "bar",

                data: {
                    labels: [],
                    datasets: [{
                        label: "Daily Revenue (₱)",
                        data: [],
                        backgroundColor: "#315ee8",
                        borderRadius: 6
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: true
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return "₱" + value;
                                }
                            }
                        }
                    }
                }
            });

            function updateChart() {

                const filter = dateFilter.value;
                const today = new Date();
                today.setHours(0, 0, 0, 0);

                const todayString = today.getFullYear() + "-" +
                    String(today.getMonth() + 1).padStart(2, "0") + "-" +
                    String(today.getDate()).padStart(2, "0");

                const filteredDates = [];
                const filteredRevenue = [];

                allDates.forEach(function (date, index) {

                    const saleDate = new Date(date + "T00:00:00");
                    let includeDate = false;

                    const saleString = date;

                    if (filter === "7" || filter === "30") {

                        const days = parseInt(filter);
                        const startDate = new Date(today);
                        startDate.setDate(today.getDate() - (days - 1));

                        includeDate = saleDate <= today &&
                            saleDate >= startDate;

                    } else if (filter === "month") {

                        includeDate =
                            saleDate.getMonth() === today.getMonth() &&
                            saleDate.getFullYear() === today.getFullYear();

                    } else if (filter === "year") {

                        includeDate =
                            saleDate.getFullYear() === today.getFullYear();

                    }

                    if (includeDate) {
                        filteredDates.push(
                            saleDate.toLocaleDateString("en-US", {
                                month: "short",
                                day: "numeric"
                            })
                        );

                        filteredRevenue.push(allRevenue[index]);
                    }

                });

                salesChart.data.labels = filteredDates;
                salesChart.data.datasets[0].data = filteredRevenue;
                salesChart.update();
            }

            dateFilter.addEventListener("change", updateChart);

            updateChart();

        });
    </script>
    <!-- Add Savings Modal -->
    <div class="modal fade" id="addSavingsModal" tabindex="-1" aria-labelledby="addSavingsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <form method="POST" action="index.php">

                    <div class="modal-header">
                        <h5 class="modal-title" id="addSavingsModalLabel">Add Savings</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label for="savingsAmount" class="form-label">Amount (₱)</label>
                            <input type="number" class="form-control" id="savingsAmount" name="amount" min="0.01"
                                step="0.01" placeholder="Enter amount" required>
                        </div>

                        <div class="mb-3">
                            <label for="savingsDescription" class="form-label">Description</label>
                            <input type="text" class="form-control" id="savingsDescription" name="description"
                                maxlength="255" placeholder="additional savings">
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                        <button type="submit" name="add_savings" class="btn btn-primary">
                            Save Savings
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
    <script>
        setTimeout(function () {
            document.querySelectorAll('.alert').forEach(function (alert) {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            });
        }, 1000);
    </script>
</body>

</html>