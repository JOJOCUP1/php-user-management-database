<?php
namespace App\Core;

use PDO;
use PDOException;

// Singleton pattern - one DB connection shared across the whole app
class Database {

    private static $instance = null;
    private $pdo;

    private function __construct() {
        $host   = 'localhost';
        $dbName = 'user_management';
        $user   = 'root';
        $pass   = '';

        try {
            $this->pdo = new PDO(
                "mysql:host=$host;dbname=$dbName;charset=utf8",
                $user,
                $pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getPdo(): PDO {
        return $this->pdo;
    }
}
