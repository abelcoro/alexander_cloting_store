<?php
require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/VentaModel.php';

class HomeController extends Controller
{
    /** GET /home/dashboard -> métricas según el rol */
    public function dashboard(): void
    {
        $u = $this->requireAuth();
        $esAdmin = (int) $u['id_rol'] === 1;

        $ventas = new VentaModel($this->db);

        if ($esAdmin) {
            $productos = new ProductoModel($this->db);
            $usuarios  = new UsuarioModel($this->db);
            $this->json([
                'rol'              => 'admin',
                'nombre'           => $u['nombre'],
                'conteo_productos' => count($productos->obtenerTodos()),
                'conteo_usuarios'  => $usuarios->contar(),
                'total_vendido'    => $ventas->totalGlobal(),
            ]);
        } else {
            $r = $ventas->totalPorVendedor($u['id_usuario']);
            $this->json([
                'rol'             => 'vendedor',
                'nombre'          => $u['nombre'],
                'mis_ventas'      => (int) $r['cantidad'],
                'total_vendido'   => (float) $r['total'],
            ]);
        }
    }
}
