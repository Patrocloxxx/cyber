<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

require_login();
require_admin();

// Lógica para procesar el formulario cuando se envíe (método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Aquí iría el código para insertar el producto en la base de datos
    // Por ejemplo:
    // $nombre = $_POST['nombre'];
    // $descripcion = $_POST['descripcion'];
    // $precio = $_POST['precio'];
    // $stock = $_POST['stock'];
    // ...código de inserción SQL...
    echo "Producto agregado (simulación).";
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
</head>
<body>
    <h1>Agregar Nuevo Producto</h1>
    <form action="add_product.php" method="post">
        <!-- Aquí van los campos del formulario: nombre, descripción, precio, stock, etc. -->
    </form>
</body>
</html>