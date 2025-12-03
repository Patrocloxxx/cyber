<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$cart_items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));

    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id IN ($placeholders)");
    $stmt->execute($product_ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as $product) {
        $quantity = $_SESSION['cart'][$product['id']];
        $subtotal = $product['precio'] * $quantity;
        $cart_items[] = [
            'id' => $product['id'],
            'nombre' => $product['nombre'],
            'precio' => $product['precio'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
        $total += $subtotal;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <header>
        <div class="container">
            <div id="branding"><h1><a href="index.php">Inversiones Emily y Hermanos C.A.</a></h1></div>
            <nav><ul><li><a href="index.php">Inicio</a></li><li><a href="products.php">Servicios</a></li><li><a href="login.php">Iniciar Sesión</a></li></ul></nav>
        </div>
    </header>
    <main class="container">
        <div class="page-header">
            <a href="index.php" class="back-arrow" title="Volver al inicio">&#8962;</a>
            <h2>Tu Carrito de Compras</h2>
        </div>
        <?php if (empty($cart_items)): ?>
            <p>Tu carrito está vacío.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                            <td>$<?php echo number_format($item['precio'], 2); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" style="text-align:right;">Total:</th>
                        <th>$<?php echo number_format($total, 2); ?></th>
                    </tr>
                </tfoot>
            </table>
            <br>
            <a href="checkout.php" class="btn" style="float:right; text-decoration: none;">Proceder a la Solicitud</a>
        <?php endif; ?>
    </main>
</body>
</html>