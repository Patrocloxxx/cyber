<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

$is_logged_in = is_logged_in();
$is_admin = is_admin();
$unread_count = $is_logged_in ? get_unread_message_count($pdo) : 0;

$current_page = basename($_SERVER['PHP_SELF']);
$is_auth_page = in_array($current_page, ['login.php', 'register.php']) || ($current_page === 'index.php' && !$is_logged_in);
?>
<header>
    <div class="container">
        <div id="branding">
            <h1><a href="/Proyecto 5to semestre/index.php">Inversiones Emily y Hermanos C.A.</a></h1>
        </div>
        <?php if (!$is_auth_page): ?>
        <div class="nav-wrapper">
            <nav>
                <ul>
                    <li><a href="/Proyecto 5to semestre/products.php">Servicios</a></li>
                    <?php if ($is_logged_in): ?>
                        <li><a href="/Proyecto 5to semestre/account.php"><?php echo $is_admin ? 'Panel de Admin' : 'Mi Cuenta'; ?></a></li>
                    <?php else: ?>
                        <li><a href="/Proyecto 5to semestre/index.php">Inicio</a></li>
                        <li><a href="/Proyecto 5to semestre/login.php">Iniciar Sesión</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php if ($is_logged_in): ?>
            <div class="header-icons" style="display: flex; align-items: center; gap: 20px; margin-left: 20px;">
                <button id="global-chat-list-btn" class="chat-icon-btn" title="Ver mis chats" style="position: relative;">
                    <img src="/Proyecto 5to semestre/images/chat.png" alt="Abrir Chats" style="height: 24px; display: block;">
                    <?php if ($unread_count > 0): ?><span class="unread-indicator-dot"></span><?php endif; ?>
                </button>
                <a href="/Proyecto 5to semestre/index.php" title="Inicio" class="home-icon-btn">
                    <img src="/Proyecto 5to semestre/images/inicio.png" alt="Inicio" style="height: 24px; display: block;">
                </a>
                <a href="#" id="logout-btn" title="Cerrar Sesión" class="logout-icon-btn">
                    <img src="/Proyecto 5to semestre/images/cerrar_sesion.png" alt="Cerrar Sesión" style="height: 24px; display: block;">
                </a>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</header>

<style>
    /* Estilo para los íconos de la cabecera */
    .home-icon-btn img,
    .chat-icon-btn img,
    .logout-icon-btn img {
        transition: filter 0.3s ease; /* Transición suave */
    }

    /* Al pasar el mouse sobre el ícono de chat, se pone azul */
    .chat-icon-btn:hover img {
        filter: invert(38%) sepia(79%) saturate(4375%) hue-rotate(195deg) brightness(96%) contrast(94%);
    }

    /* Al pasar el mouse sobre el ícono de inicio, se pone verde */
    .home-icon-btn:hover img {
        filter: invert(48%) sepia(79%) saturate(450%) hue-rotate(95deg) brightness(95%) contrast(89%);
    }

    /* Al pasar el mouse sobre el ícono de salir, se pone rojo */
    .logout-icon-btn:hover img {
        filter: invert(25%) sepia(80%) saturate(5000%) hue-rotate(355deg) brightness(100%) contrast(100%);
    }

    /* Al pasar el mouse sobre los enlaces de navegación, se ponen azules */
    #branding h1 a:hover,
    .nav-wrapper nav ul li a:hover {
        color: #007bff; /* Azul brillante */
    }

    /* Transición suave para el cambio de color */
    #branding h1 a,
    .nav-wrapper nav ul li a {
        transition: color 0.3s ease;
    }
</style>
<?php if ($is_logged_in): ?>
<!-- Modal de confirmación para cerrar sesión -->
<div id="logout-modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5); align-items: center; justify-content: center;">
    <div class="form-wrapper" style="background: white; padding: 30px; border-radius: 8px; text-align: center; max-width: 400px; margin: auto;">
        <h3 style="margin-top: 0;">Advertencia: ¿Estás seguro?</h3>
        <p>Estás a punto de cerrar tu sesión actual.</p>
        <div style="display: flex; justify-content: center; gap: 15px; margin-top: 20px;">
            <button id="confirm-logout-btn" class="btn" style="background-color: #dc3545; text-decoration: none;">Salir</button>
            <button id="cancel-logout-btn" class="btn" style="background-color: #28a745; text-decoration: none;">Cancelar</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const logoutBtn = document.getElementById('logout-btn');
    const logoutModal = document.getElementById('logout-modal');
    const confirmLogoutBtn = document.getElementById('confirm-logout-btn');
    const cancelLogoutBtn = document.getElementById('cancel-logout-btn');

    if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            logoutModal.style.display = 'flex';
        });
    }

    if (cancelLogoutBtn) {
        cancelLogoutBtn.addEventListener('click', () => {
            logoutModal.style.display = 'none';
        });
    }

    if (confirmLogoutBtn) {
        confirmLogoutBtn.addEventListener('click', () => {
            window.location.href = '/Proyecto 5to semestre/logout.php';
        });
    }

    window.addEventListener('click', (e) => {
        if (e.target === logoutModal) {
            logoutModal.style.display = 'none';
        }
    });
});
</script>
<?php endif; ?>