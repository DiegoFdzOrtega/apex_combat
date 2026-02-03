<?php 
include "conexion.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $direccion = $_POST['direccion'] . " - " . $_POST['ciudad'] . " (" . $_POST['cp'] . ")";
    
    // Calculamos el total de nuevo por seguridad
    $total = 0;
    if(isset($_SESSION['carrito'])){
        foreach($_SESSION['carrito'] as $id_p) {
            $res = $cn->query("SELECT precio FROM productos_boxeo WHERE id = $id_p");
            $p = $res->fetch_assoc();
            $total += $p['precio'];
        }
    }

    // Guardamos en la base de datos
    $sql = "INSERT INTO pedidos (nombre_cliente, email, direccion, total) 
            VALUES ('$nombre', '$email', '$direccion', '$total')";
    
    if ($cn->query($sql)) {
        // Vaciamos el carrito tras la compra
        unset($_SESSION['carrito']);
    } else {
        die("Error al procesar el pedido.");
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>¡Gracias por tu compra!</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body style="text-align:center; padding:100px;">
    
    <div style="background:#151515; padding:50px; display:inline-block; border:2px solid #e70000;">
        <h1 style="color:#e70000; font-size:50px;">🥊 ¡PEDIDO CONFIRMADO!</h1>
        <p style="font-size:20px;">Gracias, <b><?php echo $nombre; ?></b>. Estamos preparando tu equipo.</p>
        <p>Recibirás un correo en <b><?php echo $email; ?></b> con los detalles.</p>
        <br>
        <a href="index.php" class="btn-hero" style="text-decoration:none;">VOLVER A LA TIENDA</a>
    </div>

</body>
</html>