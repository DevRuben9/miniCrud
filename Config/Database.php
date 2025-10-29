<?php
namespace Config;

use PDO;
use PDOException;

class Database {
    private static $instance = null;

    public static function getConnection() {
        try {
            self::$instance = new PDO('mysql:host=localhost;dbname=prueba3;charset=utf8', 'root', '');
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
        return self::$instance;
    }
}