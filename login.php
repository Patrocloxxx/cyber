<?php
// La página de inicio de sesión ahora es index.php.
// Redirigimos cualquier acceso a login.php hacia allá.
header('Location: index.php');
exit;