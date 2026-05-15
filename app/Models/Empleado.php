<?php
namespace App\Models;

use PDO;

class Empleado {

    public static function all() {
        $db = BD::getConexion();
        return $db->query("SELECT * FROM empleados ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function operarios() {
        $db   = BD::getConexion();
        $stmt = $db->prepare("SELECT * FROM empleados WHERE tipo = 'O' AND activo = 1 ORDER BY nombre ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db   = BD::getConexion();
        $stmt = $db->prepare("SELECT * FROM empleados WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function insert($data) {
        $db   = BD::getConexion();
        $stmt = $db->prepare(
            "INSERT INTO empleados (dni, usuario, nombre, correo, telefono, direccion, fecha_alta, tipo, password)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['dni'],
            $data['usuario'],
            $data['nombre'],
            $data['correo'],
            $data['telefono']   ?? null,
            $data['direccion']  ?? null,
            $data['fecha_alta'] ?? date('Y-m-d'),
            $data['tipo'],
            password_hash($data['password'], PASSWORD_BCRYPT),
        ]);
    }

    public static function update($id, $data) {
        $db = BD::getConexion();
        if (!empty($data['password'])) {
            $stmt = $db->prepare(
                "UPDATE empleados SET dni=?, usuario=?, nombre=?, correo=?, telefono=?,
                 direccion=?, fecha_alta=?, tipo=?, password=? WHERE id=?"
            );
            return $stmt->execute([
                $data['dni'], $data['usuario'], $data['nombre'], $data['correo'],
                $data['telefono'] ?? null, $data['direccion'] ?? null,
                $data['fecha_alta'], $data['tipo'],
                password_hash($data['password'], PASSWORD_BCRYPT), $id
            ]);
        } else {
            $stmt = $db->prepare(
                "UPDATE empleados SET dni=?, usuario=?, nombre=?, correo=?, telefono=?,
                 direccion=?, fecha_alta=?, tipo=? WHERE id=?"
            );
            return $stmt->execute([
                $data['dni'], $data['usuario'], $data['nombre'], $data['correo'],
                $data['telefono'] ?? null, $data['direccion'] ?? null,
                $data['fecha_alta'], $data['tipo'], $id
            ]);
        }
    }

    public static function baja($id) {
        $db   = BD::getConexion();
        $stmt = $db->prepare("UPDATE empleados SET activo = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function updatePropios($id, $data) {
        $db   = BD::getConexion();
        $stmt = $db->prepare("UPDATE empleados SET correo=?, fecha_alta=? WHERE id=?");
        return $stmt->execute([$data['correo'], $data['fecha_alta'], $id]);
    }
}