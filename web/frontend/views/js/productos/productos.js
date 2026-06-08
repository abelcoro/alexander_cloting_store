renderNav('productos');

(async function () {
    try {
        const cats = await apiGet('/productos/categorias');
        const cont = document.getElementById('categorias');
        cont.innerHTML =
            `<span class="cat-pill active" onclick="seleccionar(this, '')">Todas</span>` +
            cats.map(c =>
                `<span class="cat-pill" onclick="seleccionar(this, ${c.id_categoria})">${esc(c.nombre)}</span>`
            ).join('');
    } catch (e) {}
    cargar('');
})();

function seleccionar(el, cat) {
    document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
    el.classList.add('active');
    cargar(cat);
}

async function cargar(cat) {
    const grilla = document.getElementById('grilla');
    grilla.innerHTML = '<div class="col-12 text-muted py-3">Cargando productos...</div>';
    try {
        const ruta = cat ? '/productos?categoria=' + cat : '/productos';
        const productos = await apiGet(ruta);
        if (!productos.length) {
            grilla.innerHTML = '<p class="text-muted col-12">No hay productos en esta categoría.</p>';
            return;
        }
        grilla.innerHTML = productos.map(tarjeta).join('');
    } catch (e) {
        grilla.innerHTML = '<div class="alert alert-danger col-12">Error al cargar productos.</div>';
    }
}

function tarjeta(p) {
    const img = p.imagen ? `${UPLOADS}${esc(p.imagen)}` : 'https://placehold.co/300x220/f3f4f6/aaa?text=Sin+imagen';
    const prod = JSON.stringify({ id_producto: p.id_producto, nombre: p.nombre, precio: p.precio, imagen: p.imagen });
    return `
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card card-producto">
                <img src="${img}" class="card-img-top" alt="${esc(p.nombre)}"
                     onerror="this.src='https://placehold.co/300x220/f3f4f6/aaa?text=Sin+imagen'">
                <div class="card-body">
                    <h6 class="card-title">${esc(p.nombre)}</h6>
                    <p class="meta">${[p.talla, p.color].filter(Boolean).map(esc).join(' · ')}</p>
                    <p class="precio">Bs. ${Number(p.precio).toFixed(2)}</p>
                    <button class="btn btn-agregar"
                        onclick='agregarAlCarrito(${prod}); Swal.fire({icon:"success",title:"¡Agregado!",timer:900,showConfirmButton:false,position:"top-end",toast:true});'>
                        Agregar al carrito
                    </button>
                </div>
            </div>
        </div>`;
}
