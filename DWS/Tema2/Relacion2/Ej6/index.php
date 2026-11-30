<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/TallerRepositorio.php';
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$error = '';
$talleres = [];
$inscripciones = [];

try {
    $repo = new TallerRepositorio(conectar());

    try {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $accion = (string) ($_POST['accion'] ?? '');
            $id = filter_var(
                $_POST['id'] ?? null,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if ($id === false) {
                throw new InvalidArgumentException('Id no válido.');
            }

            if ($accion === 'inscribir') {
                $repo->inscribir($id, (string) ($_POST['nombre'] ?? ''), (string) ($_POST['email'] ?? ''));

            } elseif ($accion === 'cancelar') {
                if ($repo->cancelar($id) === false) {
                    throw new InvalidArgumentException(
                        'La inscripción no existe.'
                    );
                }

            } else {
                throw new InvalidArgumentException('Acción no válida.');
            }

            header('Location: index.php');
            exit;
        }

    } catch (InvalidArgumentException $errorValidacion) {
        http_response_code(400);
        $error = $errorValidacion->getMessage();
    }

    $talleres = $repo->listarTalleres();
    $inscripciones = $repo->listarInscripciones();

} catch (PDOException $errorBD) {
    http_response_code(500);
    $error = 'No se pudo completar la operación.';
}

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Talleres</title>
</head>

<body>
    <?php if ($error !== ''): ?>
        <p><?= e($error) ?></p>
    <?php endif; ?>

    <h1>Talleres</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Taller</th>
                <th>Plazas</th>
                <th>Inscripciones confirmadas</th>
                <th>Inscripciones en espera</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($talleres as $taller): ?>
                <tr>
                    <td>
                        <?= e($taller['titulo']) ?>
                    </td>
                    <td>
                        <?= (int) $taller['plazas'] ?>
                    </td>
                    <td>
                        <?= (int) $taller['confirmadas'] ?>
                    </td>
                    <td>
                        <?= (int) $taller['espera'] ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br>
    <h2>Inscríbete a un taller</h2>
    <form action="index.php" method="post" style="display:inline">
        <input type="hidden" name="accion" value="inscribir">
        <input name="nombre" placeholder="Introduce tu nombre" required>
        <input type="email" name="email" placeholder="Introduce tu email" required>
        <label for="taller">Taller:</label>
        <select id="taller" name="id" required>
            <option value="" disabled selected>Elige una opción</option>
            <?php foreach ($talleres as $taller): ?>
                <option value="<?= $taller['id'] ?>"><?= e($taller['titulo']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Incribirse</button>
    </form>
    <br>

    <h2>Plazas</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Taller</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($inscripciones as $inscripcion): ?>
                <tr>
                    <td><?= e($inscripcion['titulo']) ?></td>
                    <td><?= e($inscripcion['nombre']) ?></td>
                    <td><?= e($inscripcion['email']) ?></td>
                    <td><?= e(ucfirst($inscripcion['estado'])) ?></td>
                    <td>
                        <form action="index.php" method="post">
                            <input type="hidden" name="accion" value="cancelar">
                            <input type="hidden" name="id" value="<?= (int) $inscripcion['id'] ?>">
                            <button type="submit">Cancelar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>