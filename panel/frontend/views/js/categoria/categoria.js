iniciarPagina('categoria', cargar);

async function cargar() {
    const tabla = document.getElementById('tabla');
    tabla.innerHTML = '';
    try {
        const datos = await apiGet('/categorias');
        if (!datos.length) {
            tabla.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-3">No hay categorías registradas.</td></tr>';
            return;
        }
        datos.forEach((c, i) => {
            tabla.innerHTML += `
                <tr>
                    <td>${i + 1}</td>
                    <td><strong>${esc(c.nombre)}</strong></td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editar(${c.id_categoria})"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-danger btn-sm" onclick="eliminar(${c.id_categoria})"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>`;
        });
    } catch (e) {
        tabla.innerHTML = '<tr><td colspan="3" class="text-center text-danger py-3">Error al cargar.</td></tr>';
    }
}

async function abrirModal() {
    const html = await (await fetch('formulario.html')).text();
    document.getElementById('modalBody').innerHTML = html;
    $('#modal').modal('show');
}

async function nuevo() {
    document.getElementById('modalTitle').innerText = 'Nueva categoría';
    await abrirModal();
}

async function editar(id) {
    document.getElementById('modalTitle').innerText = 'Editar categoría';
    await abrirModal();
    const c = await apiGet('/categorias/' + id);
    document.getElementById('id_categoria').value = c.id_categoria;
    document.getElementById('nombre').value = c.nombre;
}

async function guardar() {
    const id     = document.getElementById('id_categoria').value;
    const nombre = document.getElementById('nombre').value.trim();
    if (!nombre) { Swal.fire({ icon: 'warning', title: 'El nombre es obligatorio' }); return; }

    try {
        if (id) await apiPut('/categorias/' + id, { nombre });
        else    await apiPost('/categorias', { nombre });
        $('#modal').modal('hide');
        Swal.fire({ icon: 'success', title: 'Guardado', timer: 1200, showConfirmButton: false });
        cargar();
    } catch (e) {
        Swal.fire({ icon: 'error', title: 'Error', text: e.message });
    }
}

async function eliminar(id) {
    const r = await Swal.fire({ title: '¿Eliminar categoría?', icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar' });
    if (!r.isConfirmed) return;
    try {
        await apiDelete('/categorias/' + id);
        Swal.fire({ icon: 'success', title: 'Eliminada', timer: 1200, showConfirmButton: false });
        cargar();
    } catch (e) { Swal.fire({ icon: 'error', title: 'Error', text: e.message }); }
}
