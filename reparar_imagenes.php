<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/db.php';

echo "<h1>Iniciando script para reparar nombres de imágenes...</h1>";

// Mapa de palabras clave a nombres de archivo de imagen.
// ¡Ajusta los nombres de archivo si los tuyos son diferentes!
$mapa_imagenes = [
    'copias'       => 'copias.png',
    'cita'         => 'Pasaporte.png',
    'antecedentes' => 'antecedentes.png',
    'licencia'     => 'licencia.png',
    'plastificado' => 'plastificado.png',
    'fondos negro' => 'fondo_negro.png'
];

try {
    $stmt = $pdo->query("SELECT id, nombre, imagen FROM productos");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $contador_actualizados = 0;

    foreach ($productos as $producto) {
        $nombre_producto_lower = strtolower($producto['nombre']);
        $imagen_encontrada = null;

        // Busca una palabra clave en el nombre del producto
        foreach ($mapa_imagenes as $palabra_clave => $nombre_archivo) {
            if (strpos($nombre_producto_lower, $palabra_clave) !== false) {
                $imagen_encontrada = $nombre_archivo;
                break;
            }
        }

        // Si encontramos una imagen y es diferente a la que ya tiene (o si está vacía)
        if ($imagen_encontrada && $imagen_encontrada !== $producto['imagen']) {
            $update_stmt = $pdo->prepare("UPDATE productos SET imagen = ? WHERE id = ?");
            $update_stmt->execute([$imagen_encontrada, $producto['id']]);
            echo "<p style='color: green;'>- Producto '{$producto['nombre']}' actualizado con la imagen '{$imagen_encontrada}'.</p>";
            $contador_actualizados++;
        } else {
            echo "<p style='color: #888;'>- Producto '{$producto['nombre']}' ya estaba correcto o no se encontró imagen. Se omite.</p>";
        }
    }

    echo "<hr><h2>Proceso finalizado.</h2>";
    echo "<p><strong>Total de productos actualizados: {$contador_actualizados}</strong></p>";
    echo "<p style='color:red; font-weight:bold;'>ACCIÓN IMPORTANTE: ¡Ahora debes borrar este archivo ('reparar_imagenes.php') por seguridad!</p>";

} catch (PDOException $e) {
    die("Error de base de datos: " . $e->getMessage());
}

?>