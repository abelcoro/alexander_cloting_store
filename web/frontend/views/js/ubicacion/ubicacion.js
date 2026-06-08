renderNav('ubicacion');

(async function () {
    try {
        const u = await apiGet('/ubicacion/info');

        document.getElementById('info').innerHTML = `
            <h5 class="fw-bold mb-3" style="color:var(--ac-red-dark);">${esc(u.nombre)}</h5>
            <p class="mb-2">
                <span style="color:var(--ac-red);">📍</span>
                <strong> Dirección:</strong> ${esc(u.direccion)}
            </p>
            <p class="mb-2">
                <span style="color:var(--ac-red);">📞</span>
                <strong> Teléfono:</strong> ${esc(u.telefono)}
            </p>
            <p class="mb-3">
                <span style="color:var(--ac-red);">🕐</span>
                <strong> Horario:</strong> ${esc(u.horario)}
            </p>
            <a href="https://maps.app.goo.gl/u6g4KnrAv9FsPE6CA" target="_blank" rel="noopener"
               class="btn btn-primary btn-sm">
                Ver en Google Maps
            </a>`;

        document.getElementById('mapa').innerHTML =
            `<iframe
                src="https://maps.google.com/maps?q=${u.lat},${u.lon}&z=18&output=embed"
                style="border:0;width:100%;height:100%;"
                allowfullscreen
                loading="lazy">
             </iframe>`;

    } catch (e) {
        document.getElementById('info').innerHTML =
            '<div class="text-danger">No se pudo cargar la información.</div>';
    }
})();
