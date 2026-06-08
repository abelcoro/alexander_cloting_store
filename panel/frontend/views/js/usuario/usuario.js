iniciarPagina('usuario', cargar);

const ROLES = { 1: ['Administrador', 'badge-danger'], 2: ['Vendedor', 'badge-success'], 3: ['Cliente', 'badge-secondary'] };

async function cargar() {
    const tabla = document.getElementById('tabla');
    tabla.innerHTML = '';
    try {
        const datos = await apiGet('/usuarios');
        if (!datos.length) {
            tabla.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">No hay usuarios.</td></tr>';
            return;
        }
        datos.forEach((u, i) => {
            const [rolNombre, badge] = ROLES[u.id_rol] || ROLES[3];
            const esVendedor = Number(u.id_rol) === 2;
            const esPropio   = Number(u.id_usuario) === Number(USUARIO.id_usuario);
            const btnEditar  = (esVendedor || esPropio)
                ? `<button class="btn btn-warning btn-sm" onclick="editar(${u.id_usuario})"><i class="fas fa-edit"></i></button>` : '';
            const btnEliminar = esVendedor
                ? `<button class="btn btn-danger btn-sm" onclick="eliminar(${u.id_usuario})"><i class="fas fa-trash"></i></button>` : '';
            tabla.innerHTML += `
                <tr>
                    <td>${i + 1}</td>
                    <td><strong>${esc(u.nombre)}</strong></td>
                    <td>${esc(u.correo)}</td>
                    <td><span class="badge ${badge}">${rolNombre}</span></td>
                    <td>${btnEditar} ${btnEliminar}</td>
                </tr>`;
        });
    } catch (e) {
        tabla.innerHTML = '<tr><td colspan="5" class="text-center text-danger py-3">Error al cargar.</td></tr>';
    }
}

async function abrirModal() {
    const html = await (await fetch('formulario.html')).text();
    document.getElementById('modalBody').innerHTML = html;
    $('#modal').modal('show');
}

async function nuevo() {
    document.getElementById('modalTitle').innerText = 'Nuevo vendedor';
    await abrirModal();
}

async function editar(id) {
    document.getElementById('modalTitle').innerText = 'Editar usuario';
    await abrirModal();
    document.getElementById('grupoPass').style.display = 'none'; // la contraseña no se edita aquí
    const u = await apiGet('/usuarios/' + id);
    document.getElementById('id_usuario').value = u.id_usuario;
    document.getElementById('nombre').value = u.nombre;
    document.getElementById('correo').value = u.correo;
}

async function guardar() {
    const id     = document.getElementById('id_usuario').value;
    const nombre = document.getElementById('nombre').value.trim();
    const correo = document.getElementById('correo').value.trim();
    if (!nombre || !correo) { Swal.fire({ icon: 'warning', title: 'Nombre y correo son obligatorios' }); return; }

    try {
        if (id) {
            await apiPut('/usuarios/' + id, { nombre, correo });
        } else {
            const contrasena = document.getElementById('contrasena').value;
            if (!contrasena) { Swal.fire({ icon: 'warning', title: 'La contraseña es obligatoria' }); return; }
            await apiPost('/usuarios', { nombre, correo, contrasena });
        }
        $('#modal').modal('hide');
        Swal.fire({ icon: 'success', title: 'Guardado', timer: 1200, showConfirmButton: false });
        cargar();
    } catch (e) { Swal.fire({ icon: 'error', title: 'Error', text: e.message }); }
}

async function eliminar(id) {
    const r = await Swal.fire({ title: '¿Eliminar vendedor?', icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar' });
    if (!r.isConfirmed) return;
    try {
        await apiDelete('/usuarios/' + id);
        Swal.fire({ icon: 'success', title: 'Eliminado', timer: 1200, showConfirmButton: false });
        cargar();
    } catch (e) { Swal.fire({ icon: 'error', title: 'Error', text: e.message }); }
}
