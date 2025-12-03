<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$user_id = $_SESSION['user_id'];

$sql = "
    SELECT 
        p.id as pedido_id,
        COALESCE(pr.nombre, 'Chat General') as producto_nombre,
        u.nombre as usuario_nombre,
        (SELECT COUNT(*) FROM chat_messages cm WHERE cm.pedido_id = p.id AND cm.is_read = 0 AND cm.user_id != ?) as unread_count,
        MAX(COALESCE((SELECT MAX(timestamp) FROM chat_messages WHERE pedido_id = p.id), p.fecha_pedido)) as last_activity
    FROM pedidos p
    JOIN usuarios u ON p.user_id = u.id
    LEFT JOIN detalles_pedido dp ON p.id = dp.pedido_id /* Unimos con detalles */
    LEFT JOIN productos pr ON dp.producto_id = pr.id /* Y luego con productos */
";

$params = [$user_id];

if (!is_admin()) {
    $sql .= " WHERE p.user_id = ?";
    $params[] = $user_id;
}

$sql .= " GROUP BY p.id ORDER BY last_activity DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$chats = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Chats</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <header>
        <div class="container">
            <div id="branding"><h1><a href="index.php">Inversiones Emily</a></h1></div>
            <nav>
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="account.php">Mi Cuenta</a></li>
                    <li><a href="logout.php">Cerrar Sesión</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
        <div class="page-header">            
            <h2>Chats Recientes</h2>
        </div>
        <div class="chat-list-container">
            <?php if (empty($chats)): ?>
                <p>No tienes chats activos.</p>
            <?php else: ?>
                <?php foreach ($chats as $chat): ?>
                    <a href="#" class="chat-list-item open-chat-btn" data-pedido-id="<?php echo $chat['pedido_id']; ?>">
                        <div class="info">
                            <?php if (is_admin()): ?>
                                <div class="user"><?php echo htmlspecialchars($chat['usuario_nombre']); ?></div>
                            <?php endif; ?>
                            <div class="service">Servicio: <?php echo htmlspecialchars($chat['producto_nombre']); ?></div>
                        </div>
                        <?php if ($chat['unread_count'] > 0): ?>
                            <div class="unread-indicator"></div>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Widget de Chat (inicialmente oculto) -->
    <div id="chat-widget" class="chat-widget">
        <div class="chat-widget-header">
            <h4 id="chat-title">Chat</h4>
            <button id="close-chat-btn" class="close-btn">&times;</button>
        </div>
        <div id="chat-body" class="chat-widget-body"></div>
        <div class="chat-widget-footer">
            <form id="chat-form">
                <input type="hidden" id="chat-pedido-id" name="pedido_id">
                <input type="text" id="chat-message-input" class="form-group" placeholder="Escribe un mensaje..." autocomplete="off" style="flex-grow:1; margin:0;">
                <button type="submit" class="btn">Enviar</button>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const chatWidget = document.getElementById('chat-widget');
        const chatTitle = document.getElementById('chat-title');
        const chatBody = document.getElementById('chat-body');
        const closeChatBtn = document.getElementById('close-chat-btn');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('chat-message-input');
        const chatPedidoIdInput = document.getElementById('chat-pedido-id');
        
        const currentUserId = <?php echo $_SESSION['user_id']; ?>;
        let chatInterval;

        document.querySelectorAll('.open-chat-btn').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const pedidoId = button.dataset.pedidoId;
                openChat(pedidoId);
            });
        });

        const openChat = (pedidoId) => {
            chatTitle.textContent = `Chat del Pedido #${pedidoId}`;
            chatPedidoIdInput.value = pedidoId;
            chatWidget.classList.add('open');
            loadChatMessages(pedidoId);
            clearInterval(chatInterval);
            chatInterval = setInterval(() => loadChatMessages(pedidoId), 5000);
        };

        const closeChat = () => {
            chatWidget.classList.remove('open');
            clearInterval(chatInterval);
        };

        closeChatBtn.addEventListener('click', closeChat);

        const scrollToBottom = () => { chatBody.scrollTop = chatBody.scrollHeight; };

        const escapeHTML = (str) => {
            const p = document.createElement('p');
            p.appendChild(document.createTextNode(str));
            return p.innerHTML;
        };

        const loadChatMessages = async (pedidoId) => {
            if (!chatWidget.classList.contains('open')) return;
            try {
                const response = await fetch(`api/chat_api.php?pedido_id=${pedidoId}`);
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                const messages = await response.json();
                chatBody.innerHTML = '';
                if (messages.length === 0) {
                    chatBody.innerHTML = '<p style="text-align: center; color: #888;">Aún no hay mensajes.</p>';
                    return;
                }
                messages.forEach(msg => {
                    const messageDiv = document.createElement('div');
                    const messageType = msg.user_id == currentUserId ? 'sent' : 'received';
                    messageDiv.className = `message ${messageType}`;
                    const formattedTime = new Date(msg.timestamp).toLocaleString('es-ES', { hour: '2-digit', minute: '2-digit' });
                    messageDiv.innerHTML = `<div class="message-content">${escapeHTML(msg.message).replace(/\n/g, '<br>')}</div><div class="timestamp">${formattedTime}</div>`;
                    chatBody.appendChild(messageDiv);
                });
                scrollToBottom();
            } catch (error) {
                console.error('Error al cargar mensajes:', error);
                chatBody.innerHTML = '<p style="text-align: center; color: var(--danger-color);">Error al cargar el chat.</p>';
            }
        };

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = messageInput.value.trim();
            const pedidoId = chatPedidoIdInput.value;
            if (!message || !pedidoId) return;
            try {
                const response = await fetch('api/chat_api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ pedido_id: pedidoId, message: message }) });
                if (response.ok) { messageInput.value = ''; await loadChatMessages(pedidoId); }
            } catch (error) { console.error('Error al enviar mensaje:', error); }
        });
    });
    </script>
</body>
</html>