<?php
require_once __DIR__ . '/admin_functions.php';
check_admin(); 
require_once __DIR__ . '/includes/db.php';

// Obtener fecha del GET y validarla
$filter_date = $_GET['filter_date'] ?? null;
$product_id_filter = isset($_GET['product_id']) ? (int)$_GET['product_id'] : null;

$sql = "
    SELECT 
        p.id, 
        p.fecha_pedido, 
        p.estado,
        p.total,
        u.nombre AS nombre_usuario, 
        GROUP_CONCAT(pr.nombre SEPARATOR ', ') AS servicios
    FROM pedidos p
    JOIN usuarios u ON p.user_id = u.id
    LEFT JOIN detalles_pedido dp ON p.id = dp.pedido_id
    LEFT JOIN productos pr ON dp.producto_id = pr.id
";

$conditions = [];
$params = [];

if ($filter_date && validateDate($filter_date)) {
    $conditions[] = "DATE(p.fecha_pedido) = :filter_date";
    $params['filter_date'] = $filter_date;
}

if ($product_id_filter) {
    // Usamos una subconsulta para asegurarnos de que el pedido contenga el producto
    $conditions[] = "p.id IN (SELECT pedido_id FROM detalles_pedido WHERE producto_id = :product_id)";
    $params['product_id'] = $product_id_filter;
}

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(' AND ', $conditions);
}


$sql .= " GROUP BY p.id ORDER BY p.fecha_pedido DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Pedidos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .status { padding: 5px 10px; border-radius: 5px; color: white; font-weight: bold; text-align: center; display: inline-block; min-width: 80px; }
        .status.pendiente { background-color: #ffc107; color: #333; } /* Amarillo */
        .status.aprobado { background-color: #28a745; } /* Verde */
        .status.denegado { background-color: #dc3545; } /* Rojo */
        .status.general { background-color: #6c757d; } /* Gris */
    </style>
</head><body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    <main class="container">
        <h2>Gestionar Todos los Pedidos</h2>
        
        <!-- Formularios de filtro -->
        <div class="date-filter-form" style="margin-bottom: 20px;">
            <h4>Filtrar Pedidos</h4>
            <form action="view_orders.php" method="get">
                <div style="display: flex; gap: 20px; align-items: flex-end;">
                    <div class="form-group">
                        <label for="filter_date">Por fecha:</label>
                        <input type="date" id="filter_date" name="filter_date" value="<?php echo htmlspecialchars($_GET['filter_date'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="product_id">Por servicio:</label>
                        <select name="product_id" id="product_id">
                            <option value="">-- Todos los servicios --</option>
                            <?php
                                $products_for_filter = $pdo->query('SELECT id, nombre FROM productos ORDER BY nombre ASC')->fetchAll();
                                foreach ($products_for_filter as $product) {
                                    $selected = ($product_id_filter == $product['id']) ? 'selected' : '';
                                    echo "<option value='{$product['id']}' {$selected}>" . htmlspecialchars($product['nombre']) . "</option>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn">Filtrar</button>
                <a href="view_orders.php" class="btn btn-secondary">Limpiar</a>
            </form>
        </div>
        <table>
            <thead>
                <tr><th>ID Pedido</th><th>Fecha</th><th>Cliente</th><th>Servicio(s)</th><th>Total</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php foreach ($pedidos as $pedido): ?>
                    <tr>
                        <td>#<?php echo $pedido['id']; ?></td>
                        <td><?php echo date("d/m/Y", strtotime($pedido['fecha_pedido'])); ?></td>
                        <td><?php echo htmlspecialchars($pedido['nombre_usuario']); ?></td>
                        <td><?php echo htmlspecialchars($pedido['servicios'] ?? 'N/A'); ?></td>
                        <td>$<?php echo number_format($pedido['total'], 2); ?></td>
                        <td><span class="status <?php echo strtolower(htmlspecialchars($pedido['estado'])); ?>"><?php echo htmlspecialchars(ucfirst($pedido['estado'])); ?></span></td>
                        <td class="actions-cell">
                            <a href="#" class="btn open-chat-btn" data-pedido-id="<?php echo $pedido['id']; ?>" data-title="Pedido #<?php echo $pedido['id']; ?>">Ver Chat</a>
                            <?php if ($pedido['estado'] === 'pendiente'): ?>
                                <a href="update_order_status.php?id=<?php echo $pedido['id']; ?>&status=listo" class="btn" style="background-color: #28a745;" onclick="return confirm('¿Deseas marcar este pedido como LISTO para retirar?')">Marcar como Listo</a>
                                <a href="update_order_status.php?id=<?php echo $pedido['id']; ?>&status=denegado" class="btn" style="background-color: #dc3545;" onclick="return confirm('¿Estás seguro de que quieres DENEGAR este pedido?')">Denegar</a>
                            <?php endif; ?>
                            <a href="delete_order.php?id=<?php echo $pedido['id']; ?>&context=admin" class="btn" style="background-color: #c82333;" onclick="return confirm('¡ATENCIÓN! ¿Estás seguro de que deseas ELIMINAR PERMANENTEMENTE este pedido? Esta acción no se puede deshacer.')">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>