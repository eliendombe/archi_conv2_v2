<?php
namespace Core\Config;

use PDO;
use PDOException;

class Database
{
    private static $instance = null;
    private $pdo;

    private $host = 'localhost';
    private $db_name = 'test_db'; // Change this
    private $username = 'root';
    private $password = '';

    private function __construct()
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $this->pdo = new PDO($dsn, $this->username, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die("Database Connection Error: " . $e->getMessage());
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function query($sql, $params = [])
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function prepare($sql)
    {
        return $this->pdo->prepare($sql);
    }
    
    public function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }
}
