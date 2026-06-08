<?php
class UsuarioModel
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function obtenerPorCorreo($correo)
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        return $stmt->fetch();
    }

    /** Registra un cliente (id_rol = 3). */
    public function crearCliente($d): bool
    {
        $sql = "INSERT INTO usuarios (nombre, correo, contrasena, id_rol) VALUES (?, ?, ?, 3)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $d['nombre'],
            $d['correo'],
            password_hash($d['contrasena'], PASSWORD_BCRYPT),
        ]);
    }
}
