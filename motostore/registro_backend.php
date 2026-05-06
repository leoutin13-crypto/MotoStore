<?php
include("conexion.php");

$user = $_POST['user'];
$pass = $_POST['pass'];

$stmt = $conn->prepare("INSERT INTO usuarios (user, pass) VALUES (?, ?)");
$stmt->bind_param("ss", $user, $pass);
$stmt->execute();

header("Location: login.php");
?>
