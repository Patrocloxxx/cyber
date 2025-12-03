<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['user_id']);
}

function get_cart_count() {
    if (!empty($_SESSION['cart'])) {
        return count($_SESSION['cart']);
    }
    return 0;
}

function get_user_name() {
    return isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Invitado';
}

function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: /Proyecto 5to semestre/login.php?role=user');
        exit();
    }
}

function require_admin() {
    if (!is_admin()) {
        header('Location: /Proyecto 5to semestre/index.php');
        exit();
    }
}

function get_recent_products(PDO $pdo, int $limit = 4) {
    $stmt = $pdo->prepare("SELECT * FROM productos ORDER BY id DESC LIMIT :limit");
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_user_orders(PDO $pdo, int $user_id) {
    $stmt = $pdo->prepare("SELECT id, fecha_pedido, total, estado FROM pedidos WHERE user_id = ? ORDER BY fecha_pedido DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function cedula_exists(PDO $pdo, string $cedula): bool {
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE cedula = ?");
    $stmt->execute([$cedula]);
    return $stmt->fetch() !== false;
}

function get_unread_message_count(PDO $pdo): int {
    if (!is_logged_in()) {
        return 0;
    }

    $user_id = $_SESSION['user_id'];

    if (is_admin()) {
        $stmt = $pdo->prepare("SELECT COUNT(id) FROM chat_messages WHERE is_read = 0 AND user_id != ?");
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(cm.id) FROM chat_messages cm JOIN pedidos p ON cm.pedido_id = p.id WHERE p.user_id = ? AND cm.user_id != ? AND cm.is_read = 0");
        $stmt->execute([$user_id, $user_id]);
    }
    return (int) $stmt->fetchColumn();
}

/**
 * Valida si una fecha tiene el formato correcto (YYYY-MM-DD por defecto).
 */
function validateDate(string $date, string $format = 'Y-m-d'): bool
{
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Envía un correo electrónico con una plantilla HTML.
 *
 * @param string $to La dirección de correo del destinatario.
 * @param string $subject El asunto del correo.
 * @param string $message El contenido principal del mensaje.
 * @return bool|string True si el correo se envió, o un string con el mensaje de error en caso contrario.
 */
function send_email(string $to, string $subject, string $message) {
    // Incluir las clases de PHPMailer
    require_once __DIR__ . '/lib/src/PHPMailer.php';
    require_once __DIR__ . '/lib/src/SMTP.php';
    require_once __DIR__ . '/lib/src/Exception.php';

    // Usar las clases del namespace de PHPMailer
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // --- Configuración del Servidor SMTP (Gmail) ---
        // $mail->SMTPDebug = PHPMailer\PHPMailer\SMTP::DEBUG_SERVER; // Descomenta esta línea para ver el log completo de la conexión
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'invemilyca@gmail.com'; // Tu correo de Gmail
        $mail->Password   = 'AQUI_VA_TU_NUEVA_CONTRASENA_DE_APLICACION'; // ¡Pega aquí la contraseña de 16 dígitos!
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // --- Remitente y Destinatario ---
        $mail->setFrom('invemilyca@gmail.com', 'Inversiones Emily');
        $mail->addAddress($to);

        // --- Contenido del Correo ---
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "<html><body style='font-family: Arial, sans-serif; color: #333; line-height: 1.6;'><div style='max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'><h2 style='color: #0056b3;'>Inversiones Emily y Hermanos C.A.</h2><p>{$message}</p><hr><p style='font-size: 0.9em; color: #777;'>Este es un correo electrónico automático. Por favor, no respondas a este mensaje.</p></div></body></html>";
        $mail->AltBody = strip_tags($message); // Versión en texto plano

        $mail->send();
        return true; // Éxito
    } catch (PHPMailer\PHPMailer\Exception $e) {
        // Si PHPMailer lanza una excepción, devolvemos el mensaje de error.
        return "Error al enviar el correo: {$mail->ErrorInfo}";
    }
}