<?php
// admin/product_form.php
require_once 'admin_functions.php';
check_admin();
require_once '../db.php';

$product = ['id' => '', 'nombre' => '', 'categoria' => 'General', 'descripcion' => '', 'precio' => '', 'moneda' => 'USD', 'stock' => '', 'imagen' => 'default.jpg'];
$page_title = 'Agregar Producto';
$is_edit = false;
$error = '';

// Si es para editar, carga los datos del producto
if (isset($_GET['edit'])) {
    $is_edit = true;
    $page_title = 'Editar Producto';
    $stmt = $pdo->prepare('SELECT * FROM productos WHERE id = ?');
    $stmt->execute([$_GET['edit']]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$product) {
        header('Location: manage_products.php');
        exit;
    }
}

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $moneda = $_POST['moneda'];
    $stock = $_POST['stock'];
    $imagen = $product['imagen']; // Mantener la imagen actual por defecto

    // Lógica para subir la imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $file_ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_types)) {
            $new_filename = uniqid('', true) . '.' . $file_ext;
            $upload_path = '../images/' . $new_filename;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $upload_path)) {
                $imagen = $new_filename;
            }
        }
    }
    
    try {
        if ($is_edit) {
            $stmt = $pdo->prepare('UPDATE productos SET nombre = ?, categoria = ?, descripcion = ?, precio = ?, moneda = ?, stock = ?, imagen = ? WHERE id = ?');
            $stmt->execute([$nombre, $categoria, $descripcion, $precio, $moneda, $stock, $imagen, $id]);
        } else {
            // Para nuevos productos, la imagen es obligatoria
            if ($imagen === 'default.jpg' && $_FILES['imagen']['error'] !== 0) {
                 throw new Exception("Debe seleccionar una imagen para el nuevo producto.");
            }
            $stmt = $pdo->prepare('INSERT INTO productos (nombre, categoria, descripcion, precio, moneda, stock, imagen) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$nombre, $categoria, $descripcion, $precio, $moneda, $stock, $imagen]);
        }
        header('Location: manage_products.php?status=success');
        exit;
    } catch (PDOException $e) {
        $error = "Error al guardar el producto: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <div class="container">
            <div id="branding"><h1><a href="dashboard.php">Panel de Administración</a></h1></div>
            <nav><ul><li><a href="dashboard.php">Inicio</a></li><li><a href="manage_products.php">Gestionar Productos</a></li><li><a href="sales_report.php">Reporte de Ventas</a></li><li><a href="index.php" title="Ver Tienda">&#8962;</a></li><li><a href="../logout.php">Cerrar Sesión</a></li></ul></nav>
        </div>
    </header>
    <main class="container">
        <h2><?php echo $page_title; ?></h2>
        <?php if ($error): ?><p style="color:red;"><?php echo $error; ?></p><?php endif; ?>
        <form action="product_form.php<?php echo $is_edit ? '?edit='.$product['id'] : ''; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
            <div class="form-group"><label>Nombre:</label><input type="text" name="nombre" value="<?php echo htmlspecialchars($product['nombre']); ?>" required></div>
            <div class="form-group"><label>Categoría:</label><input type="text" name="categoria" value="<?php echo htmlspecialchars($product['categoria']); ?>" placeholder="Ej: Trámites, Impresiones" required></div>
            <div class="form-group"><label>Descripción:</label><textarea name="descripcion" required><?php echo htmlspecialchars($product['descripcion']); ?></textarea></div>
            <div class="form-group"><label>Precio:</label><input type="number" step="0.01" name="precio" value="<?php echo htmlspecialchars($product['precio']); ?>" required></div>
            <div class="form-group"><label>Moneda (ej. USD, Bs.):</label><input type="text" name="moneda" value="<?php echo htmlspecialchars($product['moneda']); ?>" required></div>
            <div class="form-group"><label>Stock (Inventario):</label><input type="number" name="stock" value="<?php echo htmlspecialchars($product['stock']); ?>" required></div>
            <div class="form-group"><label>Imagen:</label><input type="file" name="imagen"></div>
            <p>Imagen actual: <img src="../images/<?php echo htmlspecialchars($product['imagen']); ?>" width="100"></p>
            <button type="submit" class="btn">Guardar Producto</button>
        </form>
    </main>
</body>
</html>