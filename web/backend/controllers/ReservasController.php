<?php
require_once __DIR__ . '/../models/ReservaModel.php';

class ReservasController extends Controller
{
    private ReservaModel $model;
    public function __construct() { parent::__construct(); $this->model = new ReservaModel($this->db); }

    private function cliente(): array
    {
        if (empty($_SESSION['cliente'])) $this->error('Debes iniciar sesión', 401);
        return $_SESSION['cliente'];
    }

    /** GET /reservas -> reservas del cliente en sesión */
    public function index(): void
    {
        $c = $this->cliente();
        $this->json($this->model->obtenerPorCliente($c['id_usuario']));
    }

    public function show($id): void
    {
        $c = $this->cliente();
        $r = $this->model->obtenerDetalle($id, $c['id_usuario']);
        $r ? $this->json($r) : $this->error('Reserva no encontrada', 404);
    }

    /** POST /reservas  { items: [ {id_producto, cantidad} ] } */
    public function store(): void
    {
        $c = $this->cliente();
        $d = $this->body();
        $items = $d['items'] ?? [];
        if (!is_array($items) || count($items) === 0) $this->error('El carrito está vacío');
        try {
            $id = $this->model->crear($c['id_usuario'], $items);
            $this->json(['ok' => true, 'id_reserva' => $id], 201);
        } catch (Exception $e) {
            $this->error('No se pudo crear la reserva', 500);
        }
    }
}
