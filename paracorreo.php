<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recoger los datos del formulario
    // Se usa trim() para eliminar espacios en blanco al inicio y al final.
    $paracorreo = trim($_POST['paracorreo']);
    $titulo = trim($_POST['titulo']);
    $mensaje = trim($_POST['mensaje']);
    // Asumo que 'tucorreo' es el email del remitente que viene del formulario.
    $tucorreo = trim($_POST['tucorreo']);

    // 2. Validar y sanear los datos
    // Es una buena práctica de seguridad validar que los correos sean válidos.
    if (!filter_var($paracorreo, FILTER_VALIDATE_EMAIL)) {
        echo "La dirección de correo del destinatario no es válida.";
        exit;
    }
    if (!filter_var($tucorreo, FILTER_VALIDATE_EMAIL)) {
        echo "La dirección de correo del remitente no es válida.";
        exit;
    }

    // 3. Construir las cabeceras del correo
    $headers = "From: " . $tucorreo . "\r\n" .
               "Reply-To: " . $tucorreo . "\r\n" .
               "X-Mailer: PHP/" . phpversion();

    // 4. Enviar el correo y verificar el resultado
    if (mail($paracorreo, $titulo, $mensaje, $headers)) {
        echo "¡Correo enviado exitosamente!";
    } else {
        echo "Hubo un error al enviar el correo. Revisa la configuración de tu servidor.";
    }
} else {
    // Si alguien accede al script directamente sin enviar datos, muestra un mensaje.
    echo "Por favor, envía el formulario para poder procesar el correo.";
}

?>