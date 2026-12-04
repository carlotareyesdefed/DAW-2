<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();
$pedidos = $repo->listarPedidos();

$preferenciaSalsa = $_COOKIE['kebab_salsa'] ?? 'Yogur';
if (!is_string($preferenciaSalsa) || !in_array($preferenciaSalsa, $salsas, true)) {
    $preferenciaSalsa = 'Yogur';
}

$cookieJson = $_COOKIE['kebab_favoritos'] ?? '[]';
$favoritos = is_string($cookieJson) ? json_decode($cookieJson, true) : [];
if (!is_array($favoritos) || !array_is_list($favoritos)) {
    $favoritos = [];
}

$idsValidos = [];
foreach ($productos as $p) {
    $idsValidos[] = (int) $p['id'];
}

foreach ($favoritos as $favorito) {
    if (!is_int($favorito) || !in_array($favorito, $idsValidos, true)) {
        $favoritos = [];
        break;
    }
}

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Panel - Tienda de kebabs</title>
</head>

<body>
    <h1>Tienda de kebabs</h1>
    <p>Hola, <?= e((string) $_SESSION['kebab_usuario']['nombre']) ?>.</p>
    <!-- Mostrar aquí la salsa habitual recuperada de la cookie. -->
    <p>Salsa elegida habitualmente: <?= e((string) $preferenciaSalsa) ?>. </p>
    <p><a href="nuevo_pedido.php">Nuevo pedido</a> | <a href="preferencias.php">Mis preferencias</a></p>
    <h2>Carta</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Favorito</th>
            </tr>
        </thead>
        <tbody>
            <!-- Crear con foreach las filas de la carta. En Favorito mostrar Sí/No. -->
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td>
                        <?= (int) $producto['id'] ?>
                    </td>
                    <td>
                        <?= e((string) $producto['nombre']) ?>
                    </td>
                    <td>
                        <?= e((string) $producto['categoria']) ?>
                    </td>
                    <td>
                        <?= number_format((float) $producto['precio'], 2, ',', '.') ?> €
                    </td>
                    <td>
                        <?= in_array((int) $producto['id'], $favoritos, true) ? 'Sí' : 'No' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <h2>Pedidos registrados</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Salsa</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pedidos as $pedido): ?>
                <tr>
                    <td>
                        <?= (int) $pedido['id'] ?>
                    </td>
                    <td>
                        <?= e((string) $pedido['cliente']) ?>
                    </td>
                    <td>
                        <?= e((string) $pedido['producto']) ?>
                    </td>
                    <td>
                        <?= (int) $pedido['cantidad'] ?>
                    </td>
                    <td>
                        <?= e((string) $pedido['salsa']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <!-- Crear formulario POST con botón Cerrar sesión (logout.php). -->
    <br>
    <form action="logout.php" method="post">
        <button type="submit">Cerrar sesión</button>
    </form>
</body>

</html>