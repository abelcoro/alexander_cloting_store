/* Detecta automáticamente la raíz de la app (carpeta /panel/) y arma las rutas base. */
(function () {
    const path   = window.location.pathname;
    const marker = '/panel/';
    const i      = path.indexOf(marker);
    const root   = i !== -1 ? path.substring(0, i + marker.length) : '/';

    window.PANEL_ROOT = root;                        // .../panel/
    window.API_BASE   = root + 'backend/index.php';  // punto de entrada de la API
    window.UPLOADS    = root + 'backend/uploads/productos/';
})();
