<?php
require_once __DIR__ . '/../models/UsuarioModel.php';

class RegistroController extends Controller
{
    private UsuarioModel $usuarios;
    public function __construct() { parent::__construct(); $this->usuarios = new UsuarioModel($this->db); }

    /** POST /registro  { nombre, correo, contrasena } */
    public function store(): void
    {
        $d = $this->body();
        if (empty($d['nombre']) || empty($d['correo']) || empty($d['contrasena'])) {
            $this->error('Todos los campos son obligatorios');
        }
        if ($this->usuarios->obtenerPorCorreo($d['correo'])) {
            $this->error('Ya existe una cuenta con ese correo', 409);
        }
        $this->usuarios->crearCliente($d)
            ? $this->json(['ok' => true], 201)
            : $this->error('No se pudo registrar', 500);
    }
}
