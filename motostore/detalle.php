<?php
session_start();
if(!isset($_SESSION['auth'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Detalle</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<a href="index.php">⬅ Volver</a>

<div id="detalle"></div>

<script src="script.js"></script>

<script>
const id = localStorage.getItem("producto");
const p = productos.find(x=>x.id == id);

document.getElementById("detalle").innerHTML = `
    <h1>${p.nombre}</h1>
    <img src="${p.img}" width="300">
    <h2>$${p.precio}</h2>
    <button>Comprar</button>
`;
</script>

</body>
</html>