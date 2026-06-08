<?php
class CategoriaModel
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function obtenerTodas(): array
    {
        return $this->db->query("SELECT id_categoria, nombre FROM categorias ORDER BY nombre")->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $stmt = $this->db->prepare("SELECT id_categoria, nombre FROM categorias WHERE id_categoria = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function crear($data): bool
    {
        $stmt = $this->db->prepare("INSERT INTO categorias (nombre) VALUES (?)");
        return $stmt->execute([$data['nombre']]);
    }

    public function actualizar($id, $data): bool
    {
        $stmt = $this->db->prepare("UPDATE categorias SET nombre = ? WHERE id_categoria = ?");
        return $stmt->execute([$data['nombre'], $id]);
    }

    public function eliminar($id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM categorias WHERE id_categoria = ?");
        return $stmt->execute([$id]);
    }
}
