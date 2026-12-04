<?php

declare(strict_types=1);
session_start();
if (!isset($_SESSION['acceso_rpg'])) {
  header('Location: login.php');
  exit;
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/MisionRepositorio.php';

$dificultades = ['facil', 'media', 'dificil'];
$error = '';
$filtro = 'todas';
$misiones = [];
$pendientes = 0;

function e(string $valor): string
{
  return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Recuperar y validar la cookie.
$preferencia = $_COOKIE['rpg_dificultad'] ?? 'todas';

if (in_array($preferencia, $dificultades, true)) {
  $filtro = $preferencia;
}

try {
  $repo = new MisionRepositorio(conectar());

  // preferencia (dificultad); validar las tres acciones.
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
      $accion = (string) ($_POST['accion'] ?? '');

      if ($accion === 'guardar') {

        // Recoger los datos.
        $titulo = $_POST['titulo'] ?? '';
        $nivel = $_POST['nivel'] ?? '';
        $recompensa = $_POST['recompensa'] ?? '';

        // Validar los tipos.
        if (!is_string($titulo) || !is_string($nivel) || !is_string($recompensa)) {
          throw new InvalidArgumentException('Comprueba los datos de la misión.');
        }

        $titulo = trim($titulo);

        // Validar recompensa.
        $recompensa = filter_var(
          $recompensa,
          FILTER_VALIDATE_INT,
          ['options' => ['min_range' => 0, 'max_range' => 5000]]
        );

        // Validar los campos.
        if (
          mb_strlen($titulo) < 4 ||
          mb_strlen($titulo) > 60 ||
          !in_array($nivel, $dificultades, true) ||
          $recompensa === false
        ) {
          throw new InvalidArgumentException('Comprueba los datos de la misión.');
        }

        // Insertar misión.
        $repo->guardar($titulo, $nivel, $recompensa);

      } elseif ($accion === 'completar') {

        // Validar id.
        $id = filter_var(
          $_POST['id'] ?? '',
          FILTER_VALIDATE_INT,
          ['options' => ['min_range' => 1]]
        );

        if ($id === false) {
          throw new InvalidArgumentException('La misión indicada no es válida.');
        }

        $repo->completar($id);

      } elseif ($accion === 'preferencia') {

        $preferencia = $_POST['dificultad'] ?? '';

        // Validar el filtro.
        if ($preferencia !== 'todas' && !in_array($preferencia, $dificultades, true)) {
          throw new InvalidArgumentException('Dificultad no válida.');
        }

        if ($preferencia === 'todas') {
          // Eliminar cookie.
          setcookie('rpg_dificultad', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
          ]);

        } else {
          // Guardar cookie durante 7 días.
          setcookie('rpg_dificultad', $preferencia, [
            'expires' => time() + 7 * 24 * 60 * 60,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
          ]);
        }

      } else {
        throw new InvalidArgumentException('Operación desconocida.');
      }

      // Redirigir si la operación ha sido correcta.
      header('Location: index.php');
      exit;

    } catch (InvalidArgumentException $e) {
      $error = $e->getMessage();
    }
  }

  $misiones = $repo->listar($filtro === 'todas' ? null : $filtro);
  $pendientes = $repo->contarPendientes();

} catch (PDOException $e) {
  error_log($e->getMessage());
  $error = 'No se pudo realizar la operación en la base de datos.';
}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Misiones RPG</title>
  <style>
    body {
      max-width: 940px;
      margin: 2rem auto;
      padding: 0 1rem;
      color: #182641;
      font: 16px/1.5 system-ui, sans-serif;
    }

    h1 {
      color: #243f80;
    }

    form {
      padding: 1rem;
      border: 1px solid #c7d3e9;
      border-radius: 7px;
      margin: 1rem 0;
    }

    label {
      display: inline-block;
      margin: .3rem .5rem .3rem 0;
    }

    input,
    select,
    button {
      padding: .35rem;
      margin: .2rem;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      margin-top: 1rem;
    }

    th,
    td {
      padding: .55rem;
      border: 1px solid #d7e0ef;
      text-align: left;
    }

    th {
      background: #edf1fb;
    }

    .error {
      color: #a31428;
      font-weight: 600;
    }

    .ok {
      color: #196a38;
    }

    .inline {
      display: inline;
      padding: 0;
      border: 0;
      margin: 0;
    }
  </style>
</head>

<body>
  <h1>Misiones RPG</h1>
  <p>Hola,
    <?= htmlspecialchars((string) ($_SESSION['acceso_rpg']['nombre'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>.
  </p>
  <form action="logout.php" method="post"><button type="submit">Cerrar sesión</button></form>
  <?php if ($error !== ''): ?>
    <p class="error"><?= e($error) ?></p><?php endif; ?>
  <p><strong>Misiones pendientes (total): <?= $pendientes ?></strong></p>
  <h2>Crear misión</h2>
  <form method="post">
    <input type="hidden" name="accion" value="guardar">
    <label>Título <input name="titulo" maxlength="60" required></label>
    <label>Dificultad <select name="nivel">
        <?php foreach ($dificultades as $nivel): ?>
          <option value="<?= e($nivel) ?>"><?= e(ucfirst($nivel)) ?></option>
        <?php endforeach; ?>
      </select></label>
    <label>Recompensa <input name="recompensa" type="number" min="0" max="5000" required></label>
    <button type="submit">Crear</button>
  </form>
  <h2>Consultar misiones</h2>
  <form method="post">
    <input type="hidden" name="accion" value="preferencia">
    <label>Dificultad <select name="dificultad">
        <option value="todas" <?= $filtro === 'todas' ? 'selected' : '' ?>>Todas</option>
        <?php foreach ($dificultades as $nivel): ?>
          <option value="<?= e($nivel) ?>" <?= $filtro === $nivel ? 'selected' : '' ?>><?= e(ucfirst($nivel)) ?></option>
        <?php endforeach; ?>
      </select></label>
    <button type="submit">Guardar preferencia</button>
  </form>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Dificultad</th>
        <th>Monedas</th>
        <th>Estado</th>
        <th>Acción</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($misiones as $mision): ?>
        <tr>
          <td><?= (int) $mision['id'] ?></td>
          <td><?= e((string) $mision['titulo']) ?></td>
          <td><?= e((string) $mision['dificultad']) ?></td>
          <td><?= (int) $mision['recompensa'] ?></td>
          <td><?= (int) $mision['completada'] === 1 ? 'Completada' : 'Pendiente' ?></td>
          <td><?php if ((int) $mision['completada'] === 0): ?>
              <form class="inline" method="post">
                <input type="hidden" name="accion" value="completar">
                <button type="submit" name="id" value="<?= (int) $mision['id'] ?>">Completar</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if (!$misiones): ?>
    <p>No hay misiones para mostrar.</p><?php endif; ?>
</body>

</html>