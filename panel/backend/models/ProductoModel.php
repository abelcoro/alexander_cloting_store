<?php
class ProductoModel
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function obtenerTodos(): array
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON c.id_categoria = p.id_categoria
                ORDER BY p.id_producto DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function obtenerPorCategoria($idCategoria): array
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON c.id_categoria = p.id_categoria
                WHERE p.id_categoria = ? ORDER BY p.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idCategoria]);
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON c.id_categoria = p.id_categoria
                WHERE p.id_producto = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function crear($d): bool
    {
        $sql = "INSERT INTO productos (nombre, descripcion, talla, color, precio, stock, imagen, id_categoria)
                VALUES (:nombre, :descripcion, :talla, :color, :precio, :stock, :imagen, :id_categoria)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre'       => $d['nombre'],
            ':descripcion'  => $d['descripcion'] ?? '',
            ':talla'        => $d['talla'] ?? '',
            ':color'        => $d['color'] ?? '',
            ':precio'       => $d['precio'],
            ':stock'        => $d['stock'],
            ':imagen'       => $d['imagen'] ?? '',
            ':id_categoria' => $d['id_categoria'],
        ]);
    }

    public function actualizar($id, $d): bool
    {
        $sql = "UPDATE productos SET nombre=:nombre, descripcion=:descripcion, talla=:talla,
                color=:color, precio=:precio, stock=:stock, id_categoria=:id_categoria";
        $params = [
            ':nombre'       => $d['nombre'],
            ':descripcion'  => $d['descripcion'] ?? '',
            ':talla'        => $d['talla'] ?? '',
            ':color'        => $d['color'] ?? '',
            ':precio'       => $d['precio'],
            ':stock'        => $d['stock'],
            ':id_categoria' => $d['id_categoria'],
            ':id'           => $id,
        ];
        if (!empty($d['imagen'])) {       // solo cambia la imagen si se envió una nueva
            $sql .= ", imagen=:imagen";
            $params[':imagen'] = $d['imagen'];
        }
        $sql .= " WHERE id_producto=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function eliminar($id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM productos WHERE id_producto = ?");
        return $stmt->execute([$id]);
    }

    public function descontarStock($idProducto, $cantidad): void
    {
        $stmt = $this->db->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");
        $stmt->execute([$cantidad, $idProducto]);
    }
}
