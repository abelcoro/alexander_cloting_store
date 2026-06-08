<?php
require_once __DIR__ . '/../models/UsuarioModel.php';

class AuthController extends Controller
{
    private UsuarioModel $usuarios;
    public function __construct() { parent::__construct(); $this->usuarios = new UsuarioModel($this->db); }

    /** POST /auth/login */
    public function login(): void
    {
        $d = $this->body();
        $correo = Helpers::clean($d['correo'] ?? '');
        $pass   = $d['contrasena'] ?? '';
        if ($correo === '' || $pass === '') $this->error('Correo y contraseña obligatorios');

        $u = $this->usuarios->obtenerPorCorreo($correo);
        if (!$u || !password_verify($pass, $u['contrasena'])) $this->error('Credenciales incorrectas', 401);

        $_SESSION['cliente'] = [
            'id_usuario' => (int) $u['id_usuario'],
            'nombre'     => $u['nombre'],
            'correo'     => $u['correo'],
            'id_rol'     => (int) $u['id_rol'],
        ];
        $this->json(['usuario' => $_SESSION['cliente']]);
    }

    public function me(): void
    {
        if (empty($_SESSION['cliente'])) $this->error('No autenticado', 401);
        $this->json(['usuario' => $_SESSION['cliente']]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->json(['ok' => true]);
    }
}
