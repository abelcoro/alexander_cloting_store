<?php
class UsuarioModel
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function obtenerTodos(): array
    {
        $sql = "SELECT u.id_usuario, u.nombre, u.correo, u.id_rol, r.nombre AS rol_nombre
                FROM usuarios u
                LEFT JOIN roles r ON r.id_rol = u.id_rol
                ORDER BY u.id_usuario";
        return $this->db->query($sql)->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT id_usuario, nombre, correo, id_rol FROM usuarios WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function obtenerPorCorreo($correo)
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        return $stmt->fetch();
    }

    /** Crea un vendedor (id_rol = 2) por defecto. */
    public function crear($d): bool
    {
        $sql = "INSERT INTO usuarios (nombre, correo, contrasena, id_rol)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $d['nombre'],
            $d['correo'],
            password_hash($d['contrasena'], PASSWORD_BCRYPT),
            $d['id_rol'] ?? 2,
        ]);
    }

    public function actualizar($id, $d): bool
    {
        $stmt = $this->db->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id_usuario = ?");
        return $stmt->execute([$d['nombre'], $d['correo'], $id]);
    }

    public function eliminar($id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        return $stmt->execute([$id]);
    }

    public function contar(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
    }
}
