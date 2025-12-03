<?php
if (!is_logged_in()) {
    return; // No mostrar nada si no está logueado
}
?>

<!-- Widget de LISTA de Chats -->
<div id="chat-list-widget" class="chat-widget">
    <div class="chat-widget-header">
        <h4 id="chat-list-title">Mis Chats</h4>
        <button id="close-chat-list-btn" class="close-btn">&times;</button>
    </div>
    <div id="chat-list-body" class="chat-widget-body">
        <!-- La lista de chats se cargará aquí -->
    </div>
</div>

<!-- Widget de Chat INDIVIDUAL -->
<div id="individual-chat-widget" class="chat-widget">
    <div class="chat-widget-header">
        <h4 id="individual-chat-title">Chat</h4>
        <button id="close-individual-chat-btn" class="close-btn">&times;</button>
    </div>
    <div id="individual-chat-body" class="chat-widget-body"></div>
    <div class="chat-widget-footer">
        <form id="individual-chat-form">
            <input type="hidden" id="individual-chat-pedido-id" name="pedido_id">
            <input type="text" id="individual-chat-message-input" class="form-group" placeholder="Escribe un mensaje..." autocomplete="off" style="flex-grow:1; margin:0;">
            <button type="submit" class="btn">Enviar</button>
        </form>
    </div>
</div>

<style>
.chat-icon-btn {
    position: relative;
    background: none;
    border: none;
    cursor: pointer;
}
.unread-indicator-dot {
    position: absolute;
    top: 2px;
    right: 2px;
    width: 10px;
    height: 10px;
    background-color: var(--danger-color);
    border-radius: 50%;
    border: 1px solid white;
}
.chat-list-container {
    padding: 10px;
}
.chat-list-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    border-bottom: 1px solid var(--secondary-gray);
    cursor: pointer;
    text-decoration: none;
    color: var(--text-color);
    transition: background-color 0.3s;
}
.chat-list-item:hover {
    background-color: var(--primary-gray);
}
.chat-list-item .info .user {
    font-weight: bold;
}
.chat-list-item .info .service {
    font-size: 0.9em;
    color: #666;
}
.chat-list-item .unread-indicator {
    width: 12px;
    height: 12px;
    background-color: var(--accent-color);
    border-radius: 50%;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const openChatListBtn = document.getElementById('global-chat-list-btn');
    if (!openChatListBtn) return;

    const chatListWidget = document.getElementById('chat-list-widget');
    const chatListBody = document.getElementById('chat-list-body');
    const closeChatListBtn = document.getElementById('close-chat-list-btn');
    
    // Elementos del widget de chat individual
    const individualChatWidget = document.getElementById('individual-chat-widget');
    const individualChatTitle = document.getElementById('individual-chat-title');
    const individualChatBody = document.getElementById('individual-chat-body');
    const closeIndividualChatBtn = document.getElementById('close-individual-chat-btn');
    const individualChatForm = document.getElementById('individual-chat-form');
    const individualMessageInput = document.getElementById('individual-chat-message-input');
    const individualChatPedidoIdInput = document.getElementById('individual-chat-pedido-id');

    const openChatListWidget = () => {
        chatListWidget.classList.add('open');
        loadChatList();
    };

    const closeChatListWidget = () => {
        chatListWidget.classList.remove('open');
    };

    openChatListBtn.addEventListener('click', () => {
        if (chatListWidget.classList.contains('open')) {
            closeChatListWidget();
        } else {
            openChatListWidget();
        }
    });
    closeChatListBtn.addEventListener('click', closeChatListWidget);
    closeIndividualChatBtn.addEventListener('click', () => {
        individualChatWidget.classList.remove('open');
        clearInterval(window.chatInterval);
    });

    const escapeHTML = (str) => {
        const p = document.createElement('p');
        p.appendChild(document.createTextNode(str));
        return p.innerHTML;
    };

    const loadChatList = async () => {
        chatListBody.innerHTML = '<p style="text-align:center; padding: 20px;">Cargando chats...</p>';
        try {
            const response = await fetch('/Proyecto 5to semestre/api/chat_api.php?action=list_chats');
            if (!response.ok) throw new Error('Error al cargar la lista de chats');
            
            const chats = await response.json();
            chatListBody.innerHTML = '';

            if (chats.length === 0) {
                chatListBody.innerHTML = '<p style="text-align:center; padding: 20px;">No tienes chats activos.</p>';
                return;
            }

            const chatListContainer = document.createElement('div');
            chatListContainer.className = 'chat-list-container';

            chats.forEach(chat => {
                const chatItem = document.createElement('a');
                chatItem.href = '#';
                chatItem.className = 'chat-list-item';
                chatItem.dataset.pedidoId = chat.pedido_id;
                
                let userInfo = '';
                if (chat.usuario_nombre && <?php echo is_admin() ? 'true' : 'false'; ?>) {
                     userInfo = `<div class="user">${escapeHTML(chat.usuario_nombre)}</div>`;
                }

                chatItem.innerHTML = `
                    <div class="info">
                        ${userInfo}
                        <div class="service">Pedido #${escapeHTML(chat.pedido_id)}: ${escapeHTML(chat.producto_nombre)}</div>
                    </div>
                    ${chat.unread_count > 0 ? '<div class="unread-indicator"></div>' : ''}
                `;

                chatItem.addEventListener('click', (e) => {
                    e.preventDefault();
                    closeChatListWidget(); // Cerramos la lista
                    openIndividualChat(chat.pedido_id, `Pedido #${chat.pedido_id}`);
                });

                chatListContainer.appendChild(chatItem);
            });
            chatListBody.appendChild(chatListContainer);

        } catch (error) {
            console.error(error);
            chatListBody.innerHTML = '<p style="text-align:center; color:red; padding: 20px;">No se pudieron cargar los chats.</p>';
        }
    };

    // --- Lógica para el chat individual ---
    const openIndividualChat = (pedidoId, title) => {
        individualChatTitle.textContent = title;
        individualChatPedidoIdInput.value = pedidoId;
        individualChatWidget.classList.add('open');
        loadIndividualChatMessages(pedidoId);
        clearInterval(window.chatInterval);
        window.chatInterval = setInterval(() => loadIndividualChatMessages(pedidoId), 3000);
    };

    const scrollToBottom = () => { individualChatBody.scrollTop = individualChatBody.scrollHeight; };

    const loadIndividualChatMessages = async (pedidoId) => {
        if (!individualChatWidget.classList.contains('open')) return;
        try {
            const response = await fetch(`/Proyecto 5to semestre/api/chat_api.php?pedido_id=${pedidoId}`);
            if (!response.ok) throw new Error('Error al cargar mensajes');
            const messages = await response.json();
            individualChatBody.innerHTML = '';
            if (messages.length === 0) {
                individualChatBody.innerHTML = '<p style="text-align: center; padding: 20px; color: #888;">Aún no hay mensajes. ¡Sé el primero en escribir!</p>';
                return;
            }
            messages.forEach(msg => {
                const messageDiv = document.createElement('div');
                const messageType = msg.user_id == <?php echo $_SESSION['user_id']; ?> ? 'sent' : 'received';
                messageDiv.className = `message ${messageType}`;
                const formattedTime = new Date(msg.timestamp).toLocaleString('es-ES', { hour: '2-digit', minute: '2-digit' });
                messageDiv.innerHTML = `<div class="message-content">${escapeHTML(msg.message).replace(/\n/g, '<br>')}</div><div class="timestamp">${formattedTime}</div>`;
                individualChatBody.appendChild(messageDiv);
            });
            scrollToBottom();
        } catch (error) {
            console.error(error);
            individualChatBody.innerHTML = '<p style="text-align:center; color:red; padding: 20px;">Error al cargar el chat.</p>';
        }
    };

    individualChatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = individualMessageInput.value.trim();
        const pedidoId = individualChatPedidoIdInput.value;
        if (!message || !pedidoId) return;
        try {
            const response = await fetch('/Proyecto 5to semestre/api/chat_api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ pedido_id: pedidoId, message: message }) });
            if (response.ok) { individualMessageInput.value = ''; await loadIndividualChatMessages(pedidoId); }
        } catch (error) { console.error('Error al enviar mensaje:', error); }
    });

    window.openIndividualChat = openIndividualChat; // Hacemos la función global
});
</script>