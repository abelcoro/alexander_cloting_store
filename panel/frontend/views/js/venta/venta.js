iniciarPagina('venta', cargar);

async function cargar(user) {
    document.getElementById('titulo').textContent = Number(user.id_rol) === 1 ? 'Todas las ventas' : 'Mis ventas';
    const tabla = document.getElementById('tabla');
    tabla.innerHTML = '';
    try {
        const datos = await apiGet('/ventas');
        let total = 0;
        if (!datos.length) {
            tabla.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-3">No hay ventas registradas.</td></tr>';
        } else {
            datos.forEach((v, i) => {
                if (v.estado === 'Completado') total += Number(v.total);
                const badge = v.estado === 'Anulado' ? 'badge-secondary' : 'badge-success';
                tabla.innerHTML += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${esc(v.vendedor_nombre || 'N/A')}</td>
                        <td>${v.items}</td>
                        <td>Bs. ${Number(v.total).toFixed(2)}</td>
                        <td>${new Date(v.fecha).toLocaleDateString()}</td>
                        <td><span class="badge ${badge}">${esc(v.estado)}</span></td>
                        <td>
                            <button class="btn btn-info btn-sm" onclick="verDetalle(${v.id_venta})"><i class="fas fa-eye"></i></button>
                            ${v.estado === 'Completado' ? `<button class="btn btn-danger btn-sm" onclick="anular(${v.id_venta})"><i class="fas fa-ban"></i></button>` : ''}
                        </td>
                    </tr>`;
            });
        }
        document.getElementById('totalAcum').textContent = 'Bs. ' + total.toFixed(2);
    } catch (e) {
        tabla.innerHTML = '<tr><td colspan="7" class="text-center text-danger py-3">Error al cargar.</td></tr>';
    }
}

async function verDetalle(id) {
    const v = await apiGet('/ventas/' + id);
    let filas = (v.detalle || []).map(d => `
        <tr><td>${esc(d.producto_nombre)}</td><td>${d.cantidad}</td>
        <td>Bs. ${Number(d.precio).toFixed(2)}</td><td>Bs. ${Number(d.subtotal).toFixed(2)}</td></tr>`).join('');
    document.getElementById('modalBody').innerHTML = `
        <p><strong>Vendedor:</strong> ${esc(v.vendedor_nombre || 'N/A')} &nbsp;|&nbsp;
           <strong>Fecha:</strong> ${new Date(v.fecha).toLocaleString()} &nbsp;|&nbsp;
           <strong>Estado:</strong> ${esc(v.estado)}</p>
        <table class="table table-sm table-bordered">
            <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr></thead>
            <tbody>${filas || '<tr><td colspan="4">Sin productos</td></tr>'}</tbody>
            <tfoot><tr><th colspan="3" class="text-right">Total</th><th>Bs. ${Number(v.total).toFixed(2)}</th></tr></tfoot>
        </table>`;
    $('#modal').modal('show');
}

async function anular(id) {
    const r = await Swal.fire({ title: '¿Anular esta venta?', icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Sí, anular', cancelButtonText: 'Cancelar' });
    if (!r.isConfirmed) return;
    try {
        await apiDelete('/ventas/' + id);
        Swal.fire({ icon: 'success', title: 'Venta anulada', timer: 1200, showConfirmButton: false });
        cargar(USUARIO);
    } catch (e) { Swal.fire({ icon: 'error', title: 'Error', text: e.message }); }
}
