<?php

require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Get form data
$productCode = trim($_POST['product_code'] ?? '');
$productName = trim($_POST['product_name'] ?? '');
$categoryId = (int) ($_POST['category_id'] ?? 0);
$price = (float) ($_POST['price'] ?? 0);
$purchaseCost = (float) ($_POST['purchase_cost'] ?? 0);
$stock = (int) ($_POST['stock'] ?? 0);

// Validate inputs
if (
    $productCode === '' ||
    $productName === '' ||
    $categoryId <= 0 ||
    $price < 0 ||
    $purchaseCost < 0 ||
    $stock < 0
) {
    die("Invalid product information.");
}

// Check whether category exists
$categoryCheck = $conn->prepare(
    "SELECT id FROM categories WHERE id = ?"
);

$categoryCheck->bind_param("i", $categoryId);
$categoryCheck->execute();

if ($categoryCheck->get_result()->num_rows === 0) {
    die("Invalid product category.");
}

$categoryCheck->close();

// Prepare image upload
$imageName = null;
$uploadedPath = null;

if (
    isset($_FILES['product_image']) &&
    $_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE
) {
    if ($_FILES['product_image']['error'] !== UPLOAD_ERR_OK) {
        die("Image upload failed.");
    }

    if ($_FILES['product_image']['size'] > 10 * 1024 * 1024) {
        die("Image must not exceed 10MB.");
    }

    $imageInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $imageInfo->file($_FILES['product_image']['tmp_name']);

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowedTypes[$mimeType])) {
        die("Only JPG, PNG, and WEBP images are allowed.");
    }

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
        die("Could not save the uploaded image.");
    }
}

// Insert product
$sql = "INSERT INTO products
        (product_code, product_name, category_id, purchase_cost, price, stock, image)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssiddis",
    $productCode,
    $productName,
    $categoryId,
    $purchaseCost,
    $price,
    $stock,
    $imageName
);

if ($stmt->execute()) {
    header("Location: index.php?success=added");
    exit;
} else {
    if ($uploadedPath && file_exists($uploadedPath)) {
        unlink($uploadedPath);
    }

    if ($conn->errno === 1062) {
        die("Product code already exists.");
    }

    die("Error adding product: " . $stmt->error);
}

$stmt->close();
$conn->close();

?>