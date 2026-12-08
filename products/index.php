<?php
require_once '../config/database.php';

// Get all products for the catalog
$products = $conn->query("
    SELECT
        products.id,
        products.product_code,
        products.product_name,
        products.price,
        products.stock,
        products.image,
        categories.category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.id
    ORDER BY products.stock DESC, products.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thrift6109 | Products</title>
    <link rel="icon" type="image/png" href="../assets/images/logo.png">

    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .catalog-card {
            background: white;
            border: 1px solid #e9edf4;
            border-radius: 12px;
            overflow: hidden;
        }

        .catalog-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: #f3f4f6;
        }

        .catalog-placeholder {
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f3f4f6;
            color: #7e899d;
        }

        .catalog-info {
            padding: 15px;
        }

        .catalog-price {
            font-size: 20px;
            font-weight: bold;
            margin: 10px 0;
        }
    </style>
</head>

<body>

    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content">

        <div class="topbar">
            <div>
                <h1>Items</h1>
            </div>

            <div class="avatar">A</div>
        </div>

        <div class="welcome-row">
            <div>
                <h2>Item Catalog</h2>
            </div>
        </div>

        <div class="panel">
            <ul class="nav nav-tabs mb-4" id="productTabs">
                <li class="nav-item">
                    <button class="nav-link active fw-bold" data-status="all" type="button" style="color:blue">
                        ALL ITEMS
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-bold" data-status="available" type="button" style="color:green">
                        AVAILABLE
                    </button>
                </li>

                <li class="nav-item">
                    <button class="nav-link fw-bold" data-status="sold" type="button" style="color:red">
                        SOLD
                    </button>
                </li>
            </ul>

            <div class="row g-2 mb-4">
                <div class="col-md-7">
                    <input type="text" id="catalogSearch" class="form-control"
                        placeholder="Search product name or code...">
                </div>

                <div class="col-md-5">
                    <select id="catalogCategory" class="form-select">
                        <option value="">All Categories</option>

                        <?php
                        $catalogCategories = $conn->query("
        SELECT category_name
        FROM categories
        ORDER BY category_name ASC
    ");

                        while ($category = $catalogCategories->fetch_assoc()):
                            ?>
                            <option value="<?= htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?= htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>


            <div class="catalog-grid">

                <?php if ($products && $products->num_rows > 0): ?>

                    <?php while ($product = $products->fetch_assoc()): ?>

                        <div class="catalog-card"
                            data-name="<?= htmlspecialchars(strtolower($product['product_name']), ENT_QUOTES, 'UTF-8'); ?>"
                            data-code="<?= htmlspecialchars(strtolower($product['product_code']), ENT_QUOTES, 'UTF-8'); ?>"
                            data-category="<?= htmlspecialchars($product['category_name'] ?? 'Uncategorized', ENT_QUOTES, 'UTF-8'); ?>"
                            data-status="<?= (int) $product['stock'] > 0 ? 'available' : 'sold'; ?>">
                            <?php if (!empty($product['image'])): ?>

                                <img src="../uploads/products/<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="<?= htmlspecialchars($product['product_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                    class="catalog-image">

                            <?php else: ?>

                                <div class="catalog-placeholder">
                                    No Product Image
                                </div>

                            <?php endif; ?>

                            <div class="catalog-info">

                                <small class="text-muted">
                                    <?= htmlspecialchars($product['product_code']); ?>
                                </small>

                                <h5>
                                    <?= htmlspecialchars($product['product_name']); ?>
                                </h5>

                                <p class="text-muted mb-1">
                                    <?= htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?>
                                </p>

                                <div class="catalog-price">
                                    ₱<?= number_format((float) $product['price'], 2); ?>
                                </div>

                                <?php if ((int) $product['stock'] > 0): ?>
                                    <span class="badge bg-success">Available</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Sold</span>
                                <?php endif; ?>

                            </div>
                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="text-center text-muted py-5" style="grid-column: 1 / -1;">
                        No products available in the catalog.
                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const searchInput = document.getElementById("catalogSearch");
            const categoryFilter = document.getElementById("catalogCategory");
            const productCards = document.querySelectorAll(".catalog-card");
            const tabButtons = document.querySelectorAll("#productTabs .nav-link");

            tabButtons.forEach(function (tab) {
                tab.addEventListener("click", function () {

                    tabButtons.forEach(function (button) {
                        button.classList.remove("active");
                    });

                    tab.classList.add("active");

                    filterProducts();
                });
            });

            function filterProducts() {

                const searchValue = searchInput.value.toLowerCase().trim();
                const categoryValue = categoryFilter.value.toLowerCase();

                productCards.forEach(function (card) {

                    const name = card.dataset.name;
                    const code = card.dataset.code;
                    const category = card.dataset.category.toLowerCase();

                    const matchesSearch =
                        name.includes(searchValue) ||
                        code.includes(searchValue);

                    const matchesCategory =
                        categoryValue === "" ||
                        category.trim() === categoryValue.trim();

                    const activeTab = document.querySelector("#productTabs .nav-link.active");
                    const selectedStatus = activeTab.dataset.status;

                    const matchesStatus =
                        selectedStatus === "all" ||
                        card.dataset.status === selectedStatus;

                    card.style.display =
                        matchesSearch && matchesCategory && matchesStatus ? "" : "none";

                });
            }

            searchInput.addEventListener("input", filterProducts);
            categoryFilter.addEventListener("change", filterProducts);

        });
    </script>


</body>

</html>