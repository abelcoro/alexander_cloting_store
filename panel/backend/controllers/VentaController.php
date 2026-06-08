<?php
require_once __DIR__ . '/../models/VentaModel.php';

class VentaController extends Controller
{
    private VentaModel $model;
    public function __construct() { parent::__construct(); $this->model = new VentaModel($this->db); }

    /** Admin ve todas; vendedor solo las suyas. */
    public function index(): void
    {
        $u = $this->requireAuth();
        $ventas = (int) $u['id_rol'] === 1
            ? $this->model->obtenerTodas()
            : $this->model->obtenerPorVendedor($u['id_usuario']);
        $this->json($ventas);
    }

    public function show($id): void
    {
        $this->requireAuth();
        $v = $this->model->obtenerDetalle($id);
        $v ? $this->json($v) : $this->error('Venta no encontrada', 404);
    }

    /** POST /ventas  { items: [ {id_producto, cantidad}, ... ] } */
    public function store(): void
    {
        $u = $this->requireAuth();
        $d = $this->body();
        $items = $d['items'] ?? [];
        if (!is_array($items) || count($items) === 0) $this->error('Debes agregar al menos un producto');

        try {
            $id = $this->model->crear($u['id_usuario'], $items);
            $this->json(['ok' => true, 'id_venta' => $id], 201);
        } catch (Exception $e) {
            $this->error('No se pudo registrar la venta', 500);
        }
    }

    /** DELETE /ventas/{id} -> anula la venta. */
    public function destroy($id): void
    {
        $this->requireAuth();
        $this->json(['ok' => $this->model->anular($id)]);
    }
}
