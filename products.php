<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'db.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'functions.php';

require_login();

$stmt = $pdo->query('SELECT * FROM productos ORDER BY nombre ASC');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuestros Servicios - Cyber Emily</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>

    <main class="container">
        <div class="page-header">            
            <h2>Nuestros Servicios</h2>
        </div>
        <section class="products">
            <?php foreach ($products as $product): ?>
            <div class="product">
                <div class="product-image-container">
                    <img src="images/<?php echo htmlspecialchars($product['imagen'] ?? 'default.jpg'); ?>" alt="<?php echo htmlspecialchars($product['nombre']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="product-overlay" title="Ver detalles de <?php echo htmlspecialchars($product['nombre']); ?>">
                        <p class="overlay-description"><?php echo htmlspecialchars($product['descripcion']); ?></p>
                        <p class="overlay-price">Desde: <?php echo htmlspecialchars($product['moneda'] ?? ''); ?> <?php echo htmlspecialchars(number_format($product['precio'], 2)); ?></p>
                    </a>
                </div>
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($product['nombre']); ?></h3>
                    <?php if (is_admin()): ?>
                        <a href="view_orders.php?product_id=<?php echo $product['id']; ?>" class="btn" style="text-decoration: none; background-color: var(--accent-color);">Ver Pedidos</a>
                    <?php else: ?>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn">Ver Opciones</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </section>
    </main>

    <?php require_once __DIR__ . '/includes/chat_widget.php'; ?>
</body>
</html>