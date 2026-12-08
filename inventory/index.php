<?php
// Inventory Page

require_once '../config/database.php';

// Get product categories
$categories = $conn->query(
    "SELECT id, category_name FROM categories ORDER BY category_name ASC"
);

// Get all products with their category names
$products = $conn->query("
    SELECT
        products.id,
        products.product_code,
        products.product_name,
        products.price,
        products.stock,
        products.minimum_stock,
        categories.category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.id
    ORDER BY products.created_at DESC
");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thrift6109 | Inventory</title>
    <link rel="icon" type="image/png" href="../assets/images/logo.png">


    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show py-2 mb-2" role="alert">

                <?php
                if ($_GET['success'] === 'added') {
                    echo "Product added successfully!";
                } elseif ($_GET['success'] === 'updated') {
                    echo "Product updated successfully!";
                } elseif ($_GET['success'] === 'deleted') {
                    echo "Product deleted successfully!";
                } elseif ($_GET['success'] === 'sold') {
                    echo "Product marked as sold successfully!";
                }
                ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <div class="topbar">
            <div>
                <h1>Inventory</h1>
            </div>

            <div class="avatar">A</div>
        </div>

        <div class="welcome-row">
            <div>
                <h2>Items Inventory</h2>
                <p>Items Monitoring</p>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    + Add Item
                </button>
                <a href="../dashboard.php" class="btn btn-primary">
                    Total Items
                </a>
            </div>

        </div>

        <!-- Inventory Table Panel -->
        <div class="panel">

            <div class="panel-heading">
                <div>
                    <h2>All Items</h2>
                </div>


            </div>

            <!-- Search and Filter -->
            <div class="row g-2 mb-3">
                <div class="col-md-7">
                    <input type="text" id="searchProduct" class="form-control"
                        placeholder="Search item name or code...">
                </div>

                <div class="col-md-5">
                    <select id="categoryFilter" class="form-select">
                        <option value="">All Categories</option>

                        <?php
                        $filterCategories = $conn->query("
                            SELECT category_name
                            FROM categories
                            ORDER BY category_name ASC
                        ");

                        while ($category = $filterCategories->fetch_assoc()):
                            ?>
                            <option value="<?= htmlspecialchars($category['category_name']); ?>">
                                <?= htmlspecialchars($category['category_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <!-- Product Table -->
            <div class="table-responsive">
                <table class="table product-table" id="inventoryTable">

                    <thead>
                        <tr>
                            <th>ITEM CODE</th>
                            <th>ITEM NAME</th>
                            <th>CATEGORY</th>
                            <th>PRICE</th>
                            <!-- <th>STOCK</th> -->
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($products && $products->num_rows > 0): ?>
                            <?php while ($product = $products->fetch_assoc()): ?>
                                <?php
                                $stock = (int) $product['stock'];
                                $minimumStock = (int) $product['minimum_stock'];

                                if ($stock <= 0) {
                                    $status = 'SOLD OUT';
                                    $statusClass = 'out';
                                } else {
                                    $status = 'AVAILABLE';
                                    $statusClass = 'available';
                                }
                                ?>

                                <tr>
                                    <td class="code">
                                        <?= htmlspecialchars($product['product_code']); ?>
                                    </td>

                                    <td class="product-name">
                                        <?= htmlspecialchars($product['product_name']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?>
                                    </td>

                                    <td>
                                        ₱<?= number_format((float) $product['price'], 2); ?>
                                    </td>

                                    <!-- <td><?= $stock; ?></td> -->

                                    <td>
                                        <span class="stock-badge <?= $statusClass; ?>">
                                            <?= $status; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="view_product.php?id=<?= $product['id']; ?>" class="btn btn-sm btn-info">
                                            View
                                        </a>
                                        <a href="edit_product.php?id=<?= $product['id']; ?>" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="delete_product.php" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this product?');">

                                            <input type="hidden" name="id" value="<?= $product['id']; ?>">

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Delete
                                            </button>

                                        </form>
                                        <?php if ($product['stock'] > 0): ?>

                                            <form action="mark_sold.php" method="POST" class="d-inline"
                                                onsubmit="return confirm('Mark this product as sold?');">

                                                <input type="hidden" name="id" value="<?= $product['id']; ?>">

                                                <button type="submit" class="btn btn-sm btn-success">
                                                    Mark as Sold
                                                </button>

                                            </form>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">Sold</span>

                                        <?php endif; ?>
                                    </td>
                                </tr>

                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No item/s found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

        <!-- Go to sales report -->
        <div class="mt-3 text-end">
            <a href="../sales/index.php" class="btn btn-primary">
                Go to Sales Report
            </a>
        </div>

        <!-- Add Product Modal -->
        <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="addProductModalLabel">Add New Item</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <form id="addProductForm" action="add_product.php" method="POST" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label for="productCode" class="form-label">Item Code</label>
                                <input type="text" class="form-control" id="productCode" name="product_code"
                                    placeholder="Automatically generated" readonly required>
                            </div>

                            <div class="mb-3">
                                <label for="productName" class="form-label">Item Name</label>
                                <input type="text" class="form-control" id="productName" name="product_name" required>
                            </div>

                            <div class="mb-3">
                                <label for="productCategory" class="form-label">Category</label>
                                <select class="form-select" id="productCategory" name="category_id" required>

                                    <option value="">Select Category</option>

                                    <?php while ($category = $categories->fetch_assoc()): ?>
                                        <option value="<?= $category['id']; ?>">
                                            <?= htmlspecialchars($category['category_name']); ?>
                                        </option>
                                    <?php endwhile; ?>

                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="purchaseCost" class="form-label">Purchase Cost (₱)</label>
                                <input type="number" class="form-control" id="purchaseCost" name="purchase_cost" min="0"
                                    step="0.01" required>
                            </div>

                            <div class="mb-3">
                                <label for="productPrice" class="form-label">Selling Price (₱)</label>
                                <input type="number" class="form-control" id="productPrice" name="price" min="0"
                                    step="0.01" value="250" required>
                            </div>

                            <div class="mb-3">
                                <label for="productStock" class="form-label">Stock Quantity</label>
                                <input type="number" class="form-control" id="productStock" name="stock" min="1"
                                    value="1" readonly>
                            </div>

                            <div class="mb-3">
                                <label for="productImage" class="form-label">Item Image</label>
                                <input type="file" class="form-control" id="productImage" name="product_image"
                                    accept="image/jpeg,image/png,image/webp">
                                <small class="text-muted">Accepted formats: JPG, PNG, WEBP.</small>
                            </div>


                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    Save Product
                                </button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/inventory.js"></script>
    <script>
        setTimeout(function () {
            document.querySelectorAll('.alert').forEach(function (alert) {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            });
        }, 1000);
    </script>
</body>

</html>