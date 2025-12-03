<?php
header('Content-Type: application/json');

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!is_logged_in()) {
    echo json_encode(['error' => 'No autenticado']);
    exit;
}

$pedido_id = $_GET['pedido_id'] ?? null;

if (!$pedido_id) {
    echo json_encode(['error' => 'ID de pedido no proporcionado']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Inicializar datos de respuesta
$response = [
    'chat_title' => 'Chat del Pedido',
    'messages' => []
];

// Verificar que el pedido pertenece al usuario (o si es admin) y obtener datos
$query = "SELECT p.id, u.nombre as cliente_nombre FROM pedidos p JOIN usuarios u ON p.user_id = u.id WHERE p.id = :pedido_id";
if (!is_admin()) {
    $query .= " AND p.user_id = :user_id";
}
$stmt = $pdo->prepare($query);
$params = ['pedido_id' => $pedido_id];
if (!is_admin()) {
    $params['user_id'] = $user_id;
}
$stmt->execute($params);
$pedido_data = $stmt->fetch();

if (!$pedido_data) {
    echo json_encode(['error' => 'Acceso denegado al chat']);
    exit;
}

if (is_admin()) {
    $response['chat_title'] = "Chat con " . htmlspecialchars($pedido_data['cliente_nombre']) . ", pedido #" . htmlspecialchars($pedido_id);
} else {
    $response['chat_title'] = "Chat sobre tu pedido #" . htmlspecialchars($pedido_id);
}

// Por ahora, devolvemos un array de mensajes vacío. La lógica para obtener mensajes se añadirá después.
echo json_encode($response);