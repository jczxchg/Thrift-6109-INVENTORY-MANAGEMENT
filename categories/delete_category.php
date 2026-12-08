<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?error=invalid');
    exit;
}

// Check whether products are assigned to this category
$check = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM products
    WHERE category_id = ?
");

$check->bind_param("i", $id);
$check->execute();

$totalProducts = $check->get_result()->fetch_assoc()['total'];

if ($totalProducts > 0) {
    header('Location: index.php?error=in_use');
    exit;
}

// Delete category
$stmt = $conn->prepare("
    DELETE FROM categories
    WHERE id = ?
");

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header('Location: index.php?success=deleted');
} else {
    header('Location: index.php?error=failed');
}

$stmt->close();
$conn->close();
exit;
