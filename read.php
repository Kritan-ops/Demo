<?php
require 'connect.php';
$stmt = $pdo->prepare(
    'SELECT * FROM Products'
);
$stmt->execute();
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>
    <h1>All Products</h1>
    <table>
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($products as $row): ?>
            <tr>
                <td><?= $row['ProductID'] ?></td>
                <td><?= htmlspecialchars($row['ProductName']) ?></td>
                <td><?= htmlspecialchars($row['Price']) ?></td>
                <td>
                    <a href="edit1.php?id=<?= $row['ProductID'] ?>">Edit</a>
                    <a href="delete1.php?id=<?= $row['ProductID'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="add1.php">Add Product</a>
</body>
</html>