<?php
require_once 'conexion.php';
require_once 'Mascota.php';
include_once 'header.php';
include_once 'sidebar.php';

$mascotaObj = new Mascota($pdo);

$datos = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $datos = $mascotaObj->obtenerPorId((int) $_GET['id']);
}

if (!$datos) {
    echo '<div class="main-content"><div class="w3-panel w3-red w3-round">Mascota no encontrada.</div>
          <a href="index.php" class="w3-button w3-blue w3-round">Volver</a></div></body></html>';
    exit;
}
?>

<div class="main-content">
    <header class="w3-container w3-white w3-card w3-round w3-margin-bottom w3-padding-16">
        <h2 class="w3-text-blue-grey" style="margin:0; font-weight:600;">
            <i class="fa-solid fa-pen-to-square w3-text-blue"></i> Editar Mascota
        </h2>
        <p class="w3-text-gray w3-small" style="margin:4px 0 0 0;">Modifica los datos del paciente y guarda los cambios.</p>
    </header>

    <div class="w3-card w3-white w3-round-large">
        <div class="w3-container w3-blue-grey w3-padding-16" style="border-top-left-radius:8px; border-top-right-radius:8px;">
            <h3 style="margin:0; font-weight:500;">
                <i class="fa-solid fa-clipboard-list w3-margin-right"></i> Datos de <?= htmlspecialchars($datos['nombre']) ?>
            </h3>
        </div>

        <form id="editForm" action="actualizar_registro.php" method="POST" class="w3-container w3-padding-24">
            <input type="hidden" name="id" value="<?= htmlspecialchars($datos['id']) ?>">

            <div class="w3-row-padding" style="margin-bottom: 16px;">
                <div class="w3-third w3-margin-bottom">
                    <label class="w3-text-blue-grey"><b>Nombre de la Mascota</b></label>
                    <input class="w3-input w3-border w3-round w3-light-gray" type="text" name="nombre" required
                           value="<?= htmlspecialchars($datos['nombre']) ?>">
                </div>
                <div class="w3-third w3-margin-bottom">
                    <label class="w3-text-blue-grey"><b>Especie</b></label>
                    <select class="w3-select w3-border w3-round w3-light-gray" name="especie" required>
                        <?php
                        $especies = ['Canino' => 'Canino (Perro)', 'Felino' => 'Felino (Gato)', 'Ave' => 'Ave', 'Roedor' => 'Roedor', 'Otro' => 'Otro'];
                        foreach ($especies as $valor => $texto):
                            $sel = ($datos['especie'] === $valor) ? 'selected' : '';
                        ?>
                            <option value="<?= $valor ?>" <?= $sel ?>><?= $texto ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="w3-third w3-margin-bottom">
                    <label class="w3-text-blue-grey"><b>Raza</b></label>
                    <input class="w3-input w3-border w3-round w3-light-gray" type="text" name="raza" required
                           value="<?= htmlspecialchars($datos['raza']) ?>">
                </div>
            </div>

            <div class="w3-row-padding" style="margin-bottom: 16px;">
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-blue-grey"><b>Peso (kg)</b></label>
                    <input class="w3-input w3-border w3-round w3-light-gray" type="number" step="0.01" name="peso" required
                           value="<?= htmlspecialchars($datos['peso']) ?>">
                </div>
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-blue-grey"><b>DNI del Propietario</b></label>
                    <input class="w3-input w3-border w3-round w3-light-gray" type="text" name="dni_propietario" required
                           value="<?= htmlspecialchars($datos['dni_propietario']) ?>">
                </div>
            </div>

            <div class="w3-row-padding" style="margin-bottom: 24px;">
                <div class="w3-col m12">
                    <label class="w3-text-blue-grey"><b>Alergias / Observaciones</b></label>
                    <textarea class="w3-input w3-border w3-round w3-light-gray" rows="4" name="observaciones"><?= htmlspecialchars($datos['observaciones']) ?></textarea>
                </div>
            </div>

            <div class="w3-container w3-border-top w3-padding-16 w3-right-align">
                <a href="index.php" class="w3-button w3-gray w3-round w3-margin-right">
                    <i class="fa-solid fa-arrow-left w3-margin-right"></i> Cancelar
                </a>
                <button type="submit" class="w3-button w3-blue w3-round">
                    <i class="fa-solid fa-floppy-disk w3-margin-right"></i> Actualizar Datos
                </button>
            </div>
        </form>
    </div>

    <footer class="w3-container w3-center w3-text-gray w3-margin-top w3-padding-24 w3-small">
        <hr style="border-top: 1px solid #cbd5e1;">
        <p>&copy; 2026 Clínica Veterinaria VetCare Pro | Sistema desarrollado por <b>Anderson Joseph Giron Bonilla</b></p>
    </footer>
</div>

<script src="main.js"></script>
</body>
</html>