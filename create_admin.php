<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/db.php';

// --- 1. CONFIGURA AQUÍ LOS DATOS DE TU CUENTA DE ADMIN ---
$nombre_admin = 'Administrador Principal';
$cedula_admin = 'V-00000000'; 
$email_admin = 'admin@inversionesemily.com';
$password_admin = 'admin1234'; 

echo "<h1>Creando cuenta de administrador...</h1>";

try {
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? OR cedula = ?");
    $stmt->execute([$email_admin, $cedula_admin]);
    if ($stmt->fetch()) {
        die("<p style='color:orange;'><strong>Error:</strong> Ya existe un usuario con ese email o cédula. No se ha creado ninguna cuenta nueva. Si ya tienes una cuenta, puedes promoverla a admin manualmente en phpMyAdmin.</p>");
    }

    if (empty($password_admin) || strlen($password_admin) < 4) {
        die("<p style='color:red;'><strong>Error:</strong> La contraseña no puede estar vacía y debe tener al menos 4 caracteres.</p>");
    }

    $hashed_password = password_hash($password_admin, PASSWORD_DEFAULT);
    $rol = 'admin';

    $stmt = $pdo->prepare(
        'INSERT INTO usuarios (nombre, cedula, email, password, rol) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$nombre_admin, $cedula_admin, $email_admin, $hashed_password, $rol]);

    echo "<p style='color:green;'><strong>¡Éxito!</strong> La cuenta de administrador ha sido creada correctamente.</p>";
    echo "<p><strong>Email:</strong> " . htmlspecialchars($email_admin) . "</p>";
    echo "<p><strong>Contraseña:</strong> " . htmlspecialchars($password_admin) . "</p>";
    echo "<hr>";
    echo "<p style='color:red; font-weight:bold;'>ACCIÓN IMPORTANTE: ¡Ahora debes borrar el archivo 'create_admin.php' de tu proyecto por seguridad!</p>";

} catch (PDOException $e) {
    die("Error de base de datos: " . $e->getMessage());
}