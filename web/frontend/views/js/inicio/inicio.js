renderNav('inicio');

(async function () {
    const cont = document.getElementById('destacados');
    try {
        const data = await apiGet('/inicio/destacados');
        if (!data.destacados.length) { cont.innerHTML = '<p class="text-muted">Aún no hay productos destacados.</p>'; return; }
        cont.innerHTML = data.destacados.map(tarjetaProducto).join('');
    } catch (e) {
        cont.innerHTML = '<div class="alert alert-danger">No se pudieron cargar los productos.</div>';
    }
})();

function tarjetaProducto(p) {
    const img = p.imagen ? `${UPLOADS}${esc(p.imagen)}` : 'https://placehold.co/300x220/f3f4f6/aaa?text=Sin+imagen';
    const prod = JSON.stringify({ id_producto: p.id_producto, nombre: p.nombre, precio: p.precio, imagen: p.imagen });
    return `
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card card-producto">
                <img src="${img}" class="card-img-top" alt="${esc(p.nombre)}"
                     onerror="this.src='https://placehold.co/300x220/f3f4f6/aaa?text=Sin+imagen'">
                <div class="card-body">
                    <h6 class="card-title">${esc(p.nombre)}</h6>
                    <p class="meta">${esc(p.categoria_nombre || '')}</p>
                    <p class="precio">Bs. ${Number(p.precio).toFixed(2)}</p>
                    <button class="btn btn-agregar"
                        onclick='agregarAlCarrito(${prod}); Swal.fire({icon:"success",title:"¡Agregado!",timer:900,showConfirmButton:false,position:"top-end",toast:true});'>
                        Agregar al carrito
                    </button>
                </div>
            </div>
        </div>`;
}
