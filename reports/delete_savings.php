<?php
require_once '../config/database.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Get savings ID
$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php?error=invalid");
    exit;
}

// Delete savings record
$stmt = $conn->prepare("
    DELETE FROM savings
    WHERE id = ?
");

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php?success=deleted");
    exit;
}

die("Failed to delete savings: " . $stmt->error);
?>