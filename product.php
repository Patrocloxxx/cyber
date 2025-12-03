<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$product_id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM productos WHERE id = ?');
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: 404.php'); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['nombre']); ?> - Inversiones Emily</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>

    <main class="container">
        <div class="page-header"></div>
        <div class="product-detail" style="display:flex; gap: 30px;">
            <div class="product-image" style="flex:1;"><img src="images/<?php echo htmlspecialchars($product['imagen'] ?? 'default.jpg'); ?>" alt="<?php echo htmlspecialchars($product['nombre']); ?>" style="max-width:100%;"></div>
            <div class="product-info" style="flex:1;">
                <h2><?php echo htmlspecialchars($product['nombre']); ?></h2>
                <p style="font-size: 24px; color: var(--accent-color); font-weight: bold;">Desde: <?php echo htmlspecialchars($product['moneda'] ?? 'USD'); ?> <?php echo htmlspecialchars(number_format($product['precio'], 2)); ?></p>
                <div class="product-description">
                    <p><?php echo nl2br(htmlspecialchars($product['descripcion'])); ?></p>
                </div>

                <?php if (is_admin()): ?>
                    <div class="admin-actions" style="margin-top: 20px;">
                        <a href="view_orders.php?product_id=<?php echo $product['id']; ?>" class="btn">Ver Pedidos de este Servicio</a>
                    </div>
                <?php else: ?>
                    <form action="add_to_cart.php" method="post" class="service-form">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                        <?php if (stripos($product['nombre'], 'Copias') !== false || stripos($product['nombre'], 'Plastificado') !== false): ?>
                            <div class="form-group">
                                <label for="quantity">Cantidad:</label>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" required>
                            </div>
                        <?php elseif (stripos($product['nombre'], 'Fondos Negro') !== false): ?>
                            <div class="form-group">
                                <label for="quantity">Cantidad:</label>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" required>
                            </div>
                            <div class="form-group">
                                <label for="file_upload">Subir Título (PDF/JPG):</label>
                                <input type="file" id="file_upload" name="file_upload" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                        <?php elseif (stripos($product['nombre'], 'Cita') !== false || stripos($product['nombre'], 'Antecedentes') !== false): ?>
                            <p>Por favor, complete los siguientes datos para el trámite (sin caracteres especiales):</p>
                            <div class="form-group"><label for="full_name">Nombre Completo:</label><input type="text" id="full_name" name="custom_fields[Nombre Completo]" required pattern="[a-zA-Z\s]+" title="Solo se permiten letras y espacios."></div>
                            <div class="form-group"><label for="id_number">Número de Cédula:</label><input type="text" id="id_number" name="custom_fields[Cédula]" required pattern="[0-9]+" title="Solo se permiten números."></div>
                        <?php endif; ?>
                        
                        <button type="submit" class="btn">Solicitar Servicio</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php require_once __DIR__ . '/includes/chat_widget.php'; ?>
</body>
</html>