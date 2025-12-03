<?php
// admin/sales_report.php
require_once 'admin_functions.php';
check_admin();
require_once '../db.php';

// Consulta para obtener las ventas con el nombre del cliente
$stmt = $pdo->query('
    SELECT v.id, v.fecha, v.total, u.nombre_completo 
    FROM ventas v
    JOIN usuarios u ON v.id_usuario = u.id
    ORDER BY v.fecha DESC
');
$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div id="branding"><h1><a href="dashboard.php">Panel de Administración</a></h1></div>
            <nav><ul><li><a href="dashboard.php">Inicio</a></li><li><a href="manage_products.php">Gestionar Productos</a></li><li><a href="sales_report.php">Reporte de Ventas</a></li><li><a href="index.php" title="Ver Tienda">&#8962;</a></li><li><a href="../logout.php">Cerrar Sesión</a></li></ul></nav>
        </div>
    </header>
    <main class="container">
        <h2>Reporte de Ventas</h2>
        <table>
            <thead>
                <tr>
                    <th>ID Venta</th><th>Fecha</th><th>Cliente</th><th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sales as $sale): ?>
                <tr>
                    <td><?php echo $sale['id']; ?></td><td><?php echo date('d/m/Y H:i', strtotime($sale['fecha'])); ?></td><td><?php echo htmlspecialchars($sale['nombre_completo']); ?></td><td>$<?php echo number_format($sale['total'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>