<?php 
include "conexion.php"; 
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$res = $cn->query("SELECT * FROM productos_boxeo WHERE id = $id");
$p = $res->fetch_assoc();

if(!$p) { header("Location: catalogo.php"); exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $p['nombre']; ?> - <?php echo $nombre_tienda; ?></title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <header class="nav">
        <div class="logo"><?php echo $nombre_tienda; ?><span>.</span></div>
        <div class="menu">
            <a href="index.php">INICIO</a>
            <a href="catalogo.php">CATÁLOGO</a>
            <a href="carrito.php">CARRITO (<?php echo isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0; ?>)</a>
        </div>
    </header>

    <div class="container-detalle">
        <div class="col-img">
            <img src="img/<?php echo $p['id']; ?>.webp" onerror="this.src='img/<?php echo $p['id']; ?>.avif'; this.onerror=function(){this.src='img/<?php echo $p['id']; ?>.jpg';}">
        </div>
        <div class="col-info">
            <h1 style="color:#e70000; text-transform:uppercase;"><?php echo $p['nombre']; ?></h1>
            <div class="precio"><?php echo $p['precio']; ?>€</div>
            <p style="line-height:1.6; color:#ccc;"><?php echo $p['descripcion']; ?></p>
            <br>
            <a href="carrito.php?id=<?php echo $p['id']; ?>" class="btn-hero" style="text-decoration:none; display:block; text-align:center;">AÑADIR AL CARRITO</a>
        </div>
    </div>
</body>
</html>