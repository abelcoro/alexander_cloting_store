/* Construye el navbar y el sidebar de AdminLTE según el rol, y arranca la página. */

function renderLayout(user, seccion) {
    const esAdmin = Number(user.id_rol) === 1;

    // ---- Navbar ----
    const nav = document.getElementById('navbar');
    if (nav) {
        nav.className = 'main-header navbar navbar-expand navbar-white navbar-light bg-white';
        nav.innerHTML = `
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><span class="nav-link">Hola, <strong>${esc(user.nombre)}</strong></span></li>
                <li class="nav-item"><a class="nav-link text-danger" href="#" onclick="cerrarSesion();return false;">
                    <i class="fas fa-sign-out-alt"></i> Salir</a></li>
            </ul>`;
    }

    // ---- Menú según rol ----
    const item = (mod, icon, texto) => `
        <li class="nav-item">
            <a href="../${mod}" class="nav-link ${seccion === mod.split('/')[0] ? 'active' : ''}">
                <i class="nav-icon fas ${icon}"></i><p>${texto}</p>
            </a>
        </li>`;

    let menu = '';
    if (esAdmin) {
        menu += item('home/dashboard.html', 'fa-tachometer-alt', 'Inicio');
        menu += item('producto/lista.html', 'fa-box', 'Productos');
        menu += item('categoria/lista.html', 'fa-tags', 'Categorías');
        menu += item('usuario/lista.html', 'fa-users', 'Usuarios');
        menu += item('venta/lista.html', 'fa-cash-register', 'Ventas');
        menu += item('reserva/lista.html', 'fa-calendar-check', 'Reservas');
    } else {
        menu += item('home/dashboard.html', 'fa-tachometer-alt', 'Inicio');
        menu += item('venta/nueva.html', 'fa-plus-circle', 'Nueva Venta');
        menu += item('venta/lista.html', 'fa-cash-register', 'Mis Ventas');
        menu += item('reserva/lista.html', 'fa-calendar-check', 'Reservas');
    }

    const aside = document.getElementById('sidebar');
    if (aside) {
        aside.className = 'main-sidebar sidebar-dark-primary elevation-4';
        aside.innerHTML = `
            <a href="../home/dashboard.html" class="brand-link text-center d-flex align-items-center">
                <i class="fas fa-tshirt mr-2" style="color:#c0392b;font-size:1.3rem;"></i>
                <span class="brand-text">Alexander Clothing</span>
            </a>
            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        ${menu}
                    </ul>
                </nav>
            </div>`;
    }
}

/* Punto de arranque de cada página protegida. */
async function iniciarPagina(seccion, callback) {
    const user = await guardSesion();
    if (!user) return;                 // guardSesion ya redirige al login
    window.USUARIO = user;
    renderLayout(user, seccion);
    if (typeof callback === 'function') callback(user);
}
