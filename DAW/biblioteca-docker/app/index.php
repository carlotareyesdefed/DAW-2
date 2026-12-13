<?php
require_once __DIR__ . '/config.php';
$sql = 'SELECT titulo, autor, disponible FROM libro';
if (isset($_GET['disponibles'])) {
    $sql .= ' WHERE disponible = 1';
}
$sql .= ' ORDER BY titulo';
$libros = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Biblioteca</title>
</head>

<body>
    <h1>Biblioteca del centro</h1>
    <p><a href="index.php">Todos</a> | <a href="?disponibles=1">Disponibles</a></p>
    <table border="1">
        <tr>
            <th>Título</th>
            <th>Autor</th>
            <th>Disponible</th>
        </tr>
        <?php foreach ($libros as $libro): ?>
            <tr>
                <td><?= htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($libro['autor'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= $libro['disponible'] ? 'Sí' : 'No' ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>