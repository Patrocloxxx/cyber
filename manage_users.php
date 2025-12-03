<?php
require_once 'admin_functions.php';
check_admin();
require_once __DIR__ . '/includes/db.php';

$error = '';
$success = '';

if (isset($_GET['delete'])) {
    $id_to_delete = (int)$_GET['delete'];
    if ($id_to_delete !== $_SESSION['user_id']) {
        $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id = ?');
        $stmt->execute([$id_to_delete]);
        header('Location: manage_users.php?status=deleted');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_admin'])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cedula = $_POST['cedula'];

    try {
        if (empty($nombre) || empty($email) || empty($password) || empty($cedula)) {
            throw new Exception("Todos los campos son obligatorios.");
        }
        if (strlen($password) < 4) {
            throw new Exception("La contraseña debe tener al menos 4 caracteres.");
        }
        // Puedes añadir más validaciones aquí (email, cédula existente, etc.)

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, cedula, email, password, rol) VALUES (?, ?, ?, ?, "admin")');
        $stmt->execute([$nombre, $cedula, $email, $hashed_password]);
        $success = "¡Nueva cuenta de administrador creada con éxito!";
    } catch (Exception $e) {
        $error = "Error al crear administrador: " . $e->getMessage();
    }
}

$users = $pdo->query('SELECT id, nombre, email, rol FROM usuarios ORDER BY nombre ASC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Usuarios</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>    
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    <main class="container">
        <h2>Gestionar Usuarios</h2>

        <!-- Formulario para crear Admins -->
        <div class="form-wrapper" style="max-width: 600px; margin-bottom: 40px;">
            <h3>Crear Nueva Cuenta de Administrador</h3>
            <?php if ($error): ?><p style="color:red;"><?php echo $error; ?></p><?php endif; ?>
            <?php if ($success): ?><p style="color:green;"><?php echo $success; ?></p><?php endif; ?>
            <form action="manage_users.php" method="post" style="text-align: left;">
                <input type="hidden" name="create_admin" value="1">
                <div class="form-group">
                    <label>Nombre Completo:</label>
                    <input type="text" name="nombre" required>
                </div>
                <div class="form-group">
                    <label>Cédula:</label>
                    <input type="text" name="cedula" required>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Contraseña:</label>
                    <input type="password" name="password" required minlength="4">
                </div>
                <button type="submit" class="btn">Crear Administrador</button>
            </form>
        </div>

        <h3>Lista de Todos los Usuarios</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['rol']); ?></td>
                    <td class="actions-cell" style="display: flex; gap: 5px; flex-wrap: wrap;">
                        <a href="user_form.php?edit=<?php echo $user['id']; ?>" class="btn" style="background-color: var(--accent-color); text-decoration:none;">Editar</a>
                        <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                            <a href="#" class="btn open-general-chat-btn" data-user-id="<?php echo $user['id']; ?>" data-user-name="<?php echo htmlspecialchars($user['nombre']); ?>" style="text-decoration:none;">Chatear</a>
                        <?php endif; ?>
                        <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                            <a href="manage_users.php?delete=<?php echo $user['id']; ?>" class="btn" style="background-color: var(--danger-color); text-decoration:none;" onclick="return confirm('¿Estás seguro de que deseas eliminar a este usuario?')">Eliminar</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const currentUserId = <?php echo $_SESSION['user_id']; ?>;

        document.querySelectorAll('.open-general-chat-btn').forEach(button => {
            button.addEventListener('click', async (e) => {
                e.preventDefault();
                const userId = button.dataset.userId;
                const userName = button.dataset.userName;
                
                // No abrir chat con uno mismo
                if (userId == currentUserId) {
                    alert("No puedes chatear contigo mismo.");
                    return;
                }

                // Llamar a la API para obtener o crear el chat general
                try {
                    const response = await fetch(`/Proyecto 5to semestre/api/chat_api.php?action=get_general_chat&user_id=${userId}`);
                    const data = await response.json();
                    if (data.pedido_id) {
                        window.openIndividualChat(data.pedido_id, `Chat con ${userName}`);
                    } else {
                        alert('Error al iniciar el chat: ' + (data.error || 'Error desconocido'));
                    }
                } catch (error) {
                    console.error('Error al iniciar chat:', error);
                    alert('No se pudo iniciar el chat.');
                }
            });
        });
    });
    </script>
</body>
</html>