<?php
// db/Database.php - Singleton PDO instance
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $cfg = require __DIR__ . '/config.php';
        $host = $cfg['host'] ?? '127.0.0.1';
        $db   = $cfg['dbname'] ?? 'donation_db';
        $user = $cfg['user'] ?? 'root';
        $pass = $cfg['pass'] ?? '';
        $dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";
        try {
            $this->pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            file_put_contents(__DIR__ . '/../backend_error.log', date('c') . " DB conn error: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
            throw $e;
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }
}
?>