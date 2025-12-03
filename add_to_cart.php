<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php');
    exit;
}

$product_id = $_POST['product_id'] ?? null;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if (!$product_id) {
    // Si no hay ID de producto, asumimos que es un checkout del carrito completo.
    // Esta lógica se puede expandir si se permite comprar desde el carrito.
    // Por ahora, lo redirigimos a la página de servicios.
    header('Location: products.php');
    exit;
}

// Obtener información del producto para asegurar que existe y tener el precio.
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    // Producto no encontrado
    header('Location: products.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$total = $product['precio'] * $quantity;
$estado = 'pendiente'; // Estado inicial del pedido

try {
    // Iniciar una transacción
    $pdo->beginTransaction();

    // 1. Insertar el pedido principal en la tabla `pedidos`
    $sql_pedido = "INSERT INTO pedidos (user_id, total, estado, fecha_pedido) VALUES (:user_id, :total, :estado, NOW())";
    $stmt_pedido = $pdo->prepare($sql_pedido);
    $stmt_pedido->execute([
        'user_id' => $user_id,
        'total' => $total,
        'estado' => $estado
    ]);

    // 2. Obtener el ID del pedido que acabamos de crear
    $pedido_id = $pdo->lastInsertId();

    // 3. Insertar los detalles del pedido en la tabla `detalles_pedido`
    $sql_detalle = "INSERT INTO detalles_pedido (pedido_id, producto_id, cantidad, precio_unitario) VALUES (:pedido_id, :producto_id, :cantidad, :precio_unitario)";
    $stmt_detalle = $pdo->prepare($sql_detalle);
    $stmt_detalle->execute([
        'pedido_id' => $pedido_id,
        'producto_id' => $product_id,
        'cantidad' => $quantity,
        'precio_unitario' => $product['precio']
    ]);

    // Si todo fue bien, confirmamos la transacción
    $pdo->commit();

    // 4. Enviar correo de confirmación al cliente
    $stmt_user = $pdo->prepare("SELECT email FROM usuarios WHERE id = ?");
    $stmt_user->execute([$user_id]);
    $user_email = $stmt_user->fetchColumn();

    $email_result = false;
    if ($user_email) {
        $subject = "Confirmación de Pedido #" . $pedido_id;
        $message_body = "Hola " . htmlspecialchars($_SESSION['user_name']) . ",<br><br>Hemos recibido tu solicitud para el servicio '" . htmlspecialchars($product['nombre']) . "' (Pedido #" . $pedido_id . ").<br><strong>Tu servicio está en proceso.</strong> Te notificaremos nuevamente cuando esté listo.<br><br>Gracias por tu confianza.";
        $email_result = send_email($user_email, $subject, $message_body);
    }

    // Si el correo no se pudo enviar, guardamos un mensaje de advertencia en la sesión.
    if ($email_result !== true) {
        $error_message = is_string($email_result) ? $email_result : 'Hubo un problema desconocido al enviar el correo de confirmación.';
        $_SESSION['flash_message'] = ['type' => 'warning', 'message' => '¡Tu pedido fue creado! Sin embargo, no se pudo enviar la confirmación por correo. <strong>Detalle:</strong> ' . htmlspecialchars($error_message)];
    }

    // Redirigir al usuario a la página de detalles del pedido recién creado
    header('Location: pedido_detalle.php?id=' . $pedido_id . '&created=true');
    exit;

} catch (Exception $e) {
    // Si algo falló, revertimos la transacción
    $pdo->rollBack();
    // Podrías guardar el error en un log o mostrar un mensaje genérico
    die("Error al procesar el pedido: " . $e->getMessage());
}