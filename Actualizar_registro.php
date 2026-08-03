<?php
require_once 'conexion.php';
require_once 'Mascota.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id      = $_POST['id'] ?? '';
    $nombre  = $_POST['nombre'] ?? '';
    $especie = $_POST['especie'] ?? '';
    $raza    = $_POST['raza'] ?? '';
    $peso    = $_POST['peso'] ?? '';
    $dni     = $_POST['dni_propietario'] ?? '';
    $obs     = $_POST['observaciones'] ?? '';

    if (!is_numeric($id)) {
        header("Location: index.php?status=error");
        exit;
    }

    $mascota = new Mascota($pdo);
    $resultado = $mascota->actualizar($id, $nombre, $especie, $raza, $peso, $dni, $obs);

    if ($resultado) {
        header("Location: index.php?status=updated");
    } else {
        header("Location: index.php?status=error");
    }
    exit;
}
?>