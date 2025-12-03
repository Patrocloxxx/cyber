<?php
require_once 'admin_functions.php';
check_admin();
require_once __DIR__ . '/includes/db.php';

$user = ['id' => '', 'nombre' => '', 'cedula' => '', 'email' => '', 'rol' => 'user'];
$page_title = 'Agregar Usuario';
$is_edit = false;
$error = '';

if (isset($_GET['edit'])) {
    $is_edit = true;
    $page_title = 'Editar Usuario';
    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
    $stmt->execute([$_GET['edit']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        header('Location: manage_users.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $cedula = $_POST['cedula'];
    $email = $_POST['email'];
    $rol = $_POST['rol'];
    $password = $_POST['password'];

    try {
        if (!preg_match("/^[a-zA-Z\s]+$/", $nombre)) {
            throw new Exception("El nombre solo puede contener letras y espacios.");
        }
        if (!preg_match("/^[0-9]+$/", $cedula)) {
            throw new Exception("La cédula solo puede contener números.");
        }
        if ($is_edit) {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('UPDATE usuarios SET nombre = ?, cedula = ?, email = ?, rol = ?, password = ? WHERE id = ?');
                $stmt->execute([$nombre, $cedula, $email, $rol, $hashed_password, $id]);
            } else {
                $stmt = $pdo->prepare('UPDATE usuarios SET nombre = ?, cedula = ?, email = ?, rol = ? WHERE id = ?');
                $stmt->execute([$nombre, $cedula, $email, $rol, $id]);
            }
        } else {
            if (empty($password) || strlen($password) < 4) {
                throw new Exception("La contraseña es obligatoria y debe tener al menos 4 caracteres.");
            }
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, cedula, email, password, rol) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$nombre, $cedula, $email, $hashed_password, $rol]);
        }
        header('Location: manage_users.php?status=success');
        exit;
    } catch (Exception $e) {
        $error = "Error al guardar: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>    
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    <main class="container">
        <h2><?php echo $page_title; ?></h2>
        <?php if ($error): ?><p style="color:red;"><?php echo $error; ?></p><?php endif; ?>
        <form action="user_form.php<?php echo $is_edit ? '?edit='.$user['id'] : ''; ?>" method="post">
            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
            <div class="form-group"><label>Nombre Completo:</label><input type="text" name="nombre" value="<?php echo htmlspecialchars($user['nombre']); ?>" required pattern="[a-zA-Z\s]+" title="Solo se permiten letras y espacios."></div>
            <div class="form-group"><label>Cédula:</label><input type="text" name="cedula" value="<?php echo htmlspecialchars($user['cedula']); ?>" required pattern="[0-9]+" title="Solo se permiten números."></div>
            <div class="form-group"><label>Email:</label><input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required></div>
            <div class="form-group">
                <label>Rol:</label>
                <select name="rol" required>
                    <option value="user" <?php echo ($user['rol'] === 'user') ? 'selected' : ''; ?>>Usuario</option>
                    <option value="admin" <?php echo ($user['rol'] === 'admin') ? 'selected' : ''; ?>>Administrador</option>
                </select>
            </div>
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" <?php echo !$is_edit ? 'required' : ''; ?> minlength="4">
                <?php if ($is_edit): ?><small>Dejar en blanco para no cambiar.</small><?php endif; ?>
            </div>
            <button type="submit" class="btn">Guardar Usuario</button>
        </form>
    </main>
</body>
</html>