<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

// Leer salsa y favoritos[] del formulario (si no hay checkbox, usar []).
$salsa = $_POST['salsa'] ?? '';
$marcados = $_POST['favoritos'] ?? [];
if (!is_string($salsa) || !in_array($salsa, $salsas, true) || !is_array($marcados)) {
    exit('Preferencias no válidas.');
}

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();

$idsValidos = [];
foreach ($productos as $p) {
    $idsValidos[] = (int) $p['id'];
}

$favoritos = [];
foreach ($marcados as $valor) {
    if (
        !is_string($valor) || !ctype_digit($valor) ||
        !in_array((int) $valor, $idsValidos, true)
    ) {
        exit('Preferencias no válidas.');
    }

    $id = (int) $valor;
    if (!in_array($id, $favoritos, true)) {
        $favoritos[] = $id;
    }
}

// Crear las cookies kebab_salsa y kebab_favoritos (esta última con
// json_encode($favoritos)) con caducidad de 7 días, path=/, httponly y samesite=Lax.
$opciones = [
    'expires' => time() + 7 * 24 * 60 * 60,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
];
setcookie('kebab_salsa', $salsa, $opciones);
setcookie('kebab_favoritos', json_encode($favoritos), $opciones);

// Redirigir a panel.php.
header('Location: panel.php');
exit;


