// Función para desplegar/contraer submenús
function toggleSubmenu(id) {
    const submenu = document.getElementById(id);
    if (submenu) {
        submenu.classList.toggle("show");
    }
}

// Función para cambiar de vista en pantalla
function mostrarModulo(idSeccion, elementoBtn) {
    const secRegistro = document.getElementById('sec-registro-pacientes');
    const secLista = document.getElementById('sec-lista-mascotas');

    if (idSeccion === 'sec-lista-mascotas') {
        if (secRegistro) secRegistro.style.display = 'none';
        if (secLista) secLista.style.display = 'block';
    } else {
        if (secRegistro) secRegistro.style.display = 'block';
        if (secLista) secLista.style.display = 'none';
    }

    // Remueve el color azul de todos los items del menú
    const subItems = document.querySelectorAll('.submenu .w3-bar-item');
    subItems.forEach(item => {
        item.classList.remove('w3-blue');
    });

    // Pinta de azul el item activo
    if (elementoBtn) {
        elementoBtn.classList.add('w3-blue');
    }
}

// AL CARGAR LA PÁGINA: Detecta la URL y decide qué pestaña mostrar
document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    
    // Si la URL contiene 'pagina=', 'sec=lista_mascotas' o 'status=', MANTIENE la lista de mascotas visible
    if (urlParams.has('pagina') || urlParams.get('sec') === 'lista_mascotas' || urlParams.has('status')) {
        const btnLista = document.querySelector("span[onclick*='sec-lista-mascotas']");
        mostrarModulo('sec-lista-mascotas', btnLista);
    } else {
        // Solo si entras a index.php desde cero muestra el formulario de registro
        const btnRegistro = document.getElementById('default-sub') || document.querySelector("span[onclick*='sec-registro-pacientes']");
        mostrarModulo('sec-registro-pacientes', btnRegistro);
    }
});

function logoutSimulado() {
    if (confirm("¿Está seguro de que desea cerrar sesión?")) {
        window.location.href = "index.php";
    }
}