<?php
// admin/dashboard.php
require_once 'admin_functions.php';
check_admin(); // Protege la página
require_once '../db.php';

// Contar ventas y productos para mostrar estadísticas simples
$total_sales = $pdo->query('SELECT COUNT(*) FROM ventas')->fetchColumn();
$total_products = $pdo->query('SELECT COUNT(*) FROM productos')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <div class="container">
            <div id="branding">
                <h1><a href="dashboard.php">Panel de Administración</a></h1>
            </div>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Inicio</a></li>
                    <li><a href="manage_products.php">Gestionar Productos</a></li>
                    <li><a href="sales_report.php">Reporte de Ventas</a></li>
                    <li><a href="index.php" title="Ver Tienda">&#8962;</a></li>
                    <li><a href="../logout.php">Cerrar Sesión</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Bienvenido, <?php echo htmlspecialchars(get_user_name()); ?>!</h2>
        <p>Este es el panel de control de Inversiones Emily y Hermanos C.A.</p>
        
        <div class="stats" style="display: flex; gap: 20px;">
            <div class="stat-box" style="background: #fff; padding: 20px; border: 1px solid #ddd; flex: 1; text-align: center;">
                <h3>Ventas Totales</h3>
                <p style="font-size: 24px;"><?php echo $total_sales; ?></p>
            </div>
            <div class="stat-box" style="background: #fff; padding: 20px; border: 1px solid #ddd; flex: 1; text-align: center;">
                <h3>Productos Registrados</h3>
                <p style="font-size: 24px;"><?php echo $total_products; ?></p>
            </div>
        </div>
    </main>
</body>
</html>