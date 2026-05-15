<?php
namespace App\Models;

use PDO;

class Cuota
{
    public static function all(): array
    {
        $db  = BD::getConexion();
        $sql = "SELECT c.*, cl.nombre AS cliente_nombre, cl.moneda
                FROM cuotas c
                JOIN clientes cl ON cl.id = c.cliente_id
                ORDER BY c.fecha_emision DESC";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function porCliente(int $cliente_id): array
    {
        $db   = BD::getConexion();
        $stmt = $db->prepare("SELECT * FROM cuotas WHERE cliente_id = ? ORDER BY fecha_emision DESC");
        $stmt->execute([$cliente_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id)
    {
        $db   = BD::getConexion();
        $stmt = $db->prepare(
            "SELECT c.*, cl.nombre AS cliente_nombre, cl.cif, cl.correo,
                    cl.cuenta_corriente, cl.moneda
             FROM cuotas c
             JOIN clientes cl ON cl.id = c.cliente_id
             WHERE c.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function insert(array $data): bool
    {
        $db   = BD::getConexion();
        $stmt = $db->prepare(
            "INSERT INTO cuotas (cliente_id, concepto, fecha_emision, importe, pagada, fecha_pago, notas)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['cliente_id'],
            $data['concepto'],
            $data['fecha_emision'] ?? date('Y-m-d'),
            $data['importe'],
            $data['pagada']      ?? 0,
            $data['fecha_pago']  ?? null,
            $data['notas']       ?? null,
        ]);
    }

    public static function generarRemesa(string $concepto, string $fecha_emision): int
    {
        $db       = BD::getConexion();
        $clientes = $db->query("SELECT id, importe_cuota FROM clientes WHERE activo = 1")->fetchAll(PDO::FETCH_ASSOC);

        $stmt    = $db->prepare("INSERT INTO cuotas (cliente_id, concepto, fecha_emision, importe) VALUES (?, ?, ?, ?)");
        $creadas = 0;
        foreach ($clientes as $c) {
            $stmt->execute([$c['id'], $concepto, $fecha_emision, $c['importe_cuota']]);
            $creadas++;
        }
        return $creadas;
    }

    public static function update(int $id, array $data): bool
    {
        $db   = BD::getConexion();
        $stmt = $db->prepare(
            "UPDATE cuotas SET cliente_id=?, concepto=?, fecha_emision=?, importe=?,
             pagada=?, fecha_pago=?, notas=? WHERE id=?"
        );
        return $stmt->execute([
            $data['cliente_id'],
            $data['concepto'],
            $data['fecha_emision'],
            $data['importe'],
            $data['pagada']     ?? 0,
            $data['fecha_pago'] ?? null,
            $data['notas']      ?? null,
            $id,
        ]);
    }

    /**
     * Marca como pagada y guarda el importe convertido a EUR.
     */
    public static function marcarPagada(int $id, string $fecha_pago, ?float $importe_euros = null): bool
    {
        $db   = BD::getConexion();
        $stmt = $db->prepare("UPDATE cuotas SET pagada=1, fecha_pago=?, importe_euros=? WHERE id=?");
        return $stmt->execute([$fecha_pago, $importe_euros, $id]);
    }

    public static function delete(int $id): bool
    {
        $db   = BD::getConexion();
        $stmt = $db->prepare("DELETE FROM cuotas WHERE id=?");
        return $stmt->execute([$id]);
    }
}