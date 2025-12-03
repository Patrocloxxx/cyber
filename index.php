<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$is_logged_in = is_logged_in();
$unread_count = $is_logged_in ? get_unread_message_count($pdo) : 0;

$error = '';
$role_selected = isset($_GET['role']) && in_array($_GET['role'], ['user', 'admin']);

if (!$is_logged_in && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $intended_role = $_POST['role'] ?? 'user';

    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC); 

    if ($user && password_verify($password, $user['password'])) {
        if (empty($user['rol']) && $intended_role === 'user') {
            $update_stmt = $pdo->prepare("UPDATE usuarios SET rol = 'user' WHERE id = ?");
            $update_stmt->execute([$user['id']]);
            $user['rol'] = 'user';
        }

        if ($user['rol'] === $intended_role) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre']; 
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['rol'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'No tienes permiso para acceder con este rol.';
            $role_selected = true; 
        }
    } else {
        $error = 'Email o contraseña incorrectos.';
        $role_selected = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido a Inversiones Emily</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>"> 
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    
    <?php if ($is_logged_in): ?>
        <main class="container">
            <section id="about-us" style="padding-top: 2rem; padding-bottom: 2rem;">
                <h1 class="company-title">Bienvenido a Inversiones Emily y Hermanos C.A.</h1>
                <h2 class="section-subtitle">Tu Centro de Soluciones Integrales</h2>
                <p style="text-align: center; font-size: 1.2rem; max-width: 900px; margin: 0 auto 3rem auto; line-height: 1.8;">
                    ¡Hola, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! Nos alegra tenerte aquí. En Inversiones Emily, nos dedicamos a hacer tu vida más fácil. Sabemos que tu tiempo es valioso, por lo que hemos centralizado una amplia gama de servicios para que puedas resolver todo en un solo lugar. Desde la gestión de trámites gubernamentales complejos hasta servicios de copiado, impresión y plastificado de alta calidad.
                    <br><br>
                    Si buscas un acabado impecable para tu título, nuestro servicio de fondos negros garantiza una presentación profesional. Explora todos nuestros <a href="products.php">servicios</a> y descubre cómo podemos ayudarte a simplificar tus tareas con eficiencia y la atención personalizada que mereces.
                </p>
                
                <h3>Nuestra Ubicación</h3>
                <p>
                    Encuéntranos en la siguiente dirección:
                    <br>
                    <strong>Calle Flor de la Guajira, parroquia José Cenobio Urribarri, sector Punta Iguana Sur, del municipio Santa Rita, estado Zulia.</strong>
                </p>
                <p><strong>Puntos de referencia:</strong> Limita al norte con la carretera Falcón-Zulia, al sur con Moto repuestos KASHI, y al este con la Iglesia Reino de Dios.</p>
            </section>
        </main>
    <?php else: ?>
        <main class="container" style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
            <?php if (!$role_selected): ?>
                <div class="form-wrapper">
                    <h2>¿Cómo deseas ingresar?</h2>
                    <p style="margin-bottom: 2rem; color: #666;">Selecciona tu tipo de cuenta para continuar.</p>
                    <div style="display: flex; flex-direction: column; gap: 15px; margin-top: 20px;">
                        <a href="index.php?role=user" class="btn" style="text-decoration: none; min-width: 200px;">Soy Usuario</a>
                        <a href="index.php?role=admin" class="btn" style="text-decoration: none; min-width: 200px;">Soy Administrador</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="form-wrapper">
                    <h2>Iniciar Sesión</h2>
                    <?php if ($error): ?><p style="color: var(--danger-color); margin-bottom: 1rem;"><?php echo $error; ?></p><?php endif; ?>
                    <form action="index.php?role=<?php echo $_GET['role']; ?>" method="post" style="text-align: left;">
                        <input type="hidden" name="role" value="<?php echo $_GET['role']; ?>">
                        <div class="form-group"><label>Email:</label><input type="email" name="email" required></div>
                        <div class="form-group"><label>Contraseña:</label><input type="password" name="password" required></div>
                        <button type="submit" class="btn" style="width: 100%;">Entrar</button>
                        <p style="text-align:center; margin-top:1rem;"><a href="index.php">Volver a seleccionar rol</a></p>
                        <?php if ($_GET['role'] === 'user'): ?>
                            <div style="text-align: center; margin-top: 20px; border-top: 1px solid #eee; padding-top: 20px;">
                                <p style="margin-bottom: 10px;">¿No tienes una cuenta?</p>
                                <a href="register.php" class="btn" style="background-color: #6c757d; text-decoration: none;">Crear Cuenta</a>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    <?php endif; ?>

    <?php if ($is_logged_in): ?>
        <?php require_once __DIR__ . '/includes/footer.php'; ?>
        <?php require_once __DIR__ . '/includes/chat_widget.php'; ?>
    <?php endif; ?>
</body>
</html>