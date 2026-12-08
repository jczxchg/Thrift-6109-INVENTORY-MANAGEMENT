
<?php
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $verse = trim($_POST['verse'] ?? '');
    $reference = trim($_POST['reference'] ?? '');

    if ($verse === '' || $reference === '') {
        header("Location: verse.php?error=empty");
        exit;
    }

    $stmt = $conn->prepare("
        UPDATE dashboard_verse
        SET verse = ?, reference = ?
        WHERE id = 1
    ");

    $stmt->bind_param("ss", $verse, $reference);

    if ($stmt->execute()) {
        header("Location: verse.php?success=updated");
        exit;
    }

    header("Location: verse.php?error=failed");
    exit;
}

header("Location: verse.php");
exit;
