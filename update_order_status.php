<?php
require_once __DIR__ . '/admin_functions.php';
check_admin();
require_once __DIR__ . '/includes/db.php';

$pedido_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$new_status = $_GET['status'] ?? '';

// Lista de estados permitidos para evitar valores no deseados
$allowed_statuses = ['aprobado', 'denegado', 'listo'];

if ($pedido_id > 0 && in_array($new_status, $allowed_statuses)) {
    try {
        $stmt = $pdo->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        $stmt->execute([$new_status, $pedido_id]);

        // Si el nuevo estado es 'aprobado', enviar correo al cliente.
        if ($new_status === 'listo' || $new_status === 'aprobado') {
            $stmt_user = $pdo->prepare("
                SELECT u.email, u.nombre, p.id as pedido_id
                FROM usuarios u JOIN pedidos p ON u.id = p.user_id 
                WHERE p.id = ?
            ");
            $stmt_user->execute([$pedido_id]);
            $user_info = $stmt_user->fetch();

            if ($user_info && !empty($user_info['email'])) {
                $subject = "¡Tu servicio está listo! (Pedido #" . $user_info['pedido_id'] . ")";
                $message_body = "Hola " . htmlspecialchars($user_info['nombre']) . ",<br><br>" .
                                "Te informamos que tu pedido #" . $user_info['pedido_id'] . " ha sido completado y <strong>¡ya está listo!</strong><br><br>" .
                                "Puedes pasar a retirarlo cuando desees en nuestra sede.";
                send_email($user_info['email'], $subject, $message_body);
            }
        }
    } catch (PDOException $e) {
        die("Error al actualizar el estado del pedido: " . $e->getMessage());
    }
}

header('Location: view_orders.php');
exit;