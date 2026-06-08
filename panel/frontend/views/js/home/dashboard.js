iniciarPagina('home', async (user) => {
    const cards = document.getElementById('cards');
    const saludo = document.getElementById('saludo');

    try {
        const d = await apiGet('/home/dashboard');
        saludo.textContent = d.rol === 'admin' ? 'Bienvenido administrador' : 'Bienvenido vendedor';

        const box = (color, icon, valor, texto) => `
            <div class="col-lg-4 col-6">
                <div class="small-box bg-${color}">
                    <div class="inner"><h3>${valor}</h3><p>${texto}</p></div>
                    <div class="icon"><i class="fas ${icon}"></i></div>
                </div>
            </div>`;

        if (d.rol === 'admin') {
            cards.innerHTML =
                box('info', 'fa-box', d.conteo_productos, 'Productos en catálogo') +
                box('success', 'fa-dollar-sign', 'Bs. ' + Number(d.total_vendido).toFixed(2), 'Total vendido (global)') +
                box('warning', 'fa-users', d.conteo_usuarios, 'Usuarios en el sistema');
        } else {
            cards.innerHTML =
                box('info', 'fa-cash-register', d.mis_ventas, 'Mis ventas totales') +
                box('success', 'fa-dollar-sign', 'Bs. ' + Number(d.total_vendido).toFixed(2), 'Total que he vendido');
        }
    } catch (e) {
        cards.innerHTML = '<div class="col-12"><div class="alert alert-danger">No se pudo cargar el resumen.</div></div>';
    }
});
