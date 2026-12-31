<?php
$id = $_Get(['id']);
$stmt = $pdo -> prepare ('Select * from Products');

$stmt -> execute ();
$products = $stmt -> fetchall();



