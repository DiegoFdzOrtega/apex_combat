<?php 
include "conexion.php"; 

// Si el carrito está vacío, no pintamos nada aquí, volvemos al catálogo
if(empty($_SESSION['carrito'])) {
    header("Location: catalogo.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Pedido - <?php echo $nombre_tienda; ?></title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<header class="nav">
    <div class="logo"><?php echo $nombre_tienda; ?><span>.</span></div>
    <div class="menu">
        <a href="carrito.php">VOLVER AL CARRITO</a>
    </div>
</header>

<div style="padding: 50px; max-width: 1000px; margin: auto; display: flex; gap: 40px; flex-wrap: wrap;">
    
    <div style="flex: 2; background: #111; padding: 30px; border: 1px solid #333; border-radius: 4px;">
        <h2 style="color: #e70000; text-transform: uppercase; margin-bottom: 20px;">Datos de Entrega</h2>
        <form action="confirmacion.php" method="POST">
            <label style="color:#aaa; font-size:12px;">NOMBRE COMPLETO</label>
            <input type="text" name="nombre" placeholder="Walter White" required style="width:100%; padding:15px; margin:8px 0 20px 0; background:#222; border:1px solid #444; color:white;">
            
            <label style="color:#aaa; font-size:12px;">CORREO ELECTRÓNICO</label>
            <input type="email" name="email" placeholder="heisenberg@apex.com" required style="width:100%; padding:15px; margin:8px 0 20px 0; background:#222; border:1px solid #444; color:white;">
            
            <label style="color:#aaa; font-size:12px;">DIRECCIÓN COMPLETA</label>
            <input type="text" name="direccion" placeholder="Calle Neuma Arce 308" required style="width:100%; padding:15px; margin:8px 0 20px 0; background:#222; border:1px solid #444; color:white;">
            
            <div style="display:flex; gap: 15px;">
                <div style="flex:1;">
                    <label style="color:#aaa; font-size:12px;">CIUDAD</label>
                    <input type="text" name="ciudad" placeholder="Albuquerque" required style="width:100%; padding:15px; margin:8px 0; background:#222; border:1px solid #444; color:white;">
                </div>
                <div style="flex:1;">
                    <label style="color:#aaa; font-size:12px;">CÓDIGO POSTAL</label>
                    <input type="text" name="cp" placeholder="87101" required style="width:100%; padding:15px; margin:8px 0; background:#222; border:1px solid #444; color:white;">
                </div>
            </div>
            
            <button type="submit" class="btn-hero" style="width:100%; margin-top:30px; cursor:pointer;">CONFIRMAR PEDIDO</button>
        </form>
    </div>

    <div style="flex: 1; background: #000; border: 2px solid #e70000; padding: 25px; height: fit-content;">
        <h3 style="text-transform: uppercase; margin-top:0;">Resumen</h3>
        <hr style="border:0; border-top:1px solid #333; margin:15px 0;">
        <?php
        $total = 0;
        $conteo = array_count_values($_SESSION['carrito']);
        foreach($conteo as $id_p => $cant) {
            $res = $cn->query("SELECT nombre, precio FROM productos_boxeo WHERE id = $id_p");
            $p = $res->fetch_assoc();
            $sub = $p['precio'] * $cant;
            $total += $sub;
            echo "<div style='display:flex; justify-content:space-between; margin-bottom:10px; font-size:14px;'>";
            echo "<span>{$p['nombre']} (x$cant)</span>";
            echo "<span>{$sub}€</span>";
            echo "</div>";
        }
        ?>
        <hr style="border:0; border-top:1px solid #e70000; margin:15px 0;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <span style="font-weight:bold;">TOTAL:</span>
            <span style="font-size:28px; color:#e70000; font-weight:bold;"><?php echo $total; ?>€</span>
        </div>
    </div>
</div>

</body>
</html>