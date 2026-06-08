iniciarPagina('producto', cargar);

async function cargar() {
    const tabla = document.getElementById('tabla');
    tabla.innerHTML = '';
    try {
        const datos = await apiGet('/productos');
        if (!datos.length) {
            tabla.innerHTML = '<tr><td colspan="9" class="text-center text-muted py-3">No hay productos registrados.</td></tr>';
            return;
        }
        datos.forEach((p, i) => {
            const img = p.imagen
                ? `<img src="${UPLOADS}${esc(p.imagen)}" class="img-mini" onerror="this.style.display='none'">`
                : '<span class="text-muted">—</span>';
            const stock = Number(p.stock) <= 0
                ? '<span class="badge badge-danger">SIN STOCK</span>'
                : p.stock;
            tabla.innerHTML += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${img}</td>
                    <td><strong>${esc(p.nombre)}</strong></td>
                    <td>${esc(p.categoria_nombre || 'Sin categoría')}</td>
                    <td>${esc(p.talla || '-')}</td>
                    <td>${esc(p.color || '-')}</td>
                    <td>Bs. ${Number(p.precio).toFixed(2)}</td>
                    <td>${stock}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editar(${p.id_producto})"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-danger btn-sm" onclick="eliminar(${p.id_producto})"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>`;
        });
    } catch (e) {
        tabla.innerHTML = '<tr><td colspan="9" class="text-center text-danger py-3">Error al cargar.</td></tr>';
    }
}

async function cargarCategorias(seleccion) {
    const cats = await apiGet('/categorias');
    const sel = document.getElementById('id_categoria');
    cats.forEach(c => {
        const op = document.createElement('option');
        op.value = c.id_categoria;
        op.textContent = c.nombre;
        if (seleccion && Number(seleccion) === Number(c.id_categoria)) op.selected = true;
        sel.appendChild(op);
    });
}

async function abrirModal() {
    const html = await (await fetch('formulario.html')).text();
    document.getElementById('modalBody').innerHTML = html;
    $('#modal').modal('show');
}

async function nuevo() {
    document.getElementById('modalTitle').innerText = 'Nuevo producto';
    await abrirModal();
    await cargarCategorias();
}

async function editar(id) {
    document.getElementById('modalTitle').innerText = 'Editar producto';
    await abrirModal();
    const p = await apiGet('/productos/' + id);
    await cargarCategorias(p.id_categoria);
    document.getElementById('id_producto').value = p.id_producto;
    document.getElementById('nombre').value      = p.nombre || '';
    document.getElementById('descripcion').value = p.descripcion || '';
    document.getElementById('talla').value       = p.talla || '';
    document.getElementById('color').value       = p.color || '';
    document.getElementById('precio').value      = p.precio || '';
    document.getElementById('stock').value       = p.stock || '';
    if (p.imagen) {
        document.getElementById('preview').innerHTML =
            `<img src="${UPLOADS}${esc(p.imagen)}" class="img-mini" style="height:80px;width:auto;">
             <small class="d-block text-muted">Imagen actual (sube una nueva para reemplazarla)</small>`;
    }
}

async function guardar() {
    const fd = new FormData();
    const id = document.getElementById('id_producto').value;
    if (id) fd.append('id_producto', id);
    fd.append('nombre',       document.getElementById('nombre').value.trim());
    fd.append('descripcion',  document.getElementById('descripcion').value.trim());
    fd.append('talla',        document.getElementById('talla').value);
    fd.append('color',        document.getElementById('color').value.trim());
    fd.append('precio',       document.getElementById('precio').value);
    fd.append('stock',        document.getElementById('stock').value);
    fd.append('id_categoria', document.getElementById('id_categoria').value);
    const file = document.getElementById('imagen').files[0];
    if (file) fd.append('imagen', file);

    if (!fd.get('nombre') || !fd.get('id_categoria')) {
        Swal.fire({ icon: 'warning', title: 'Nombre y categoría son obligatorios' }); return;
    }

    try {
        await apiForm('/productos', fd);
        $('#modal').modal('hide');
        Swal.fire({ icon: 'success', title: 'Guardado', timer: 1200, showConfirmButton: false });
        cargar();
    } catch (e) {
        Swal.fire({ icon: 'error', title: 'Error', text: e.message });
    }
}

async function eliminar(id) {
    const r = await Swal.fire({ title: '¿Eliminar producto?', icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar' });
    if (!r.isConfirmed) return;
    try {
        await apiDelete('/productos/' + id);
        Swal.fire({ icon: 'success', title: 'Eliminado', timer: 1200, showConfirmButton: false });
        cargar();
    } catch (e) { Swal.fire({ icon: 'error', title: 'Error', text: e.message }); }
}
