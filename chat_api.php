<?php
header('Content-Type: application/json');

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) { // Debería estar ya iniciada, pero por si acaso
    session_start();
}

if (!is_logged_in()) {
    echo json_encode(['error' => 'No autenticado']);
    http_response_code(401);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') { // --- LÓGICA GET ---

    $action = $_GET['action'] ?? 'get_messages';

    // Acción para listar todos los chats de un usuario
    if ($action === 'list_chats') {
        $sql = "
            SELECT 
                p.id as pedido_id,
                COALESCE((SELECT pr.nombre FROM productos pr JOIN detalles_pedido dp ON pr.id = dp.producto_id WHERE dp.pedido_id = p.id LIMIT 1), 'Chat General') as producto_nombre,
                u.nombre as usuario_nombre,
                (SELECT COUNT(*) FROM chat_messages cm WHERE cm.pedido_id = p.id AND cm.is_read = 0 AND cm.user_id != :user_id_param) as unread_count
            FROM pedidos p
            JOIN usuarios u ON p.user_id = u.id
            LEFT JOIN detalles_pedido dp ON p.id = dp.pedido_id
            LEFT JOIN productos pr ON dp.producto_id = pr.id
        ";
        
        $params = [':user_id_param' => $user_id];

        $where_clause = "";
        if (!is_admin()) {
            $where_clause = " WHERE p.user_id = :user_id_main ";
            $params[':user_id_main'] = $user_id;
        }

        $sql .= $where_clause . " GROUP BY p.id ORDER BY MAX(COALESCE((SELECT MAX(timestamp) FROM chat_messages WHERE pedido_id = p.id), p.fecha_pedido)) DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $chats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($chats);
        exit;
    }

    // Acción para obtener/crear un chat general con un usuario
    if ($action === 'get_general_chat' && is_admin()) {
        $contact_user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
        if (!$contact_user_id) {
            echo json_encode(['error' => 'ID de usuario no proporcionado']);
            http_response_code(400);
            exit;
        }

        // Buscar un chat general existente (pedido sin detalles)
        $stmt = $pdo->prepare("
            SELECT p.id FROM pedidos p 
            LEFT JOIN detalles_pedido dp ON p.id = dp.pedido_id
            WHERE p.user_id = ? AND dp.id IS NULL
        ");
        $stmt->execute([$contact_user_id]);
        $pedido_id = $stmt->fetchColumn();

        if (!$pedido_id) {
            // Si no existe, crear un nuevo pedido "general"
            $stmt_insert = $pdo->prepare("INSERT INTO pedidos (user_id, total, estado, fecha_pedido) VALUES (?, 0, 'general', NOW())");
            $stmt_insert->execute([$contact_user_id]);
            $pedido_id = $pdo->lastInsertId();
        }

        echo json_encode(['pedido_id' => $pedido_id]);
        exit;
    }

    $pedido_id = isset($_GET['pedido_id']) ? (int)$_GET['pedido_id'] : 0; // Para obtener mensajes de un chat

    if (!$pedido_id) {
        echo json_encode(['error' => 'ID de pedido no proporcionado']);
        http_response_code(400);
        exit;
    }

    // Verificar que el usuario tiene permiso para ver este chat
    $stmt_perm = $pdo->prepare("SELECT user_id FROM pedidos WHERE id = ?");
    $stmt_perm->execute([$pedido_id]);
    $owner_id = $stmt_perm->fetchColumn();

    if ($owner_id !== $user_id && !is_admin()) {
        echo json_encode(['error' => 'Acceso denegado']);
        http_response_code(403);
        exit;
    }

    // Obtener los mensajes
    $stmt = $pdo->prepare("
        SELECT cm.user_id, cm.message, cm.timestamp, u.nombre as sender_name 
        FROM chat_messages cm 
        LEFT JOIN usuarios u ON cm.user_id = u.id 
        WHERE cm.pedido_id = ? ORDER BY cm.timestamp ASC
    ");
    $stmt->execute([$pedido_id]);
    $messages = $stmt->fetchAll();

    echo json_encode($messages);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // --- LÓGICA POST ---
    $data = json_decode(file_get_contents('php://input'), true);
    $pedido_id = $data['pedido_id'] ?? 0;
    $message = trim($data['message'] ?? '');

    if (!$pedido_id || empty($message)) {
        echo json_encode(['error' => 'Datos inválidos']);
        http_response_code(400);
        exit;
    }

    // Verificar permiso antes de insertar
    $stmt_perm = $pdo->prepare("SELECT user_id FROM pedidos WHERE id = ?");
    $stmt_perm->execute([$pedido_id]);
    $owner_id = $stmt_perm->fetchColumn();

    if (!$owner_id) {
        echo json_encode(['error' => 'El pedido no existe']);
        http_response_code(404);
        exit;
    }
    if ($owner_id !== $user_id && !is_admin()) {
        echo json_encode(['error' => 'No tienes permiso para escribir en este chat']);
        http_response_code(403);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO chat_messages (pedido_id, user_id, message) VALUES (?, ?, ?)");
    $success = $stmt->execute([$pedido_id, $user_id, $message]);

    echo json_encode(['success' => $success]);
}
?>