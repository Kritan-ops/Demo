<?php
require 'connect.php';
$name = '';
$price = '';

if($_SERVER['REQUEST_METHOD']=='POST'){
	$name=trim($_POST['ProductName']??"");
	$price=trim($_POST['Price']??"");
	$stmt=$pdo->prepare(
		'INSERT INTO Products (ProductName,Price) VALUES (?,?)'
	);

	$stmt->execute([$name,$price]);
	header('Location:products.php');
	exit;
}
?>

<!DOCTYPE html>
<html>
<head>
	<title> Hi </title>
</head>
<body>
	<h1> ADD </h1>
	<form method="post">
		Name:<input type="text" name="ProductName" value="<?=htmlspecialchars($name)?>">
		<br><br>
		Price:<input type="text" name="Price" value="<?=htmlspecialchars($price)?>">
		<br><br>
		<button type="submit">Add</button>
	</form>
</body>

</html>

