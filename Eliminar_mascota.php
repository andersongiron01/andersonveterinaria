<?php
require_once 'conexion.php';
require_once 'Mascota.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];
    $mascota = new Mascota($pdo);
    $resultado = $mascota->eliminar($id);

    if ($resultado) {
        header("Location: index.php?status=deleted");
    } else {
        header("Location: index.php?status=error");
    }
    exit;
} else {
    header("Location: index.php");
    exit;
}