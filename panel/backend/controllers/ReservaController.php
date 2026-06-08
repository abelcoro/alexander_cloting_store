<?php
require_once __DIR__ . '/../models/ReservaModel.php';
require_once __DIR__ . '/../models/VentaModel.php';

class ReservaController extends Controller
{
    private ReservaModel $model;
    public function __construct() { parent::__construct(); $this->model = new ReservaModel($this->db); }

    public function index(): void
    {
        $this->requireAuth();
        $this->json($this->model->obtenerTodas());
    }

    public function show($id): void
    {
        $this->requireAuth();
        $r = $this->model->obtenerDetalle($id);
        $r ? $this->json($r) : $this->error('Reserva no encontrada', 404);
    }

    /** PUT /reservas/{id}  { estado } */
    public function update($id): void
    {
        $this->requireAuth();
        $d = $this->body();
        $estado = $d['estado'] ?? '';
        $this->model->actualizarEstado($id, $estado)
            ? $this->json(['ok' => true])
            : $this->error('Estado no válido');
    }

    public function destroy($id): void
    {
        $this->requireRol([1]);
        $this->json(['ok' => $this->model->eliminar($id)]);
    }

    /** POST /reservas/vender  { id_reserva }
     *  Convierte una reserva Pendiente en una venta y la marca como Pagado.
     */
    public function vender(): void
    {
        $u = $this->requireRol([1, 2]);
        $d = $this->body();
        $id = (int) ($d['id_reserva'] ?? 0);
        if (!$id) $this->error('ID de reserva requerido');

        $reserva = $this->model->obtenerDetalle($id);
        if (!$reserva)                        $this->error('Reserva no encontrada', 404);
        if ($reserva['estado'] !== 'Pendiente') $this->error('Solo se pueden vender reservas en estado Pendiente');
        if (empty($reserva['detalle']))        $this->error('La reserva no tiene productos');

        $items = array_map(fn($det) => [
            'id_producto' => $det['id_producto'],
            'cantidad'    => $det['cantidad'],
        ], $reserva['detalle']);

        try {
            $ventaModel = new VentaModel($this->db);
            $idVenta = $ventaModel->crear($u['id_usuario'], $items);
            $this->model->actualizarEstado($id, 'Pagado');
            $this->json(['ok' => true, 'id_venta' => $idVenta]);
        } catch (Exception $e) {
            $this->error('No se pudo registrar la venta', 500);
        }
    }
}
