<div id="sec-registro-pacientes" class="modulo-seccion activo w3-animate-opacity">
    <div class="w3-card w3-white w3-round-large">
        <div class="w3-container w3-blue-grey w3-padding-16" style="border-top-left-radius:8px; border-top-right-radius:8px;">
            <h3 style="margin:0; font-weight:500;">
                <i class="fa-solid fa-clipboard-list w3-margin-right"></i> Registro de Pacientes
            </h3>
        </div>
        
        <form id="patientForm" action="procesar_registro.php" method="POST" class="w3-container w3-padding-24">
            <div class="w3-row-padding" style="margin-bottom: 16px;">
                <div class="w3-third w3-margin-bottom">
                    <label class="w3-text-blue-grey"><b>Nombre de la Mascota</b></label>
                    <input class="w3-input w3-border w3-round w3-light-gray" type="text" name="nombre" id="reg_nombre" placeholder="Ej. Max" required>
                </div>
                <div class="w3-third w3-margin-bottom">
                    <label class="w3-text-blue-grey"><b>Especie</b></label>
                    <select class="w3-select w3-border w3-round w3-light-gray" name="especie" id="reg_especie" required>
                        <option value="" disabled selected>Seleccione la especie</option>
                        <option value="Canino">Canino (Perro)</option>
                        <option value="Felino">Felino (Gato)</option>
                        <option value="Ave">Ave</option>
                        <option value="Roedor">Roedor</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
                <div class="w3-third w3-margin-bottom">
                    <label class="w3-text-blue-grey"><b>Raza</b></label>
                    <input class="w3-input w3-border w3-round w3-light-gray" type="text" name="raza" id="reg_raza" placeholder="Ej. Poodle" required>
                </div>
            </div>

            <div class="w3-row-padding" style="margin-bottom: 16px;">
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-blue-grey"><b>Peso (kg)</b></label>
                    <input class="w3-input w3-border w3-round w3-light-gray" type="number" step="0.01" name="peso" id="reg_peso" placeholder="Ej. 10.50" required>
                </div>
                <div class="w3-half w3-margin-bottom">
                    <label class="w3-text-blue-grey"><b>DNI del Propietario</b></label>
                    <input class="w3-input w3-border w3-round w3-light-gray" type="text" name="dni_propietario" id="reg_dni" placeholder="Número de Documento" required>
                </div>
            </div>

            <div class="w3-row-padding" style="margin-bottom: 24px;">
                <div class="w3-col m12">
                    <label class="w3-text-blue-grey"><b>Alergias / Observaciones</b></label>
                    <textarea class="w3-input w3-border w3-round w3-light-gray" rows="4" name="observaciones" id="reg_obs" placeholder="Detalles médicos..."></textarea>
                </div>
            </div>

            <div class="w3-container w3-border-top w3-padding-16 w3-right-align">
                <button type="button" onclick="limpiarFormulario()" class="w3-button w3-red w3-round w3-margin-right">
                    <i class="fa-solid fa-trash-can w3-margin-right"></i> Limpiar
                </button>
                <button type="submit" class="w3-button w3-blue w3-round">
                    <i class="fa-solid fa-floppy-disk w3-margin-right"></i> Guardar en BD
                </button>
            </div>
        </form>
    </div>
</div>