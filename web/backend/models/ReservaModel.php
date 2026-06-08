<?php
class ReservaModel
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    /** Crea una reserva del cliente con sus items (precios tomados de la BD). */
    public function crear($idCliente, array $items): int
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare("INSERT INTO reservas (id_cliente, total, estado) VALUES (?, 0, 'Pendiente')")
                     ->execute([$idCliente]);
            $idReserva = (int) $this->db->lastInsertId();

            $total   = 0;
            $insDet  = $this->db->prepare(
                "INSERT INTO detalle_reserva (id_reserva, id_producto, cantidad, precio, subtotal) VALUES (?, ?, ?, ?, ?)");
            $getProd = $this->db->prepare("SELECT precio FROM productos WHERE id_producto = ?");

            foreach ($items as $it) {
                $getProd->execute([$it['id_producto']]);
                $prod = $getProd->fetch();
                if (!$prod) continue;
                $cant = max(1, (int) $it['cantidad']);
                $precio = (float) $prod['precio'];
                $sub = $precio * $cant;
                $total += $sub;
                $insDet->execute([$idReserva, $it['id_producto'], $cant, $precio, $sub]);
            }
            $this->db->prepare("UPDATE reservas SET total = ? WHERE id_reserva = ?")->execute([$total, $idReserva]);
            $this->db->commit();
            return $idReserva;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function obtenerPorCliente($idCliente): array
    {
        $sql = "SELECT r.*, (SELECT COUNT(*) FROM detalle_reserva d WHERE d.id_reserva = r.id_reserva) AS items
                FROM reservas r WHERE r.id_cliente = ? ORDER BY r.id_reserva DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idCliente]);
        return $stmt->fetchAll();
    }

    public function obtenerDetalle($idReserva, $idCliente)
    {
        $stmt = $this->db->prepare("SELECT * FROM reservas WHERE id_reserva = ? AND id_cliente = ?");
        $stmt->execute([$idReserva, $idCliente]);
        $r = $stmt->fetch();
        if (!$r) return null;
        $stmt = $this->db->prepare(
            "SELECT d.*, p.nombre AS producto_nombre FROM detalle_reserva d
             LEFT JOIN productos p ON p.id_producto = d.id_producto WHERE d.id_reserva = ?");
        $stmt->execute([$idReserva]);
        $r['detalle'] = $stmt->fetchAll();
        return $r;
    }
}
