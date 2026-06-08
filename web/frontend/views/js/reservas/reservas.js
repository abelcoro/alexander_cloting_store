renderNav('');

(async function () {
    const cont = document.getElementById('contenido');
    const user = await sesionActual();
    if (!user) {
        cont.innerHTML = `<div class="alert alert-info">Debes <a href="../auth/login.html">iniciar sesión</a> para ver tus reservas.</div>`;
        return;
    }
    try {
        const datos = await apiGet('/reservas');
        if (!datos.length) { cont.innerHTML = '<p class="text-muted">Aún no tienes reservas.</p>'; return; }
        const BADGE = { 'Pendiente': 'warning text-dark', 'Pagado': 'success', 'Cancelado': 'secondary' };
        cont.innerHTML = `
            <table class="table">
                <thead><tr><th>#</th><th>Ítems</th><th>Total</th><th>Fecha</th><th>Estado</th></tr></thead>
                <tbody>${datos.map((r, i) => `
                    <tr><td>${i + 1}</td><td>${r.items}</td><td>Bs. ${Number(r.total).toFixed(2)}</td>
                    <td>${new Date(r.fecha).toLocaleDateString()}</td>
                    <td><span class="badge bg-${BADGE[r.estado] || 'light'}">${esc(r.estado)}</span></td></tr>`).join('')}
                </tbody>
            </table>`;
    } catch (e) {
        cont.innerHTML = '<div class="alert alert-danger">Error al cargar tus reservas.</div>';
    }
})();
