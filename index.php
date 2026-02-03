<?php include "conexion.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $nombre_tienda; ?> - Be the one who knocks</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<header class="nav">
    <div class="logo"><?php echo $nombre_tienda; ?><span>.</span></div>
    <div class="menu">
        <a href="index.php">Inicio</a>
        <a href="catalogo.php">Catálogo</a>
        <a href="carrito.php">CARRITO (<?php echo isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0; ?>)</a>
    </div>
</header>

<section class="hero">
    <div class="hero-texto">
        <h1>I AM THE ONE WHO <br><span>KNOCKS</span></h1>
        <p style="font-style: italic; color: #e70000; font-weight: bold; text-transform: uppercase;">No eres el que corre peligro, tú eres el peligro.</p>
        <a href="catalogo.php" class="btn-hero" style="text-decoration:none;">ENTRAR AL IMPERIO</a>
    </div>
</section>

<div class="grid">
    <?php
    $res = $cn->query("SELECT * FROM productos_boxeo LIMIT 3");
    while($p = $res->fetch_assoc()){
        echo "<div class='producto'>";
        echo "<img src='img/{$p['id']}.webp' onerror=\"this.src='img/{$p['id']}.avif'; this.onerror=function(){this.src='img/{$p['id']}.jpg';}\">";
        echo "<div class='nombre'>{$p['nombre']}</div>";
        echo "<div class='precio'>{$p['precio']}€</div>";
        echo "<a href='producto.php?id={$p['id']}' class='btn-ver'>VER DETALLES</a>";
        echo "</div>";
    }
    ?>
</div>

<footer style="background:#111; padding:40px; text-align:center; margin-top:50px; border-top:2px solid #e70000;">
    <div class="logo"><?php echo $nombre_tienda; ?></div>
    <p>"Say my name." - Equipamiento de élite para el ring.</p>
</footer>

</body>
</html>