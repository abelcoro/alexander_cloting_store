<?php
require_once __DIR__ . '/../models/UsuarioModel.php';

class UsuarioController extends Controller
{
    private UsuarioModel $model;
    public function __construct() { parent::__construct(); $this->model = new UsuarioModel($this->db); }

    public function index(): void
    {
        $this->requireRol([1]);
        $this->json($this->model->obtenerTodos());
    }

    public function show($id): void
    {
        $this->requireRol([1]);
        $u = $this->model->obtenerPorId($id);
        $u ? $this->json($u) : $this->error('Usuario no encontrado', 404);
    }

    /** Crea un vendedor. */
    public function store(): void
    {
        $this->requireRol([1]);
        $d = $this->body();
        if (empty($d['nombre']) || empty($d['correo']) || empty($d['contrasena'])) {
            $this->error('Nombre, correo y contraseña son obligatorios');
        }
        if ($this->model->obtenerPorCorreo($d['correo'])) {
            $this->error('Ya existe un usuario con ese correo', 409);
        }
        $d['id_rol'] = 2; // vendedor
        $this->model->crear($d)
            ? $this->json(['ok' => true], 201)
            : $this->error('No se pudo crear el usuario', 500);
    }

    public function update($id): void
    {
        $this->requireRol([1]);
        $d = $this->body();
        if (empty($d['nombre']) || empty($d['correo'])) $this->error('Nombre y correo son obligatorios');
        $this->json(['ok' => $this->model->actualizar($id, $d)]);
    }

    public function destroy($id): void
    {
        $admin = $this->requireRol([1]);
        if ((int) $id === (int) $admin['id_usuario']) $this->error('No puedes eliminar tu propia cuenta');
        $objetivo = $this->model->obtenerPorId($id);
        if (!$objetivo) $this->error('Usuario no encontrado', 404);
        if ((int) $objetivo['id_rol'] !== 2) $this->error('Solo se pueden eliminar vendedores', 403);
        $this->json(['ok' => $this->model->eliminar($id)]);
    }
}
