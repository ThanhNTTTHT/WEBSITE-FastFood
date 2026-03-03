<?php
namespace BurgerTTT;

use PDO;
use PDOException;

class PDOFactory {
    public function create(array $config): PDO {
        $dsn = "mysql:host={$config['dbhost']};dbname={$config['dbname']};charset=utf8mb4";
        try {
            $pdo = new PDO($dsn, $config['dbuser'], $config['dbpass']);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            throw new PDOException("Database connection failed: " . $e->getMessage());
        }
    }
}
