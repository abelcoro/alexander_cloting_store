renderNav('');
pintar();

function pintar() {
    const carrito = getCarrito();
    const tabla = document.getElementById('tabla');
    let total = 0;
    if (!carrito.length) {
        tabla.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Tu carrito está vacío.</td></tr>';
    } else {
        tabla.innerHTML = carrito.map(x => {
            const sub = x.precio * x.cantidad; total += sub;
            return `
                <tr>
                    <td>${esc(x.nombre)}</td>
                    <td>Bs. ${Number(x.precio).toFixed(2)}</td>
                    <td>
                        <div class="input-group input-group-sm" style="width:120px;">
                            <button class="btn btn-outline-secondary" onclick="cambiar(${x.id_producto}, -1)">-</button>
                            <input class="form-control text-center" value="${x.cantidad}" readonly>
                            <button class="btn btn-outline-secondary" onclick="cambiar(${x.id_producto}, 1)">+</button>
                        </div>
                    </td>
                    <td>Bs. ${sub.toFixed(2)}</td>
                    <td><button class="btn btn-sm btn-danger" onclick="quitar(${x.id_producto})">&times;</button></td>
                </tr>`;
        }).join('');
    }
    document.getElementById('total').textContent = 'Bs. ' + total.toFixed(2);
}

function cambiar(id, delta) {
    const c = getCarrito();
    const it = c.find(x => x.id_producto === id);
    if (!it) return;
    it.cantidad = Math.max(1, it.cantidad + delta);
    setCarrito(c); pintar();
}
function quitar(id) { setCarrito(getCarrito().filter(x => x.id_producto !== id)); pintar(); }

async function confirmarReserva() {
    const carrito = getCarrito();
    if (!carrito.length) { Swal.fire({ icon: 'info', title: 'Tu carrito está vacío' }); return; }

    const user = await sesionActual();
    if (!user) {
        const r = await Swal.fire({ icon: 'info', title: 'Inicia sesión', text: 'Debes ingresar para reservar.',
            showCancelButton: true, confirmButtonText: 'Ir a ingresar' });
        if (r.isConfirmed) window.location.href = '../auth/login.html';
        return;
    }

    const items = carrito.map(x => ({ id_producto: x.id_producto, cantidad: x.cantidad }));
    try {
        await apiPost('/reservas', { items });
        vaciarCarrito(); pintar();
        await Swal.fire({ icon: 'success', title: 'Reserva creada', text: 'Puedes verla en "Mis reservas".' });
        window.location.href = '../reservas/index.html';
    } catch (e) { Swal.fire({ icon: 'error', title: 'Error', text: e.message }); }
}
