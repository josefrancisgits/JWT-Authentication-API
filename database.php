<?php
// config/database.php

class Database {
    private string $host     = "localhost";
    private string $db_name  = "jwt_auth_db";
    private string $username = "root";
    private string $password = "Gahuy117118";          // Change to your MySQL password
    private ?PDO   $conn     = null;

    public function getConnection(): PDO {
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                "status"  => "error",
                "message" => "Database connection failed: " . $e->getMessage()
            ]);
            exit();
        }

        return $this->conn;
    }
}
