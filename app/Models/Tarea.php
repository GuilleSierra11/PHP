<?php
namespace App\Models;

use PDO;

class Tarea {

    public static function all() {
        $db = BD::getConexion();
        $sql = "SELECT t.*, e.nombre AS operario_nombre, c.nombre AS cliente_nombre
                FROM tareas t
                LEFT JOIN empleados e ON e.id = t.operario_id
                LEFT JOIN clientes c ON c.id = t.cliente_id
                ORDER BY t.fecha_realizacion DESC";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Solo las tareas del operario logueado
    public static function porOperario($operario_id) {
        $db = BD::getConexion();
        $stmt = $db->prepare(
            "SELECT t.*, e.nombre AS operario_nombre, c.nombre AS cliente_nombre
             FROM tareas t
             LEFT JOIN empleados e ON e.id = t.operario_id
             LEFT JOIN clientes c ON c.id = t.cliente_id
             WHERE t.operario_id = ?
             ORDER BY t.fecha_realizacion DESC"
        );
        $stmt->execute([$operario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = BD::getConexion();
        $stmt = $db->prepare(
            "SELECT t.*, e.nombre AS operario_nombre, c.nombre AS cliente_nombre
             FROM tareas t
             LEFT JOIN empleados e ON e.id = t.operario_id
             LEFT JOIN clientes c ON c.id = t.cliente_id
             WHERE t.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function insert($data) {
        $db = BD::getConexion();

        $sql = "INSERT INTO tareas 
            (cliente_id, nif, persona_contacto, telefono, email, descripcion, direccion, 
             poblacion, codigo_postal, provincia, estado, operario_id, fecha_realizacion, 
             anotaciones_antes, origen)
        VALUES
            (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $db->prepare($sql);
        return $stmt->execute([
            $data['cliente_id']        ?? null,
            $data['nif']               ?? null,
            $data['persona_contacto'],
            $data['telefono']          ?? null,
            $data['email'],
            $data['descripcion'],
            $data['direccion']         ?? null,
            $data['poblacion']         ?? null,
            $data['codigo_postal']     ?? null,
            $data['provincia']         ?? null,
            $data['estado']            ?? 'P',
            $data['operario_id']       ?? null,
            $data['fecha_realizacion'] ?? null,
            $data['anotaciones_antes'] ?? null,
            $data['origen']            ?? 'admin',
        ]);
    }
}