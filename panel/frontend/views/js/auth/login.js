/* Lógica del login del panel. */
document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const correo     = document.getElementById('correo').value.trim();
    const contrasena = document.getElementById('contrasena').value;

    try {
        await apiPost('/auth/login', { correo, contrasena });
        window.location.href = '../home/dashboard.html';
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'No se pudo iniciar sesión', text: err.message });
    }
});
