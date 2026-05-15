<?php
namespace App\Models;
use PDO;

class Provincias {

    public static function all() {
        $db = BD::getConexion();
        return $db->query("SELECT * FROM provincias ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = BD::getConexion();
        $stmt = $db->prepare("SELECT * FROM provincias WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}