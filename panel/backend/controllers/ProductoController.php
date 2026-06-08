<?php
require_once __DIR__ . '/../models/ProductoModel.php';

class ProductoController extends Controller
{
    private ProductoModel $model;
    public function __construct() { parent::__construct(); $this->model = new ProductoModel($this->db); }

    public function index(): void
    {
        $this->requireAuth();
        if (isset($_GET['categoria']) && ctype_digit((string) $_GET['categoria'])) {
            $this->json($this->model->obtenerPorCategoria($_GET['categoria']));
            return;
        }
        $this->json($this->model->obtenerTodos());
    }

    public function show($id): void
    {
        $this->requireAuth();
        $p = $this->model->obtenerPorId($id);
        $p ? $this->json($p) : $this->error('Producto no encontrado', 404);
    }

    /**
     * POST /productos  (multipart/form-data)
     * Crea o actualiza (si viene id_producto). Maneja la subida de imagen.
     */
    public function store(): void
    {
        $this->requireRol([1]);

        $d = [
            'nombre'       => Helpers::clean($_POST['nombre'] ?? ''),
            'descripcion'  => Helpers::clean($_POST['descripcion'] ?? ''),
            'talla'        => Helpers::clean($_POST['talla'] ?? ''),
            'color'        => Helpers::clean($_POST['color'] ?? ''),
            'precio'       => $_POST['precio'] ?? 0,
            'stock'        => $_POST['stock'] ?? 0,
            'id_categoria' => $_POST['id_categoria'] ?? null,
        ];
        if ($d['nombre'] === '' || $d['id_categoria'] === null) {
            $this->error('Nombre y categoría son obligatorios');
        }

        $imagen = $this->subirImagen();
        if ($imagen !== null) $d['imagen'] = $imagen;

        $idProducto = $_POST['id_producto'] ?? null;
        if ($idProducto) {
            $this->json(['ok' => $this->model->actualizar($idProducto, $d)]);
        } else {
            $this->model->crear($d)
                ? $this->json(['ok' => true], 201)
                : $this->error('No se pudo crear el producto', 500);
        }
    }

    public function destroy($id): void
    {
        $this->requireRol([1]);
        $this->json(['ok' => $this->model->eliminar($id)]);
    }

    /** Guarda la imagen subida y devuelve solo el nombre del archivo (o null). */
    private function subirImagen(): ?string
    {
        if (empty($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) return null;

        $permitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (!in_array($_FILES['imagen']['type'], $permitidos, true)) return null;

        $dir = __DIR__ . '/../uploads/productos/';
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $ext    = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombre = 'prod_' . uniqid() . '.' . strtolower($ext);
        move_uploaded_file($_FILES['imagen']['tmp_name'], $dir . $nombre);
        return $nombre;
    }
}
