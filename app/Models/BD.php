<?php
namespace App\Models;
use PDO;
/**
 * Clase BD - Singleton para conexión PDO
 */
class BD {
    private static $instancia = null;
    private $conexion;

    private function __construct() {
        $conf = include __DIR__ . '/../../config/BD.php';

        $dsn = "{$conf['driver']}:host={$conf['host']};dbname={$conf['dbname']};charset={$conf['charset']}";

        $this->conexion = new PDO($dsn, $conf['user'], $conf['password']);
        $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public static function getConexion() {
        if (self::$instancia === null) {
            self::$instancia = new BD();
        }
        return self::$instancia->conexion;
    }
}
