<?php
require_once 'conexion.php';
require_once 'Mascota.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre          = trim($_POST['nombre'] ?? '');
    $especie         = trim($_POST['especie'] ?? '');
    $raza            = trim($_POST['raza'] ?? '');
    $peso            = trim($_POST['peso'] ?? 0);
    $dni_propietario = trim($_POST['dni_propietario'] ?? '');
    $observaciones   = trim($_POST['observaciones'] ?? '');

    if (!empty($nombre) && !empty($especie) && !empty($dni_propietario)) {
        $mascota = new Mascota($pdo);
        $exito = $mascota->registrar($nombre, $especie, $raza, $peso, $dni_propietario, $observaciones);

        if ($exito) {
            // Redirige directamente a la lista de mascotas
            header('Location: index.php?status=success&sec=lista_mascotas');
            exit;
        }
    }
}

header('Location: index.php?status=error');
exit;
?>