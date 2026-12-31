<?php
require 'connect.php';
$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare(
        'DELETE FROM Products WHERE ProductID = ?'
    );
    $stmt->execute([$id]);
    header('Location: products.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete product</title>
</head>
<body>
    <p>Are you sure you want to delete this product?</p>

    <form method="POST">

        <button type="submit">Yes, delete</button>

        <a href="products.php">Cancel</a>
    </form>
</body>
</html>