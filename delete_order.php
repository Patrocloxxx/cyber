<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$pedido_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];
$context = $_GET['context'] ?? 'user'; // Para saber si la petición viene del admin

if ($pedido_id > 0) {
    try {
        $can_delete = false;

        if ($context === 'admin' && is_admin()) {
            // El admin puede borrar cualquier pedido
            $can_delete = true;
        } else {
            // El usuario solo puede borrar sus propios pedidos y solo si están pendientes
            $stmt_check = $pdo->prepare("SELECT id FROM pedidos WHERE id = ? AND user_id = ? AND estado = 'pendiente'");
            $stmt_check->execute([$pedido_id, $user_id]);
            if ($stmt_check->fetch()) {
                $can_delete = true;
            }
        }

        if ($can_delete) {
            $pdo->beginTransaction();
            // Eliminamos primero los detalles y mensajes para evitar problemas de clave foránea
            $pdo->prepare("DELETE FROM detalles_pedido WHERE pedido_id = ?")->execute([$pedido_id]);
            $pdo->prepare("DELETE FROM chat_messages WHERE pedido_id = ?")->execute([$pedido_id]);
            $pdo->prepare("DELETE FROM pedidos WHERE id = ?")->execute([$pedido_id]);
            $pdo->commit();
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        die("Error al eliminar el pedido: " . $e->getMessage());
    }
}

// Redirigir a la página correcta
if ($context === 'admin' && is_admin()) {
    header('Location: view_orders.php?status=deleted');
} else {
    header('Location: account.php?status=deleted');
}
exit;