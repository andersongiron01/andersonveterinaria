<?php
if (!isset($mascotaObj)) {
    require_once 'Mascota.php';
    $mascotaObj = new Mascota($pdo);
}

$por_pagina = 5;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_actual < 1) $pagina_actual = 1;

$total_registros = $mascotaObj->contarTotal();
$total_paginas = ceil($total_registros / $por_pagina);
if ($total_paginas < 1) $total_paginas = 1;

if ($pagina_actual > $total_paginas) {
    $pagina_actual = $total_paginas;
}

$offset = ($pagina_actual - 1) * $por_pagina;
$listaMascotas = $mascotaObj->obtenerPaginadas($por_pagina, $offset);
?>

<div class="w3-card w3-white w3-round w3-padding-24">
    
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="w3-panel w3-red w3-display-container w3-round w3-padding">
            <span onclick="this.parentElement.style.display='none'" class="w3-button w3-transparent w3-display-topright">&times;</span>
            <i class="fa-solid fa-trash w3-margin-right"></i> Mascota eliminada correctamente.
        </div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
        <div class="w3-panel w3-green w3-display-container w3-round w3-padding">
            <span onclick="this.parentElement.style.display='none'" class="w3-button w3-transparent w3-display-topright">&times;</span>
            <i class="fa-solid fa-check w3-margin-right"></i> Mascota actualizada correctamente.
        </div>
    <?php endif; ?>

    <div class="w3-row w3-margin-bottom" style="display: flex; align-items: center; justify-content: space-between;">
        <div>
            <h3 class="w3-text-blue-grey" style="margin:0; font-weight: 600;">
                <i class="fa-solid fa-list w3-margin-right"></i> Lista de Mascotas Registradas
            </h3>
        </div>
        <div>
            <button onclick="mostrarModulo('sec-registro-pacientes', this)" class="w3-button w3-blue w3-round">
                <i class="fa-solid fa-plus w3-margin-right"></i> Nueva Mascota
            </button>
        </div>
    </div>
    
    <div class="w3-responsive">
        <table class="w3-table-all w3-hoverable w3-card">
            <thead>
                <tr class="w3-blue-grey">
                    <th>ID</th>
                    <th>Nombre Mascota</th>
                    <th>Especie</th>
                    <th>Raza</th>
                    <th>Peso (kg)</th>
                    <th>Propietario</th>
                    <th>DNI Propietario</th>
                    <th>Observaciones</th>
                    <th class="w3-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($listaMascotas)): ?>
                    <tr><td colspan="9" class="w3-center w3-padding-16">No hay mascotas registradas.</td></tr>
                <?php else: ?>
                    <?php foreach ($listaMascotas as $m): ?>
                        <tr>
                            <td><b>#<?= htmlspecialchars($m['id']) ?></b></td>
                            <td><b><?= htmlspecialchars($m['nombre']) ?></b></td>
                            <td><?= htmlspecialchars($m['especie']) ?></td>
                            <td><?= htmlspecialchars($m['raza']) ?></td>
                            <td><?= htmlspecialchars($m['peso']) ?> kg</td>
                            <td><?= htmlspecialchars($m['propietario'] ?: 'Sin Asignar') ?></td>
                            <td><?= htmlspecialchars($m['dni_propietario']) ?></td>
                            <td><?= htmlspecialchars($m['observaciones'] ?: 'Ninguna') ?></td>
                            <td class="w3-center">
                                <button onclick="abrirModalEditar(<?= htmlspecialchars(json_encode($m)) ?>)" 
                                        class="w3-button w3-blue w3-tiny w3-round" title="Editar">
                                    <i class="fa-solid fa-pen-to-square"></i> Editar
                                </button>
                                <a href="procesar_acciones.php?accion=eliminar&id=<?= $m['id'] ?>&pagina=<?= $pagina_actual ?>" 
                                   onclick="return confirm('¿Está seguro de eliminar esta mascota?');" 
                                   class="w3-button w3-red w3-tiny w3-round" title="Eliminar">
                                    <i class="fa-solid fa-trash"></i> Borrar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="w3-center w3-margin-top w3-padding-16">
        <div class="w3-bar w3-border w3-round">
            <?php if ($pagina_actual > 1): ?>
                <a href="index.php?pagina=<?= $pagina_actual - 1 ?>&sec=lista_mascotas" class="w3-button w3-hover-blue">&laquo; Anterior</a>
            <?php else: ?>
                <button class="w3-button w3-disabled" disabled>&laquo; Anterior</button>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                <a href="index.php?pagina=<?= $i ?>&sec=lista_mascotas" 
                   class="w3-button <?= ($i == $pagina_actual) ? 'w3-blue' : 'w3-hover-blue' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if ($pagina_actual < $total_paginas): ?>
                <a href="index.php?pagina=<?= $pagina_actual + 1 ?>&sec=lista_mascotas" class="w3-button w3-hover-blue">Siguiente &raquo;</a>
            <?php else: ?>
                <button class="w3-button w3-disabled" disabled>Siguiente &raquo;</button>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="modalEditar" class="w3-modal">
    <div class="w3-modal-content w3-card-4 w3-animate-zoom w3-round" style="max-width:500px;">
        <header class="w3-container w3-blue-grey w3-round-top">
            <span onclick="cerrarModalEditar()" class="w3-button w3-display-topright">&times;</span>
            <h4><i class="fa-solid fa-pen-to-square"></i> Editar Mascota</h4>
        </header>
        <form action="procesar_acciones.php" method="POST" class="w3-container w3-padding-16">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" id="edit_id">
            <input type="hidden" name="pagina" value="<?= $pagina_actual ?>">

            <label><b>Nombre:</b></label>
            <input type="text" name="nombre" id="edit_nombre" class="w3-input w3-border w3-round w3-margin-bottom" required>

            <label><b>Especie:</b></label>
            <input type="text" name="especie" id="edit_especie" class="w3-input w3-border w3-round w3-margin-bottom" required>

            <label><b>Raza:</b></label>
            <input type="text" name="raza" id="edit_raza" class="w3-input w3-border w3-round w3-margin-bottom">

            <label><b>Peso (kg):</b></label>
            <input type="number" step="0.01" name="peso" id="edit_peso" class="w3-input w3-border w3-round w3-margin-bottom">

            <label><b>DNI Propietario:</b></label>
            <input type="text" name="dni_propietario" id="edit_dni" class="w3-input w3-border w3-round w3-margin-bottom" required>

            <label><b>Observaciones:</b></label>
            <textarea name="observaciones" id="edit_observaciones" class="w3-input w3-border w3-round w3-margin-bottom"></textarea>

            <div class="w3-right-align">
                <button type="button" onclick="cerrarModalEditar()" class="w3-button w3-grey w3-round">Cancelar</button>
                <button type="submit" class="w3-button w3-blue w3-round">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalEditar(mascota) {
    document.getElementById('edit_id').value = mascota.id;
    document.getElementById('edit_nombre').value = mascota.nombre;
    document.getElementById('edit_especie').value = mascota.especie;
    document.getElementById('edit_raza').value = mascota.raza;
    document.getElementById('edit_peso').value = mascota.peso;
    document.getElementById('edit_dni').value = mascota.dni_propietario;
    document.getElementById('edit_observaciones').value = mascota.observaciones;
    document.getElementById('modalEditar').style.display = 'block';
}

function cerrarModalEditar() {
    document.getElementById('modalEditar').style.display = 'none';
}
</script>