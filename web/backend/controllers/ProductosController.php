<?php
require_once __DIR__ . '/../models/ProductoModel.php';

class ProductosController extends Controller
{
    private ProductoModel $model;
    public function __construct() { parent::__construct(); $this->model = new ProductoModel($this->db); }

    /** GET /productos  (?categoria=ID) -> catálogo público */
    public function index(): void
    {
        if (isset($_GET['categoria']) && ctype_digit((string) $_GET['categoria'])) {
            $this->json($this->model->obtenerPorCategoria($_GET['categoria']));
            return;
        }
        $this->json($this->model->obtenerTodos());
    }

    public function show($id): void
    {
        $p = $this->model->obtenerPorId($id);
        $p ? $this->json($p) : $this->error('Producto no encontrado', 404);
    }

    /** GET /productos/categorias -> lista de categorías */
    public function categorias(): void
    {
        $this->json($this->model->categorias());
    }
}
