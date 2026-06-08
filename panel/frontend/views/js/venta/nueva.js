let carrito = [];   // [{id_producto, nombre, precio, cantidad}]

iniciarPagina('venta', async () => {
    await cargarCategorias();
    cargarProductos();
});

async function cargarCategorias() {
    const cats = await apiGet('/categorias');
    const sel = document.getElementById('filtroCategoria');
    cats.forEach(c => {
        const op = document.createElement('option');
        op.value = c.id_categoria; op.textContent = c.nombre;
        sel.appendChild(op);
    });
}

async function cargarProductos() {
    const cat = document.getElementById('filtroCategoria').value;
    const ruta = cat ? '/productos?categoria=' + cat : '/productos';
    const cuerpo = document.getElementById('catalogo');
    cuerpo.innerHTML = '';
    try {
        const productos = await apiGet(ruta);
        const disponibles = productos.filter(p => Number(p.stock) > 0);
        if (!disponibles.length) {
            cuerpo.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Sin productos con stock.</td></tr>';
            return;
        }
        disponibles.forEach(p => {
            cuerpo.innerHTML += `
                <tr>
                    <td>${esc(p.nombre)}</td>
                    <td>Bs. ${Number(p.precio).toFixed(2)}</td>
                    <td>${p.stock}</td>
                    <td><input type="number" min="1" max="${p.stock}" value="1" id="cant_${p.id_producto}" class="form-control form-control-sm" style="width:70px;"></td>
                    <td><button class="btn btn-primary btn-sm" onclick="agregar(${p.id_producto}, '${esc(p.nombre).replace(/'/g, "\\'")}', ${p.precio})"><i class="fas fa-plus"></i></button></td>
                </tr>`;
        });
    } catch (e) {
        cuerpo.innerHTML = '<tr><td colspan="5" class="text-center text-danger py-3">Error al cargar.</td></tr>';
    }
}

function agregar(id, nombre, precio) {
    const cant = parseInt(document.getElementById('cant_' + id).value) || 1;
    const existe = carrito.find(x => x.id_producto === id);
    if (existe) existe.cantidad += cant;
    else carrito.push({ id_producto: id, nombre, precio: Number(precio), cantidad: cant });
    pintarCarrito();
}

function quitar(id) {
    carrito = carrito.filter(x => x.id_producto !== id);
    pintarCarrito();
}

function pintarCarrito() {
    const cuerpo = document.getElementById('carrito');
    cuerpo.innerHTML = '';
    let total = 0;
    carrito.forEach(x => {
        const sub = x.precio * x.cantidad;
        total += sub;
        cuerpo.innerHTML += `
            <tr>
                <td>${esc(x.nombre)}</td>
                <td>${x.cantidad}</td>
                <td>Bs. ${sub.toFixed(2)}</td>
                <td><button class="btn btn-danger btn-sm" onclick="quitar(${x.id_producto})"><i class="fas fa-times"></i></button></td>
            </tr>`;
    });
    if (!carrito.length) cuerpo.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Sin productos</td></tr>';
    document.getElementById('total').textContent = 'Bs. ' + total.toFixed(2);
}

async function registrar() {
    if (!carrito.length) { Swal.fire({ icon: 'warning', title: 'Agrega al menos un producto' }); return; }
    const items = carrito.map(x => ({ id_producto: x.id_producto, cantidad: x.cantidad }));
    try {
        await apiPost('/ventas', { items });
        await Swal.fire({ icon: 'success', title: 'Venta registrada', timer: 1300, showConfirmButton: false });
        carrito = [];
        pintarCarrito();
        cargarProductos();
    } catch (e) { Swal.fire({ icon: 'error', title: 'Error', text: e.message }); }
}
