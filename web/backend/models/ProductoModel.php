<?php
class ProductoModel
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    /* Productos sin stock cero y sin reservas pendientes activas */
    private function clausulaDisponible(): string
    {
        return "p.stock > 0
                AND p.id_producto NOT IN (
                    SELECT dr.id_producto
                    FROM detalle_reserva dr
                    JOIN reservas r ON r.id_reserva = dr.id_reserva
                    WHERE r.estado = 'Pendiente'
                )";
    }

    public function obtenerTodos(): array
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p LEFT JOIN categorias c ON c.id_categoria = p.id_categoria
                WHERE {$this->clausulaDisponible()} ORDER BY p.id_producto DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function obtenerPorCategoria($id): array
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p LEFT JOIN categorias c ON c.id_categoria = p.id_categoria
                WHERE p.id_categoria = ? AND {$this->clausulaDisponible()} ORDER BY p.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE id_producto = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function destacados($limite = 6): array
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p LEFT JOIN categorias c ON c.id_categoria = p.id_categoria
                WHERE {$this->clausulaDisponible()} ORDER BY p.id_producto DESC LIMIT " . (int) $limite;
        return $this->db->query($sql)->fetchAll();
    }

    public function categorias(): array
    {
        return $this->db->query("SELECT id_categoria, nombre FROM categorias ORDER BY nombre")->fetchAll();
    }
}
