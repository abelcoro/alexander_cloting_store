<?php
require_once __DIR__ . '/../models/ProductoModel.php';

class InicioController extends Controller
{
    /** GET /inicio/destacados -> productos destacados + categorías */
    public function destacados(): void
    {
        $m = new ProductoModel($this->db);
        $this->json([
            'destacados' => $m->destacados(8),
            'categorias' => $m->categorias(),
        ]);
    }
}
