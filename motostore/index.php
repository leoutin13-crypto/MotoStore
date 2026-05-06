<?php
session_start();
if(!isset($_SESSION['auth'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>MotoStore</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<header class="header">
    <div class="logo">🏍️ MotoStore</div>

    <nav>
        <a href="#">Inicio</a>
        <a href="#">Productos</a>
        <a href="#">Categorías</a>
        <a href="#">Contacto</a>
    </nav>

    <div>
        👤 <?php echo $_SESSION['user']; ?>
        <a href="logout.php">Salir</a>
    </div>
</header>

<!-- 🔥 HERO COMO LA FOTO -->
<section class="hero">
    <div class="hero-text">
        <h1>TODOS NUESTROS PRODUCTOS</h1>
        <p>Hasta 70% OFF</p>
        <button>VER PRODUCTOS</button>
    </div>
</section>

<!-- 🔥 CATEGORÍAS -->
<section class="categorias">
    <div class="card-cat">Cascos</div>
    <div class="card-cat">Guantes</div>
    <div class="card-cat">Repuestos</div>
</section>

<!-- 🔥 PRODUCTOS -->
<h2 class="titulo">Productos Destacados</h2>

<section id="productos" class="productos"></section>

<script src="script.js"></script>

</body>
</html>