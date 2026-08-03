<?php
require_once 'conexion.php';
require_once 'Mascota.php';

$mascota = new Mascota($pdo);
$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

// Eliminar Mascota
if ($accion === 'eliminar') {
    $id = (int)($_GET['id'] ?? 0);
    $pagina = (int)($_GET['pagina'] ?? 1);
    if ($id > 0) {
        $mascota->eliminar($id);
    }
    header("Location: index.php?pagina={$pagina}&sec=lista_mascotas&msg=deleted");
    exit;
}

// Editar Mascota
if ($accion === 'editar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id              = (int)($_POST['id'] ?? 0);
    $nombre          = trim($_POST['nombre'] ?? '');
    $especie         = trim($_POST['especie'] ?? '');
    $raza            = trim($_POST['raza'] ?? '');
    $peso            = trim($_POST['peso'] ?? 0);
    $dni_propietario = trim($_POST['dni_propietario'] ?? '');
    $observaciones   = trim($_POST['observaciones'] ?? '');
    $pagina          = (int)($_POST['pagina'] ?? 1);

    if ($id > 0 && !empty($nombre)) {
        $mascota->actualizar($id, $nombre, $especie, $raza, $peso, $dni_propietario, $observaciones);
    }
    header("Location: index.php?pagina={$pagina}&sec=lista_mascotas&msg=updated");
    exit;
}

header('Location: index.php?sec=lista_mascotas');
exit;
?>