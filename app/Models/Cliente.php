<?php
/**
 * Modelo Cliente
 *
 * Gestiona la cartera de clientes de la empresa.
 *
 * @author  Tu Nombre
 * @version 1.0
 * @date    2025-12-01
 */
namespace App\Models;

use PDO;

class Cliente
{
    /**
     * Devuelve todos los clientes activos.
     *
     * @return array
     */
    public static function all(): array
    {
        $db  = BD::getConexion();
        $sql = "SELECT * FROM clientes WHERE activo = 1 ORDER BY nombre ASC";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Busca un cliente por ID.
     *
     * @param  int $id
     * @return array|false
     */
    public static function find(int $id)
    {
        $db   = BD::getConexion();
        $stmt = $db->prepare("SELECT * FROM clientes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Busca un cliente por CIF y teléfono (para autenticación de incidencias externas).
     *
     * @param  string $cif
     * @param  string $telefono
     * @return array|false
     */
    public static function findByCifTelefono(string $cif, string $telefono)
    {
        $db   = BD::getConexion();
        $stmt = $db->prepare("SELECT * FROM clientes WHERE cif = ? AND telefono = ? AND activo = 1");
        $stmt->execute([$cif, $telefono]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Inserta un nuevo cliente.
     *
     * @param  array $data
     * @return bool
     */
    public static function insert(array $data): bool
    {
        $db   = BD::getConexion();
        $stmt = $db->prepare(
            "INSERT INTO clientes (cif, nombre, telefono, correo, cuenta_corriente, pais, moneda, importe_cuota)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['cif'],
            $data['nombre'],
            $data['telefono']        ?? null,
            $data['correo']          ?? null,
            $data['cuenta_corriente'] ?? null,
            $data['pais']            ?? 'España',
            $data['moneda']          ?? 'EUR',
            $data['importe_cuota']   ?? 0,
        ]);
    }

    /**
     * Actualiza los datos de un cliente.
     *
     * @param  int   $id
     * @param  array $data
     * @return bool
     */
    public static function update(int $id, array $data): bool
    {
        $db   = BD::getConexion();
        $stmt = $db->prepare(
            "UPDATE clientes SET cif=?, nombre=?, telefono=?, correo=?, cuenta_corriente=?,
             pais=?, moneda=?, importe_cuota=? WHERE id=?"
        );
        return $stmt->execute([
            $data['cif'],
            $data['nombre'],
            $data['telefono']         ?? null,
            $data['correo']           ?? null,
            $data['cuenta_corriente'] ?? null,
            $data['pais']             ?? 'España',
            $data['moneda']           ?? 'EUR',
            $data['importe_cuota']    ?? 0,
            $id,
        ]);
    }

    /**
     * Da de baja (desactiva) un cliente.
     *
     * @param  int $id
     * @return bool
     */
    public static function baja(int $id): bool
    {
        $db   = BD::getConexion();
        $stmt = $db->prepare("UPDATE clientes SET activo = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}