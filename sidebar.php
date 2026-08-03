 <div class="sidebar-container w3-sidebar w3-bar-block w3-white w3-card-4" style="width:250px;">
    <div class="w3-container w3-padding-16 w3-blue w3-center w3-card">
        <div class="w3-margin-top" style="font-size: 48px;"><i class="fa-solid fa-shield-dog"></i></div>
        <h4 class="w3-bold" style="margin: 8px 0 2px 0; font-weight:700;">Anderson</h4>
        <p class="w3-small" style="margin:0; opacity: 0.85;">Panel Clínico Administrativo</p>
    </div>

    <div class="w3-padding-16">
        <button onclick="toggleSubmenu('menu-mascotas')" class="w3-button w3-block w3-left-align w3-hover-light-grey">
            <i class="fa-solid fa-dog w3-margin-right w3-text-blue"></i> <b>Mascotas</b>
            <i class="fa-solid fa-chevron-down w3-right w3-small" style="margin-top: 4px;"></i>
        </button>
        <div id="menu-mascotas" class="submenu w3-animate-left show">
            <span onclick="mostrarModulo('sec-lista-mascotas', this)" class="w3-bar-item w3-button w3-padding w3-small">
                <i class="fa-solid fa-list w3-margin-right"></i> Lista de Mascotas
            </span>
            <span onclick="mostrarModulo('sec-registro-pacientes', this)" id="default-sub" class="w3-bar-item w3-button w3-padding w3-small">
                <i class="fa-solid fa-user-plus w3-margin-right"></i> Registro de Pacientes
            </span>
        </div>

        <span onclick="logoutSimulado()" class="w3-bar-item w3-button w3-hover-red w3-margin-top">
            <i class="fa-solid fa-right-from-bracket w3-margin-right w3-text-red"></i> Cerrar Sesión
        </span>
    </div>
</div>