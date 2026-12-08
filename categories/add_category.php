
<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$categoryName = trim($_POST['category_name'] ?? '');

if ($categoryName === '') {
    header('Location: index.php?error=empty');
    exit;
}

// Check for duplicate category
$check = $conn->prepare("
    SELECT id FROM categories
    WHERE LOWER(category_name) = LOWER(?)
");
$check->bind_param("s", $categoryName);
$check->execute();

if ($check->get_result()->num_rows > 0) {
    header('Location: index.php?error=duplicate');
    exit;
}

// Insert category
$stmt = $conn->prepare("
    INSERT INTO categories (category_name)
    VALUES (?)
");
$stmt->bind_param("s", $categoryName);

if ($stmt->execute()) {
    header('Location: index.php?success=added');
} else {
    header('Location: index.php?error=failed');
}

$stmt->close();
$conn->close();
exit;
