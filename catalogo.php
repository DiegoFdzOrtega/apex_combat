<?php include "conexion.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo - <?php echo $nombre_tienda; ?></title>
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

<div class="filtro-bar">
    <a href="catalogo.php">TODOS</a>
    <a href="catalogo.php?cat=guantes">GUANTES</a>
    <a href="catalogo.php?cat=sacos">SACOS</a>
    <a href="catalogo.php?cat=proteccion">PROTECCIÓN</a>
</div>

<div class="grid">
    <?php
    $cat = isset($_GET['cat']) ? $_GET['cat'] : '';
    $sql = "SELECT * FROM productos_boxeo";
    if($cat != '') { $sql .= " WHERE categoria = '$cat'"; }

    $res = $cn->query($sql);
    while($p = $res->fetch_assoc()){
        echo "<div class='producto'>";
        echo "<img src='img/{$p['id']}.webp' onerror=\"this.src='img/{$p['id']}.avif'; this.onerror=function(){this.src='img/{$p['id']}.jpg';}\">";
        echo "<div class='nombre'>{$p['nombre']}</div>";
        echo "<div class='precio'>{$p['precio']}€</div>";
        echo "<a href='producto.php?id={$p['id']}' class='btn-ver'>DETALLES</a>";
        echo "</div>";
    }
    ?>
</div>
</body>
</html>