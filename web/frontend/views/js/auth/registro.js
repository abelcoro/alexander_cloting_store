renderNav('');
document.getElementById('form').addEventListener('submit', async (e) => {
    e.preventDefault();
    try {
        await apiPost('/registro', {
            nombre: document.getElementById('nombre').value.trim(),
            correo: document.getElementById('correo').value.trim(),
            contrasena: document.getElementById('contrasena').value
        });
        await Swal.fire({ icon: 'success', title: 'Cuenta creada', text: 'Ya puedes iniciar sesión.' });
        window.location.href = 'login.html';
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'No se pudo registrar', text: err.message });
    }
});
