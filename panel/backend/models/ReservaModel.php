<?php
class ReservaModel
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function obtenerTodas(): array
    {
        $sql = "SELECT r.*, u.nombre AS cliente_nombre, u.correo AS cliente_correo,
                       (SELECT COUNT(*) FROM detalle_reserva d WHERE d.id_reserva = r.id_reserva) AS items
                FROM reservas r
                LEFT JOIN usuarios u ON u.id_usuario = r.id_cliente
                ORDER BY r.id_reserva DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function obtenerDetalle($idReserva)
    {
        $stmt = $this->db->prepare(
            "SELECT r.*, u.nombre AS cliente_nombre, u.correo AS cliente_correo
             FROM reservas r LEFT JOIN usuarios u ON u.id_usuario = r.id_cliente
             WHERE r.id_reserva = ?"
        );
        $stmt->execute([$idReserva]);
        $reserva = $stmt->fetch();
        if (!$reserva) return null;

        $stmt = $this->db->prepare(
            "SELECT d.*, p.nombre AS producto_nombre
             FROM detalle_reserva d
             LEFT JOIN productos p ON p.id_producto = d.id_producto
             WHERE d.id_reserva = ?"
        );
        $stmt->execute([$idReserva]);
        $reserva['detalle'] = $stmt->fetchAll();
        return $reserva;
    }

    public function actualizarEstado($idReserva, $estado): bool
    {
        $validos = ['Pendiente', 'Pagado', 'Cancelado'];
        if (!in_array($estado, $validos, true)) return false;
        $stmt = $this->db->prepare("UPDATE reservas SET estado = ? WHERE id_reserva = ?");
        return $stmt->execute([$estado, $idReserva]);
    }

    public function eliminar($idReserva): bool
    {
        $this->db->prepare("DELETE FROM detalle_reserva WHERE id_reserva = ?")->execute([$idReserva]);
        return $this->db->prepare("DELETE FROM reservas WHERE id_reserva = ?")->execute([$idReserva]);
    }
}
