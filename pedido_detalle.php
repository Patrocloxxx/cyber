<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_login();

$pedido_id = $_GET['id'] ?? null;

if (!$pedido_id) {
    header('Location: account.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Obtener la información principal del pedido y verificar que pertenece al usuario
$stmt_pedido = $pdo->prepare("SELECT * FROM pedidos WHERE id = :pedido_id AND user_id = :user_id");
$stmt_pedido->execute(['pedido_id' => $pedido_id, 'user_id' => $user_id]);
$pedido = $stmt_pedido->fetch();

if (!$pedido) {
    // Si el pedido no existe o no pertenece al usuario, redirigir
    header('Location: account.php');
    exit;
}

// Obtener los detalles (productos) del pedido
$stmt_detalles = $pdo->prepare(
    "SELECT p.nombre, p.imagen, dp.cantidad, dp.precio_unitario
     FROM detalles_pedido dp
     JOIN productos p ON dp.producto_id = p.id
     WHERE dp.pedido_id = :pedido_id"
);
$stmt_detalles->execute(['pedido_id' => $pedido_id]);
$detalles = $stmt_detalles->fetchAll();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Pedido #<?php echo htmlspecialchars($pedido['id']); ?></title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        .status { padding: 5px 10px; border-radius: 5px; color: white; font-weight: bold; text-align: center; display: inline-block; min-width: 80px; }
        .status.pendiente { background-color: #ffc107; color: #333; } /* Amarillo */
        .status.aprobado, .status.listo { background-color: #28a745; } /* Verde (incluye 'listo' por retrocompatibilidad) */
        .status.denegado { background-color: #dc3545; } /* Rojo */
        .status.general { background-color: #6c757d; } /* Gris */
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>

    <main class="container">
        <div class="page-header">            
            <h2>Detalle del Pedido #<?php echo htmlspecialchars($pedido['id']); ?></h2>
        </div>

        <?php
        // Mostrar mensaje flash si existe (por ejemplo, error de correo)
        if (isset($_SESSION['flash_message'])) {
            $flash = $_SESSION['flash_message'];
            $alert_class = 'alert-info'; // Clase por defecto
            if ($flash['type'] === 'warning') $alert_class = 'alert-warning';
            if ($flash['type'] === 'success') $alert_class = 'alert-success';
            
            echo "<div class='alert {$alert_class}'>{$flash['message']}</div>";
            
            // Limpiar el mensaje para que no se muestre de nuevo
            unset($_SESSION['flash_message']);
        } elseif (isset($_GET['created']) && $_GET['created'] == 'true') {
            echo "<div class='alert alert-success'>¡Tu pedido ha sido creado con éxito!</div>";
        }
        ?>

        <div class="order-summary">
            <p><strong>Fecha:</strong> <?php echo htmlspecialchars(date('d/m/Y', strtotime($pedido['fecha_pedido']))); ?></p>
            <p><strong>Total:</strong> $<?php echo htmlspecialchars(number_format($pedido['total'], 2)); ?></p>
            <p><strong>Estado:</strong> 
                <span class="status <?php echo strtolower(htmlspecialchars($pedido['estado'])); ?>"><?php echo htmlspecialchars(ucfirst($pedido['estado'])); ?></span>
            </p>
        </div>

        <h3>Artículos del Pedido</h3>
        <?php if (count($detalles) > 0): ?>
            <table class="order-details-list">
                <thead>
                    <tr>
                        <th colspan="2">Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detalles as $item): ?>
                        <tr>
                            <td class="item-image">
                                <img src="images/<?php echo htmlspecialchars($item['imagen']); ?>" alt="<?php echo htmlspecialchars($item['nombre']); ?>">
                            </td>
                            <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($item['cantidad']); ?></td>
                            <td>$<?php echo htmlspecialchars(number_format($item['precio_unitario'], 2)); ?></td>
                            <td>$<?php echo htmlspecialchars(number_format($item['cantidad'] * $item['precio_unitario'], 2)); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No se encontraron detalles para este pedido.</p>
        <?php endif; ?>

    </main>

</body>
</html>