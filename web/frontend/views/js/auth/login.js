renderNav('');
document.getElementById('form').addEventListener('submit', async (e) => {
    e.preventDefault();
    try {
        await apiPost('/auth/login', {
            correo: document.getElementById('correo').value.trim(),
            contrasena: document.getElementById('contrasena').value
        });
        window.location.href = '../inicio/index.html';
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'No se pudo ingresar', text: err.message });
    }
});
