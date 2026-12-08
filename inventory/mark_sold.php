<?php
require_once '../config/database.php';

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
} 

// Start database transaction
$conn->begin_transaction();

try {

    // Get product information
    $stmt = $conn->prepare("
        SELECT product_code, product_name, price, purchase_cost, stock
FROM products
WHERE id = ?
FOR UPDATE
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();

    // Check if product exists and is available
    if (!$product || (int) $product['stock'] <= 0) {
        $conn->rollback();
        header("Location: index.php");
        exit;
    }

    // Record the sale
    $sale = $conn->prepare("
        INSERT INTO sales
        (product_id, product_code, product_name, selling_price, purchase_cost)
        VALUES (?, ?, ?, ?, ?)
    ");

    $sale->bind_param(
        "issdd",
        $id,
        $product['product_code'],
        $product['product_name'],
        $product['price'],
        $product['purchase_cost']
    );

    $sale->execute();
    $sale->close();

    // Update product stock to zero
    $update = $conn->prepare("
        UPDATE products
        SET stock = 0
        WHERE id = ?
    ");

    $update->bind_param("i", $id);
    $update->execute();
    $update->close();

    // Save both changes
    $conn->commit();

} catch (Exception $e) {

    $conn->rollback();
    die("Error recording sale: " . $e->getMessage());

}

header("Location: index.php?success=sold");
exit;
?>