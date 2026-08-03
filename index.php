<?php 
require_once 'conexion.php';
require_once 'Mascota.php';

$mascotaObj = new Mascota($pdo);

include_once 'header.php';
include_once 'sidebar.php';
?>

<div class="main-content">
    <header class="w3-container w3-white w3-card w3-round w3-margin-bottom w3-padding-16">
        <div class="w3-row">
            <div class="w3-col m8">
                <h2 class="w3-text-blue-grey" style="margin:0; font-weight:600;">
                    <i class="fa-solid fa-gauge-high w3-text-blue"></i> Sistema Veterinario de Control Interno
                </h2>
                <p class="w3-text-gray w3-small" style="margin:4px 0 0 0;">Panel interactivo modular con PHP y W3.CSS.</p>
            </div>
            <div class="w3-col m4 w3-right-align w3-hide-small">
                <span class="w3-tag w3-round w3-blue w3-padding">
                    <i class="fa-solid fa-code w3-margin-right"></i> Dev: Anderson Giron
                </span>
            </div>
        </div>
    </header>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="w3-panel w3-green w3-display-container w3-round w3-animate-opacity">
            <span onclick="this.parentElement.style.display='none'" class="w3-button w3-large w3-display-topright">&times;</span>
            <p><i class="fa-solid fa-circle-check w3-margin-right"></i> ¡Mascota registrada correctamente en la base de datos!</p>
        </div>
    <?php endif; ?>

    <?php include_once 'registro_pacientes.php'; ?>
    <?php include_once 'lista_mascotas.php'; ?>

    <footer class="w3-container w3-center w3-text-gray w3-margin-top w3-padding-24 w3-small">
        <hr style="border-top: 1px solid #cbd5e1;">
        <p>&copy; 2026 Clínica Veterinaria VetCare Pro | Sistema desarrollado por <b>Anderson Joseph Giron Bonilla</b></p>
    </footer>
</div>

<script src="main.js"></script>
</body>
</html>