<?php
class VentaModel
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    /** Lista de ventas (admin: todas). Incluye nombre del vendedor y resumen. */
    public function obtenerTodas(): array
    {
        $sql = "SELECT v.*, u.nombre AS vendedor_nombre,
                       (SELECT COUNT(*) FROM detalle_venta d WHERE d.id_venta = v.id_venta) AS items
                FROM ventas v
                LEFT JOIN usuarios u ON u.id_usuario = v.id_vendedor
                ORDER BY v.id_venta DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /** Ventas de un vendedor concreto. */
    public function obtenerPorVendedor($idVendedor): array
    {
        $sql = "SELECT v.*, u.nombre AS vendedor_nombre,
                       (SELECT COUNT(*) FROM detalle_venta d WHERE d.id_venta = v.id_venta) AS items
                FROM ventas v
                LEFT JOIN usuarios u ON u.id_usuario = v.id_vendedor
                WHERE v.id_vendedor = ?
                ORDER BY v.id_venta DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idVendedor]);
        return $stmt->fetchAll();
    }

    /** Detalle de una venta con sus productos. */
    public function obtenerDetalle($idVenta)
    {
        $stmt = $this->db->prepare(
            "SELECT v.*, u.nombre AS vendedor_nombre
             FROM ventas v LEFT JOIN usuarios u ON u.id_usuario = v.id_vendedor
             WHERE v.id_venta = ?"
        );
        $stmt->execute([$idVenta]);
        $venta = $stmt->fetch();
        if (!$venta) return null;

        $stmt = $this->db->prepare(
            "SELECT d.*, p.nombre AS producto_nombre
             FROM detalle_venta d
             LEFT JOIN productos p ON p.id_producto = d.id_producto
             WHERE d.id_venta = ?"
        );
        $stmt->execute([$idVenta]);
        $venta['detalle'] = $stmt->fetchAll();
        return $venta;
    }

    /**
     * Crea una venta con sus items. Los precios se toman de la BD (no del cliente).
     * $items = [ ['id_producto'=>int, 'cantidad'=>int], ... ]
     */
    public function crear($idVendedor, array $items): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("INSERT INTO ventas (id_vendedor, total, estado) VALUES (?, 0, 'Completado')");
            $stmt->execute([$idVendedor]);
            $idVenta = (int) $this->db->lastInsertId();

            $total = 0;
            $insDet = $this->db->prepare(
                "INSERT INTO detalle_venta (id_venta, id_producto, cantidad, precio, subtotal)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $getProd = $this->db->prepare("SELECT precio, stock FROM productos WHERE id_producto = ?");
            $updStock = $this->db->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");

            foreach ($items as $it) {
                $getProd->execute([$it['id_producto']]);
                $prod = $getProd->fetch();
                if (!$prod) continue;
                $cant = max(1, (int) $it['cantidad']);
                $precio = (float) $prod['precio'];
                $subtotal = $precio * $cant;
                $total += $subtotal;
                $insDet->execute([$idVenta, $it['id_producto'], $cant, $precio, $subtotal]);
                $updStock->execute([$cant, $it['id_producto']]);
            }

            $this->db->prepare("UPDATE ventas SET total = ? WHERE id_venta = ?")->execute([$total, $idVenta]);
            $this->db->commit();
            return $idVenta;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function anular($idVenta): bool
    {
        $stmt = $this->db->prepare("UPDATE ventas SET estado = 'Anulado' WHERE id_venta = ?");
        return $stmt->execute([$idVenta]);
    }

    public function totalGlobal(): float
    {
        return (float) $this->db->query("SELECT COALESCE(SUM(total),0) FROM ventas WHERE estado='Completado'")->fetchColumn();
    }

    public function totalPorVendedor($idVendedor): array
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS cantidad, COALESCE(SUM(total),0) AS total
             FROM ventas WHERE id_vendedor = ? AND estado='Completado'"
        );
        $stmt->execute([$idVendedor]);
        return $stmt->fetch();
    }
}
