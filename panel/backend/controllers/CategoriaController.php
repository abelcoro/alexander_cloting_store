<?php
require_once __DIR__ . '/../models/CategoriaModel.php';

class CategoriaController extends Controller
{
    private CategoriaModel $model;
    public function __construct() { parent::__construct(); $this->model = new CategoriaModel($this->db); }

    public function index(): void
    {
        $this->requireAuth();
        $this->json($this->model->obtenerTodas());
    }

    public function show($id): void
    {
        $this->requireRol([1]);
        $c = $this->model->obtenerPorId($id);
        $c ? $this->json($c) : $this->error('Categoría no encontrada', 404);
    }

    public function store(): void
    {
        $this->requireRol([1]);
        $d = $this->body();
        if (empty($d['nombre'])) $this->error('El nombre es obligatorio');
        $this->model->crear($d)
            ? $this->json(['ok' => true], 201)
            : $this->error('No se pudo crear la categoría', 500);
    }

    public function update($id): void
    {
        $this->requireRol([1]);
        $d = $this->body();
        if (empty($d['nombre'])) $this->error('El nombre es obligatorio');
        $this->json(['ok' => $this->model->actualizar($id, $d)]);
    }

    public function destroy($id): void
    {
        $this->requireRol([1]);
        $this->json(['ok' => $this->model->eliminar($id)]);
    }
}
