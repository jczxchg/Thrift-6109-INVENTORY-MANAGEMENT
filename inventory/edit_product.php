<?php
require_once '../config/database.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Get product information
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Product not found.");
}

// Get categories
$categories = $conn->query(
    "SELECT id, category_name FROM categories ORDER BY category_name ASC"
);

$error = "";

// Update product
// Update product
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $productName = trim($_POST['product_name'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $purchaseCost = (float) ($_POST['purchase_cost'] ?? -1);
    $price = (float) ($_POST['price'] ?? -1);
    $stock = (int) ($_POST['stock'] ?? -1);

    $imageName = $product['image'];
    $uploadedPath = null;

    if ($productName === '' || $categoryId <= 0 || $purchaseCost < 0 || $price < 0 || $stock < 0) {
        $error = "Invalid product information.";
    }

    // Handle new image upload
    if (
        $error === '' &&
        isset($_FILES['product_image']) &&
        $_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['product_image']['error'] !== UPLOAD_ERR_OK) {
            $error = "Image upload failed.";
        } elseif ($_FILES['product_image']['size'] > 5 * 1024 * 1024) {
            $error = "Image must not exceed 5MB.";
        } else {

            $imageInfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $imageInfo->file($_FILES['product_image']['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mimeType])) {
                $error = "Only JPG, PNG, and WEBP images are allowed.";
            } else {

                $uploadDirectory = '../uploads/products/';

                if (!is_dir($uploadDirectory)) {
                    mkdir($uploadDirectory, 0755, true);
                }

                $imageName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
                $uploadedPath = $uploadDirectory . $imageName;

                if (
                    !move_uploaded_file(
                        $_FILES['product_image']['tmp_name'],
                        $uploadedPath
                    )
                ) {
                    $error = "Could not save the uploaded image.";
                    $uploadedPath = null;
                }
            }
        }
    }

    // Update database
    if ($error === '') {

        $oldImage = $product['image'];

        $update = $conn->prepare("
            UPDATE products
            SET product_name = ?,
                category_id = ?,
                purchase_cost = ?,
                price = ?,
                stock = ?,
                image = ?
            WHERE id = ?
        ");

        $update->bind_param(
            "siddisi",
            $productName,
            $categoryId,
            $purchaseCost,
            $price,
            $stock,
            $imageName,
            $id
        );

        if ($update->execute()) {

            // Delete old image only after successful update
            if (
                $uploadedPath &&
                !empty($oldImage) &&
                file_exists('../uploads/products/' . $oldImage)
            ) {
                unlink('../uploads/products/' . $oldImage);
            }

            header("Location: index.php?success=updated");
            exit;

        } else {

            if ($uploadedPath && file_exists($uploadedPath)) {
                unlink($uploadedPath);
            }

            $error = "Failed to update product.";
        }

        $update->close();
    }

    $product['product_name'] = $productName;
    $product['category_id'] = $categoryId;
    $product['price'] = $price;
    $product['stock'] = $stock;
    $product['image'] = $imageName;
    $product['purchase_cost'] = $purchaseCost;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thrift6109 | Edit Product</title>

    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content">

        <div class="topbar">
            <div>
                <div class="eyebrow">INVENTORY MANAGEMENT</div>
                <h1>Edit Product</h1>
            </div>

            <div class="avatar">A</div>
        </div>

        <div class="panel">

            <h2>Edit Product Information</h2>
            <p>Update the details of your inventory item.</p>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Product Code</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($product['product_code']); ?>"
                        readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="product_name" class="form-control"
                        value="<?= htmlspecialchars($product['product_name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>

                        <option value="">Select Category</option>

                        <?php while ($category = $categories->fetch_assoc()): ?>
                            <option value="<?= $category['id']; ?>" <?= $product['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($category['category_name']); ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Purchase Cost (₱)</label>
                    <input type="number" name="purchase_cost" class="form-control" min="0" step="0.01"
                        value="<?= htmlspecialchars($product['purchase_cost']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Selling Price (₱)</label>
                    <input type="number" name="price" class="form-control" min="0" step="0.01"
                        value="<?= htmlspecialchars($product['price']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock Quantity</label>
                    <input type="number" name="stock" class="form-control" min="0"
                        value="<?= htmlspecialchars($product['stock']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Current Product Image</label>

                    <?php if (!empty($product['image'])): ?>
                        <div class="mb-2">
                            <img src="../uploads/products/<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                alt="Current Product Image"
                                style="width: 180px; height: 180px; object-fit: cover; border-radius: 10px;">
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No image uploaded for this product.</p>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="productImage" class="form-label">Change Product Image</label>

                    <input type="file" name="product_image" id="productImage" class="form-control"
                        accept="image/jpeg,image/png,image/webp">

                    <small class="text-muted">
                        Accepted formats: JPG, PNG, WEBP. Maximum size: 5MB up.
                        Leave empty to keep the current image.
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</body>

</html>