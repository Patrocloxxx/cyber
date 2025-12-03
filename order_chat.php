<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$pedido_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$pedido_id) {
    header('Location: account.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
$stmt->execute([$pedido_id]);
$pedido = $stmt->fetch();

if (!$pedido || ($pedido['user_id'] !== $_SESSION['user_id'] && !is_admin())) {
    header('Location: account.php'); 
    exit;
}

$stmt_mark_read = $pdo->prepare("UPDATE chat_messages SET is_read = 1 WHERE pedido_id = ? AND user_id != ?");
$stmt_mark_read->execute([$pedido_id, $_SESSION['user_id']]);

$stmt_product = $pdo->prepare("SELECT pr.nombre FROM productos pr JOIN pedidos p ON pr.id = p.producto_id WHERE p.id = ?");
$stmt_product->execute([$pedido_id]);
$product_name = $stmt_product->fetchColumn();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Chat del Pedido #<?php echo $pedido_id; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .chat-box {
            border: 1px solid var(--secondary-gray);
            padding: 20px;
            height: 400px;
            overflow-y: auto;
            margin-bottom: 20px;
            background: var(--primary-gray); 
            border-radius: 8px;
        }
        .message { margin-bottom: 15px; display: flex; flex-direction: column; max-width: 85%; }
        .message .sender { font-weight: bold; color: var(--accent-color); }
        .message .timestamp { font-size: 0.8em; color: #888; }
        .message-content { padding: 10px 15px; border-radius: 10px; display: inline-block; word-wrap: break-word; line-height: 1.5; }
        
        .message.sent { align-self: flex-end; align-items: flex-end; } /* Mensajes enviados por el usuario actual */
        .message.sent .message-content { background: #dcf8c6; color: #333; } /* Verde claro, similar a WhatsApp */
        
        .message.received { align-self: flex-start; align-items: flex-start; } /* Mensajes recibidos */
        .message.received .message-content { background: #f1f1f1; color: var(--text-color); } /* Gris muy claro */
        
        .chat-form { display: flex; }
        .chat-form textarea { flex: 1; padding: 10px; border-radius: 5px; } 
        .chat-form button { margin-left: 10px; }
    </style>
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
            <h2>Chat sobre: <?php echo htmlspecialchars($product_name); ?> (Pedido #<?php echo $pedido_id; ?>)</h2>
        </div>
        
        <div class="chat-box" id="chat-box">
        </div>

        <form id="chat-form" class="chat-form">
            <textarea name="message" id="message-input" placeholder="Escribe tu mensaje aquí..." required></textarea>
            <button type="submit" class="btn">Enviar</button>
        </form>
    </main>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatBox = document.getElementById('chat-box');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        const pedidoId = <?php echo $pedido_id; ?>;
        const currentUserId = <?php echo $_SESSION['user_id']; ?>;

        function scrollToBottom() {
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        async function fetchMessages() {
            try {
                const response = await fetch(`api/chat_api.php?pedido_id=${pedidoId}`);
                if (!response.ok) throw new Error('Network response was not ok');
                
                const messages = await response.json();
                chatBox.innerHTML = ''; 
                
                messages.forEach(msg => {
                    const messageDiv = document.createElement('div');
                    messageDiv.className = `message ${msg.user_id == currentUserId ? 'sent' : 'received'}`;
                    
                    messageDiv.innerHTML = `
                        <div class="sender">${escapeHTML(msg.sender_name)}</div>
                        <div class="message-content">${escapeHTML(msg.message).replace(/\n/g, '<br>')}</div>
                        <div class="timestamp">${new Date(msg.timestamp).toLocaleString('es-ES')}</div>
                    `;
                    chatBox.appendChild(messageDiv);
                });
                
                scrollToBottom();
            } catch (error) {
                console.error('Error fetching messages:', error);
            }
        }

        chatForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message) return;

            try {
                const response = await fetch('api/chat_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        pedido_id: pedidoId,
                        message: message
                    })
                });

                if (response.ok) {
                    messageInput.value = '';
                    fetchMessages(); 
                } else {
                    console.error('Failed to send message');
                }
            } catch (error) {
                console.error('Error sending message:', error);
            }
        });

        function escapeHTML(str) {
            return str.replace(/[&<>'"]/g, 
                tag => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;',
                    "'": '&#39;', '"': '&quot;'
                }[tag] || tag)
            );
        }

        fetchMessages();
        setInterval(fetchMessages, 3000); 
    });
    </script>
</body>
</html>