<?php
// src/User.php

class User {
    private PDO $conn;
    private string $table = "users";

    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }

    // -------------------------------------------------------
    // Register a new user
    // -------------------------------------------------------
    public function register(string $username, string $email, string $password): array {
        // Check for duplicate username or email
        $stmt = $this->conn->prepare(
            "SELECT id FROM {$this->table} WHERE username = :username OR email = :email LIMIT 1"
        );
        $stmt->execute([":username" => $username, ":email" => $email]);

        if ($stmt->rowCount() > 0) {
            return ["success" => false, "message" => "Username or email already exists."];
        }

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (username, email, password, created_at)
             VALUES (:username, :email, :password, NOW())"
        );

        $stmt->execute([
            ":username" => $username,
            ":email"    => $email,
            ":password" => $hashedPassword,
        ]);

        return [
            "success" => true,
            "id"      => (int) $this->conn->lastInsertId(),
        ];
    }

    // -------------------------------------------------------
    // Find user by username or email (for login)
    // -------------------------------------------------------
    public function findByUsernameOrEmail(string $identifier): ?array {
        $stmt = $this->conn->prepare(
            "SELECT id, username, email, password FROM {$this->table}
             WHERE username = :id OR email = :id LIMIT 1"
        );
        $stmt->execute([":id" => $identifier]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // -------------------------------------------------------
    // Find user by ID (for protected route)
    // -------------------------------------------------------
    public function findById(int $id): ?array {
        $stmt = $this->conn->prepare(
            "SELECT id, username, email, created_at FROM {$this->table} WHERE id = :id LIMIT 1"
        );
        $stmt->execute([":id" => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
