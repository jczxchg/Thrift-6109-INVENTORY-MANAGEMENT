<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$categoryName = trim($_POST['category_name'] ?? '');

if ($id <= 0 || $categoryName === '') {
    header('Location: index.php?error=invalid');
    exit;
}

// Check if another category already uses this name
$check = $conn->prepare("
    SELECT id FROM categories
    WHERE LOWER(category_name) = LOWER(?)
    AND id != ?
");
$check->bind_param("si", $categoryName, $id);
$check->execute();

if ($check->get_result()->num_rows > 0) {
    header('Location: index.php?error=duplicate');
    exit;
}

// Update category
$stmt = $conn->prepare("
    UPDATE categories
    SET category_name = ?
    WHERE id = ?
");
$stmt->bind_param("si", $categoryName, $id);

if ($stmt->execute()) {
    header('Location: index.php?success=updated');
} else {
    header('Location: index.php?error=failed');
}

$stmt->close();
$conn->close();
exit;
