/* Rutas base de la tienda. Detecta la carpeta /web/ y la raíz del proyecto. */
(function () {
    const path = window.location.pathname;
    const i = path.indexOf('/web/');
    const webRoot  = i !== -1 ? path.substring(0, i + 5) : '/';      // .../web/
    const projRoot = i !== -1 ? path.substring(0, i + 1) : '/';      // .../ (raíz del proyecto)

    window.WEB_ROOT = webRoot;
    window.API_BASE = webRoot + 'backend/index.php';
    // Las imágenes de productos se suben desde el panel:
    window.UPLOADS  = projRoot + 'panel/backend/uploads/productos/';
})();
