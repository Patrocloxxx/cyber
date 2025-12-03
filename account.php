<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$user_id = $_SESSION['user_id'] ?? 0;

if (is_admin()) {
    // --- Lógica solo para el Administrador ---
    $stmt_user = $pdo->prepare("SELECT nombre, email, fecha_registro FROM usuarios WHERE id = ?");
    $stmt_user->execute([$user_id]);
    $user = $stmt_user->fetch(PDO::FETCH_ASSOC);

    $user_name = $user['nombre'] ?? 'Admin';
    $user_email = $user['email'] ?? 'N/A';
    $user_reg_date = $user['fecha_registro'] ?? time();

    $stmt_pedidos = $pdo->query("
        SELECT p.id, p.fecha_pedido, p.estado, p.total, u.nombre AS nombre_usuario,
               GROUP_CONCAT(DISTINCT pr.nombre ORDER BY pr.nombre SEPARATOR ', ') AS servicios
        FROM pedidos p
        JOIN usuarios u ON p.user_id = u.id
        LEFT JOIN detalles_pedido dp ON p.id = dp.pedido_id
        LEFT JOIN productos pr ON dp.producto_id = pr.id
        GROUP BY p.id ORDER BY p.fecha_pedido DESC
    ");
    $pedidos = $stmt_pedidos->fetchAll(PDO::FETCH_ASSOC);

    $stmt_all_users = $pdo->query("SELECT id, nombre, email, rol, fecha_registro FROM usuarios ORDER BY fecha_registro DESC");
    $all_users = $stmt_all_users->fetchAll(PDO::FETCH_ASSOC);
    
    $page_title = "Panel de Administrador";

} else {
    // --- Lógica para el Usuario Normal ---
    $stmt_user = $pdo->prepare("SELECT nombre, email, fecha_registro FROM usuarios WHERE id = ?");
    $stmt_user->execute([$user_id]);
    $user = $stmt_user->fetch(PDO::FETCH_ASSOC);

    $sql = "SELECT * FROM pedidos WHERE user_id = :user_id";
    $params = ['user_id' => $user_id];

    $filter_date = $_GET['filter_date'] ?? null;
    if ($filter_date && validateDate($filter_date)) {
        $sql .= " AND DATE(fecha_pedido) = :filter_date";
        $params['filter_date'] = $filter_date;
    }
    $sql .= " ORDER BY fecha_pedido DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $page_title = "Mi Cuenta";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?> - Inversiones Emily</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        .status { padding: 5px 10px; border-radius: 5px; color: white; font-weight: bold; text-align: center; display: inline-block; min-width: 80px; }
        .status.pendiente { background-color: #ffc107; color: #333; }
        .status.aprobado, .status.listo { background-color: #28a745; }
        .status.denegado { background-color: #dc3545; }
        .status.general, .status.admin, .status.user { background-color: #6c757d; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    <main class="container">
        <div class="page-header">            
            <h2><?php echo $page_title; ?></h2>
        </div>
        
        <h3>Información del Perfil</h3>
        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($user['nombre'] ?? 'N/A'); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></p>
        <p><strong>Miembro desde:</strong> <?php echo htmlspecialchars(date('d/m/Y', strtotime($user['fecha_registro'] ?? time()))); ?></p>
        <hr style="margin: 30px 0;">

        <?php if (is_admin()): ?>
            <!-- VISTA DE ADMIN -->
            <h3>Todos los Pedidos del Sistema</h3>
            <table>
                <thead><tr><th>ID Pedido</th><th>Fecha</th><th>Cliente</th><th>Servicio(s)</th><th>Estado</th><th>Total</th></tr></thead>
                <tbody>
                    <?php foreach ($pedidos as $pedido): ?>
                        <tr>
                            <td>#<?php echo $pedido['id']; ?></td>
                            <td><?php echo date("d/m/Y", strtotime($pedido['fecha_pedido'])); ?></td>
                            <td><?php echo htmlspecialchars($pedido['nombre_usuario']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['servicios'] ?? 'N/A'); ?></td>
                            <td><span class="status <?php echo strtolower(htmlspecialchars($pedido['estado'])); ?>"><?php echo htmlspecialchars(ucfirst($pedido['estado'])); ?></span></td>
                            <td>$<?php echo number_format($pedido['total'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <hr style="margin: 40px 0;">

            <h3>Todos los Usuarios Registrados</h3>
            <table>
                <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Fecha de Registro</th></tr></thead>
                <tbody>
                    <?php foreach ($all_users as $single_user): ?>
                        <tr>
                            <td><?php echo $single_user['id']; ?></td>
                            <td><?php echo htmlspecialchars($single_user['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($single_user['email']); ?></td>
                            <td><span class="status <?php echo strtolower(htmlspecialchars($single_user['rol'])); ?>"><?php echo htmlspecialchars(ucfirst($single_user['rol'])); ?></span></td>
                            <td><?php echo date("d/m/Y", strtotime($single_user['fecha_registro'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>
            <!-- VISTA DE USUARIO NORMAL -->
            <div class="date-filter-form">
                <h4>Filtrar mis pedidos por fecha</h4>
                <form action="account.php" method="get">
                    <div class="form-group"><label for="filter_date">Selecciona una fecha:</label><input type="date" id="filter_date" name="filter_date" value="<?php echo htmlspecialchars($_GET['filter_date'] ?? ''); ?>"></div>
                    <button type="submit" class="btn">Filtrar</button>
                    <a href="account.php" class="btn btn-secondary">Limpiar</a>
                </form>
            </div>

            <?php if (count($pedidos) > 0): ?>
                <table class="order-list">
                    <thead><tr><th>ID Pedido</th><th>Fecha</th><th>Total</th><th>Estado</th><th>Acciones</th></tr></thead>
                    <tbody>
                        <?php foreach ($pedidos as $pedido): ?>
                            <tr class="clickable-row" data-href="pedido_detalle.php?id=<?php echo $pedido['id']; ?>">
                                <td>#<?php echo htmlspecialchars($pedido['id']); ?></td>
                                <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($pedido['fecha_pedido']))); ?></td>
                                <td>$<?php echo htmlspecialchars(number_format($pedido['total'], 2)); ?></td>
                                <td><span class="status <?php echo strtolower(htmlspecialchars($pedido['estado'])); ?>"><?php echo htmlspecialchars(ucfirst($pedido['estado'])); ?></span></td>
                                <td class="actions-cell">
                                    <?php if ($pedido['estado'] === 'pendiente'): ?>
                                        <a href="delete_order.php?id=<?php echo $pedido['id']; ?>" class="btn btn-danger" onclick="event.stopPropagation(); return confirm('¿Estás seguro de que deseas eliminar esta solicitud?');">Eliminar</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No has realizado ningún pedido todavía o no hay pedidos que coincidan con tu búsqueda.</p>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Hacer que las filas de la tabla de pedidos sean clickables
        document.querySelectorAll('.clickable-row').forEach(row => {
            row.addEventListener('click', () => {
                window.location.href = row.dataset.href;
            });
        });
    });
    </script>
</body>
</html>