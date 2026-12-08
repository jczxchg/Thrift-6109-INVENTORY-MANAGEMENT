<?php
require_once '../config/database.php';

// Get product ID
$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Get product details
$stmt = $conn->prepare("
    SELECT
        products.id,
        products.product_code,
        products.product_name,
        products.price,
        products.image,
        products.stock,
        products.created_at,
        categories.category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.id
    WHERE products.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: index.php");
    exit;
}

$status = ((int) $product['stock'] > 0) ? 'Available' : 'Sold';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thrift6109 | Product Details</title>

    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content">

        <div class="topbar">
            <div>
                <h1>Product Details</h1>
            </div>
            <div class="avatar">A</div>
        </div>

        <div class="welcome-row">
            <div>
                <p>Product code</p>
                <h2><?= htmlspecialchars($product['product_code']); ?></h2>
            </div>

            <a href="index.php" class="btn btn-secondary">
                Back to Inventory
            </a>
        </div>

        <div class="panel">

            <h1><?= htmlspecialchars($product['product_name']); ?></h1>
            <div class="row g-4">
                <div class="row g-4 align-items-start">

                    <!-- Product Image -->
                    <div class="col-md-5">
                        <?php if (!empty($product['image'])): ?>
                            <img src="../uploads/products/<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                alt="<?= htmlspecialchars($product['product_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                style="width: 100%; max-width: 350px; height: 350px; object-fit: cover; border-radius: 12px;">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center bg-light text-muted"
                                style="width: 100%; max-width: 350px; height: 350px; border-radius: 12px;">
                                No Product Image
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Product Information -->
                    <div class="col-md-7">

                        <div class="mb-3">
                            <strong>Selling Price</strong>
                            <h2>₱<?= number_format((float) $product['price'], 2); ?></h2>
                        </div>

                        <div class="mb-3">
                            <strong>Availability</strong>
                            <p>
                                <?php if ($status === 'Available'): ?>
                                    <span class="badge bg-success">Available</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Sold</span>
                                <?php endif; ?>
                            </p>
                        </div>

                        <div class="mb-3">
                            <strong>Category</strong>
                            <p><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></p>
                        </div>

                        <div class="mb-3">
                            <strong>Date Added</strong>
                            <p><?= htmlspecialchars($product['created_at']); ?></p>
                        </div>

                    </div>
                </div>
                <hr>
                <div>
                    <a href="edit_product.php?id=<?= $product['id']; ?>" class="btn btn-warning">
                        Edit Product
                    </a>
                </div>
            </div>

            <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>