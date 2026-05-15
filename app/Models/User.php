<?php
namespace App\Models;

use PDO;

class User {

    public static function all() {
        $db = BD::getConexion();
        $stmt = $db->query("SELECT * FROM usuarios ORDER BY nombre ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function operarios() {
        $db = BD::getConexion();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE rol = 'O' ORDER BY nombre ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = BD::getConexion();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function findByUser($usuario) {
        $db = BD::getConexion();

        // Busca primero en usuarios
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->execute([$usuario]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($u) return $u;

        // Si no encuentra, busca en empleados
        $stmt = $db->prepare("SELECT *, tipo AS rol FROM empleados WHERE usuario = ? AND activo = 1");
        $stmt->execute([$usuario]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function verifyPassword($usuario, $password) {
        $u = self::findByUser($usuario);
        if (!$u) return false;
        // bcrypt (empleados nuevos)
        if (password_verify($password, $u['password'])) return $u;
        // texto plano (tabla usuarios original)
        if ($u['password'] === $password) return $u;
        return false;
    }

    public static function insert($data) {
        $db = BD::getConexion();
        $stmt = $db->prepare(
            "INSERT INTO usuarios (usuario, nombre, password, rol)
             VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['usuario'],
            $data['nombre'],
            $data['password'],
            $data['rol'],
        ]);
    }

    public static function update($id, $data) {
        $db = BD::getConexion();
        if (!empty($data['password'])) {
            $stmt = $db->prepare(
                "UPDATE usuarios SET usuario=?, nombre=?, rol=?, password=? WHERE id=?"
            );
            return $stmt->execute([
                $data['usuario'], $data['nombre'], $data['rol'],
                $data['password'], $id
            ]);
        } else {
            $stmt = $db->prepare(
                "UPDATE usuarios SET usuario=?, nombre=?, rol=? WHERE id=?"
            );
            return $stmt->execute([
                $data['usuario'], $data['nombre'], $data['rol'], $id
            ]);
        }
    }

    public static function updatePropios($id, $data) {
        $db = BD::getConexion();
        $stmt = $db->prepare("UPDATE usuarios SET nombre=? WHERE id=?");
        return $stmt->execute([$data['nombre'], $id]);
    }

    public static function setRememberToken($id, $token) {
        $db = BD::getConexion();
        $stmt = $db->prepare("UPDATE usuarios SET remember_token = ? WHERE id = ?");
        $stmt->execute([$token, $id]);
    }

    public static function clearRememberToken($id) {
        $db = BD::getConexion();
        $stmt = $db->prepare("UPDATE usuarios SET remember_token = NULL WHERE id = ?");
        $stmt->execute([$id]);
    }

    public static function findByRememberToken($id, $token) {
        $db = BD::getConexion();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ? AND remember_token = ?");
        $stmt->execute([$id, $token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}