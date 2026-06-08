iniciarPagina('reserva', cargar);

const BADGE = {
    'Pendiente': 'badge-warning',
    'Pagado':    'badge-success',
    'Cancelado': 'badge-secondary',
};

async function cargar() {
    const tabla = document.getElementById('tabla');
    tabla.innerHTML = '';
    try {
        const datos = await apiGet('/reservas');
        if (!datos.length) {
            tabla.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-3">No hay reservas registradas.</td></tr>';
            return;
        }
        const esAdmin = Number(USUARIO.id_rol) === 1;
        datos.forEach((r, i) => {
            const esPendiente = r.estado === 'Pendiente';
            tabla.innerHTML += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${esc(r.cliente_nombre || 'N/A')}<br><small class="text-muted">${esc(r.cliente_correo || '')}</small></td>
                    <td>${r.items}</td>
                    <td>Bs. ${Number(r.total).toFixed(2)}</td>
                    <td>${new Date(r.fecha).toLocaleDateString()}</td>
                    <td><span class="badge ${BADGE[r.estado] || 'badge-light'}">${esc(r.estado)}</span></td>
                    <td>
                        <button class="btn btn-info btn-sm" title="Ver detalle" onclick="verDetalle(${r.id_reserva})">
                            <i class="fas fa-eye"></i>
                        </button>
                        ${esPendiente ? `
                        <button class="btn btn-success btn-sm" title="Vender — registra la venta y descuenta stock" onclick="vender(${r.id_reserva})">
                            <i class="fas fa-cash-register"></i> Vender
                        </button>` : ''}
                        ${esAdmin ? `
                        <button class="btn btn-danger btn-sm" title="Eliminar reserva" onclick="eliminar(${r.id_reserva})">
                            <i class="fas fa-trash"></i>
                        </button>` : ''}
                    </td>
                </tr>`;
        });
    } catch (e) {
        tabla.innerHTML = '<tr><td colspan="7" class="text-center text-danger py-3">Error al cargar reservas.</td></tr>';
    }
}

async function verDetalle(id) {
    const r = await apiGet('/reservas/' + id);
    const filas = (r.detalle || []).map(d => `
        <tr>
            <td>${esc(d.producto_nombre)}</td>
            <td>${d.cantidad}</td>
            <td>Bs. ${Number(d.precio).toFixed(2)}</td>
            <td>Bs. ${Number(d.subtotal).toFixed(2)}</td>
        </tr>`).join('');
    document.getElementById('modalBody').innerHTML = `
        <p>
            <strong>Cliente:</strong> ${esc(r.cliente_nombre || 'N/A')}
            (${esc(r.cliente_correo || '')})
            &nbsp;|&nbsp;
            <strong>Estado:</strong>
            <span class="badge ${BADGE[r.estado] || 'badge-light'}">${esc(r.estado)}</span>
        </p>
        <table class="table table-sm table-bordered">
            <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr></thead>
            <tbody>${filas || '<tr><td colspan="4" class="text-muted">Sin productos</td></tr>'}</tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-right">Total</th>
                    <th>Bs. ${Number(r.total).toFixed(2)}</th>
                </tr>
            </tfoot>
        </table>`;
    $('#modal').modal('show');
}

async function vender(id) {
    const conf = await Swal.fire({
        title: '¿Confirmar venta?',
        text: 'Se registrará la venta y se descontará el stock de los productos.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, vender',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#c0392b',
    });
    if (!conf.isConfirmed) return;

    try {
        const res = await apiPost('/reservas/vender', { id_reserva: id });
        Swal.fire({
            icon: 'success',
            title: '¡Venta registrada!',
            text: `Venta #${res.id_venta} creada correctamente.`,
            timer: 2000,
            showConfirmButton: false,
        });
        cargar();
    } catch (e) {
        Swal.fire({ icon: 'error', title: 'Error', text: e.message });
    }
}

async function eliminar(id) {
    const conf = await Swal.fire({
        title: '¿Eliminar reserva?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#c0392b',
    });
    if (!conf.isConfirmed) return;

    try {
        await apiDelete('/reservas/' + id);
        Swal.fire({ icon: 'success', title: 'Eliminada', timer: 1200, showConfirmButton: false });
        cargar();
    } catch (e) {
        Swal.fire({ icon: 'error', title: 'Error', text: e.message });
    }
}
