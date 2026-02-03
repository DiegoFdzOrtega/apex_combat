<?php
include "conexion.php";

// 1. CAPTURAR EL PRODUCTO (Lógica de añadir)
if(isset($_GET['id'])) {
    $id_p = intval($_GET['id']);
    // Si no existe el carrito, lo creamos como un array vacío
    if(!isset($_SESSION['carrito'])) { $_SESSION['carrito'] = array(); }
    
    // Añadimos el ID
    $_SESSION['carrito'][] = $id_p;
    
    // Redirigimos para limpiar la URL y evitar que se añada dos veces al recargar
    header("Location: carrito.php");
    exit;
}

// 2. VACIAR CARRITO
if(isset($_GET['vaciar'])) {
    unset($_SESSION['carrito']);
    header("Location: carrito.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tu Carrito - <?php echo $nombre_tienda; ?></title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <header class="nav">
        <div class="logo"><?php echo $nombre_tienda; ?><span>.</span></div>
        <div class="menu">
            <a href="index.php">Inicio</a>
            <a href="catalogo.php">Catálogo</a>
        </div>
    </header>

    <div style="padding: 50px; max-width: 800px; margin: auto;">
        <h1 style="border-bottom: 2px solid #e70000; padding-bottom: 10px; text-transform: uppercase;">Resumen de compra</h1>
        
        <?php
        if(empty($_SESSION['carrito'])) {
            echo "<p style='margin-top:20px;'>Tu carrito está vacío. <a href='catalogo.php' style='color:#e70000;'>Ver material de combate.</a></p>";
        } else {
            $total = 0;
            // Contamos cuántas veces está cada ID (cantidad)
            $conteo = array_count_values($_SESSION['carrito']);
            
            foreach($conteo as $id_p => $cantidad) {
                $res = $cn->query("SELECT * FROM productos_boxeo WHERE id = $id_p");
                if($p = $res->fetch_assoc()) {
                    $subtotal = $p['precio'] * $cantidad;
                    $total += $subtotal;
                    
                    echo "<div style='display:flex; justify-content:space-between; align-items:center; padding:15px 0; border-bottom:1px solid #333;'>";
                    echo "<span><b style='color:white;'>{$p['nombre']}</b> <span style='color:#666;'>(x$cantidad)</span></span>";
                    echo "<span style='color:#e70000; font-weight:bold;'>{$subtotal}€</span>";
                    echo "</div>";
                }
            }
            
            echo "<h2 style='text-align:right; margin-top:30px; font-size: 35px;'>TOTAL: <span style='color:#e70000;'>{$total}€</span></h2>";
            echo "<div style='display:flex; justify-content:space-between; margin-top:40px;'>";
            echo "<a href='carrito.php?vaciar=1' style='color:#666; text-decoration:none; padding: 10px;'>[Vaciar Carrito]</a>";
            echo "<a href='finalizar.php' class='btn-hero' style='text-decoration:none;'>FINALIZAR PEDIDO</a>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>