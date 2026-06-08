/* Manejo de sesión del panel. */

async function guardSesion() {
    try {
        const data = await apiGet('/auth/me');   // redirige a login si no hay sesión (401)
        return data.usuario;
    } catch (e) {
        return null;
    }
}

async function cerrarSesion() {
    await fetch(API_BASE + '/auth/logout', { method: 'POST', credentials: 'include' });
    window.location.href = '../auth/login.html';
}
