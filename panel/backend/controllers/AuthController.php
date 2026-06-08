<?php
require_once __DIR__ . '/../models/UsuarioModel.php';

class AuthController extends Controller
{
    private UsuarioModel $usuarios;
    public function __construct() { parent::__construct(); $this->usuarios = new UsuarioModel($this->db); }

    /** POST /auth/login  { correo, contrasena } */
    public function login(): void
    {
        $d = $this->body();
        $correo = Helpers::clean($d['correo'] ?? '');
        $pass   = $d['contrasena'] ?? '';

        if ($correo === '' || $pass === '') $this->error('Correo y contraseña son obligatorios');

        $u = $this->usuarios->obtenerPorCorreo($correo);
        if (!$u || !password_verify($pass, $u['contrasena'])) {
            $this->error('Credenciales incorrectas', 401);
        }
        // Solo administradores (1) y vendedores (2) acceden al panel
        if (!in_array((int) $u['id_rol'], [1, 2], true)) {
            $this->error('No tienes acceso al panel', 403);
        }

        $_SESSION['usuario'] = [
            'id_usuario' => (int) $u['id_usuario'],
            'nombre'     => $u['nombre'],
            'correo'     => $u['correo'],
            'id_rol'     => (int) $u['id_rol'],
        ];
        $this->json(['usuario' => $_SESSION['usuario']]);
    }

    /** GET /auth/me  -> usuario en sesión */
    public function me(): void
    {
        $this->json(['usuario' => $this->requireAuth()]);
    }

    /** POST /auth/logout */
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->json(['ok' => true]);
    }
}
