
<?php
require 'connect.php';
$id = $_GET['id'];
$stmt = $pdo->prepare(
    'SELECT * FROM Products WHERE ProductID = ?'
);
$stmt->execute([$id]);
$row = $stmt->fetch();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['ProductName'];
    $price = $_POST['Price'];
    $stmt = $pdo->prepare(
        'UPDATE Products SET ProductName = ?, Price = ? WHERE ProductID = ?'
    );
    $stmt->execute([$name, $price, $id]);
    header('Location: products.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>
    <h1>Edit Product</h1>
    <form method="POST">
        Name:
        <input type="text" name="ProductName"
            value="<?= htmlspecialchars($row['ProductName']) ?>">
        <br><br>
        Price:
        <input type="text" name="Price"
            value="<?= htmlspecialchars($row['Price']) ?>">
        <br><br>
        <button type="submit">Update</button>
    </form>
    <a href="products.php">Back to products</a>
</body>
</html>
