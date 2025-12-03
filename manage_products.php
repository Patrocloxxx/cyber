<?php
// admin/manage_products.php
require_once 'admin_functions.php';
check_admin();
require_once '../db.php';

// Lógica para eliminar un producto
if (isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM productos WHERE id = ?');
    $stmt->execute([$id_to_delete]);
    header('Location: manage_products.php?status=deleted');
    exit;
}

$products = $pdo->query('SELECT * FROM productos ORDER BY categoria, nombre ASC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Productos</title>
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
        <h2>Gestionar Productos</h2>
        <a href="product_form.php" class="btn">Agregar Nuevo Producto</a>
        <br><br>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo $product['id']; ?></td>
                    <td><img src="../images/<?php echo htmlspecialchars($product['imagen']); ?>" alt="<?php echo htmlspecialchars($product['nombre']); ?>" width="50"></td>
                    <td><?php echo htmlspecialchars($product['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($product['categoria']); ?></td>
                    <td>$<?php echo htmlspecialchars($product['precio']); ?></td>
                    <td><?php echo htmlspecialchars($product['stock']); ?></td>
                    <td>
                        <a href="product_form.php?edit=<?php echo $product['id']; ?>" class="btn" style="background-color: var(--accent-color);">Editar</a>
                        <a href="manage_products.php?delete=<?php echo $product['id']; ?>" class="btn" style="background-color: var(--danger-color);" onclick="return confirm('¿Estás seguro de que quieres eliminar este producto?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>