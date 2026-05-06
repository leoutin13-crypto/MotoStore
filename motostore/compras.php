<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['auth'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$producto = $_POST['producto'];
$precio = $_POST['precio'];

$stmt = $conn->prepare("INSERT INTO compras (usuario, producto, precio) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $user, $producto, $precio);
$stmt->execute();

echo "✅ Compra guardada";
?>