<?php
require_once '../includes/config.php'; // O la ruta a tu archivo de configuración principal
require_once '../includes/functions.php';

require_login();
require_admin();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="../css/style.css"> <!-- Asegúrate que la ruta al CSS sea correcta -->
</head>
<body>
    <h1>Panel de Administración</h1>
    <p>Bienvenido, <?php echo htmlspecialchars(get_user_name()); ?>.</p>
    <a href="add_product.php">Agregar Producto</a>
    <a href="view_stock.php">Ver Stock</a>
</body>
</html>