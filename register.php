<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $cedula = $_POST['cedula'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($nombre) || empty($apellido) || empty($cedula) || empty($email) || empty($password)) {
        $error = 'Todos los campos son obligatorios.';
    } elseif (strlen($password) < 4) {
        $error = 'La contraseña debe tener al menos 4 caracteres.';
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $nombre)) {
        $error = 'El nombre solo puede contener letras y espacios.';
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $apellido)) {
        $error = 'El apellido solo puede contener letras y espacios.';
    } elseif (!preg_match("/^[0-9]+$/", $cedula)) {
        $error = 'La cédula solo puede contener números.';
    } elseif (cedula_exists($pdo, $cedula)) {
        $error = 'La cédula ingresada ya está registrada.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'El correo electrónico ya está en uso.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $nombre_completo_para_db = $nombre . ' ' . $apellido;

            $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, cedula, email, password, rol) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$nombre_completo_para_db, $cedula, $email, $hashed_password, 'user']); 

            header('Location: login.php?status=registered');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrarse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    <main class="container">
        <div class="form-wrapper">
            <h2>Crear una Cuenta</h2>
            <?php if ($error): ?><p style="color: var(--danger-color); margin-bottom: 1rem;"><?php echo $error; ?></p><?php endif; ?>
            <form action="register.php" method="post" style="text-align: left;">
                <div class="form-group"><label>Nombre:</label><input type="text" name="nombre" required pattern="[a-zA-Z\s]+" title="Solo se permiten letras y espacios."></div>
                <div class="form-group"><label>Apellido:</label><input type="text" name="apellido" required pattern="[a-zA-Z\s]+" title="Solo se permiten letras y espacios."></div>
                <div class="form-group"><label>Cédula:</label><input type="text" name="cedula" required pattern="[0-9]+" title="Solo se permiten números."></div>
                <div class="form-group"><label>Email:</label><input type="email" name="email" required></div>
                <div class="form-group"><label>Contraseña:</label><input type="password" name="password" required minlength="4"></div>
                <button type="submit" class="btn" style="width: 100%;">Registrarse</button>
            </form>
        </div>
    </main>

</body>
</html>