<?php
declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
// Iniciar la sesión y dejar $_SESSION vacío.
session_start();
$_SESSION = [];

// Eliminar la cookie de identificación PHP 
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'] ?: 'Lax'
    ]);
}
// Ejecutar session_destroy().
session_destroy();

// Eliminar TAMBIÉN kebab_salsa y kebab_favoritos con path=/,
// caducidad pasada y los mismos parámetros usados al crearlas.
foreach (['kebab_salsa', 'kebab_favoritos'] as $nombreCookie) {
    setcookie($nombreCookie, '', [
        'expires' => time() - 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

// Redirigir a login.php y terminar.
header('Location: login.php');
exit;
