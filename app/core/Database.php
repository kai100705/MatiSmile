<?php
// PATTERN: Creational - Singleton.
// Only one PDO connection exists for the whole request. Everyone asks Database::get() for it.
final class Database {
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct() {
        $c = require BASE_PATH . '/config/db.php';
        try {
            $this->pdo = new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Cannot connect to the database. Check config/db.php and make sure MySQL is running.');
        }
    }
    private function __clone() {}

    public static function instance(): Database { return self::$instance ??= new Database(); }
    public static function get(): PDO { return self::instance()->pdo; }
}
