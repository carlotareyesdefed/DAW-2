<?php
declare(strict_types=1);
require_once __DIR__ . '/preguntas.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

session_start();

if (!isset($_SESSION['cuestionario'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SESSION['cuestionario']['pregunta'] < count($preguntas)) {

    $indice = $_SESSION['cuestionario']['pregunta'];
    $pregunta = $preguntas[$indice];

    $opcion = $_POST['opcion'] ?? '';

    if (is_string($opcion) && in_array($opcion, $pregunta['opciones'], true)) {

        if ($opcion === $pregunta['correcta']) {
            $_SESSION['cuestionario']['aciertos']++;
        }

        $_SESSION['cuestionario']['pregunta']++;

        header('Location: index.php');
        exit;

    } else {
        $error = 'No se ha mandado ninguna opción o no existe entre las posibles respuestas.';
    }

} else {
    header('Location: index.php');
    exit;
}