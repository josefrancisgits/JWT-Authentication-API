<?php
// src/TokenBlacklist.php

class TokenBlacklist {
    private PDO $conn;
    private string $table = "token_blacklist";

    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }

    /**
     * Add a token to the blacklist (on logout).
     */
    public function add(string $token, int $expiresAt): void {
        $stmt = $this->conn->prepare(
            "INSERT IGNORE INTO {$this->table} (token, expires_at)
             VALUES (:token, FROM_UNIXTIME(:expires_at))"
        );
        $stmt->execute([":token" => $token, ":expires_at" => $expiresAt]);
    }

    /**
     * Check whether a token has been blacklisted.
     */
    public function isBlacklisted(string $token): bool {
        $stmt = $this->conn->prepare(
            "SELECT id FROM {$this->table} WHERE token = :token LIMIT 1"
        );
        $stmt->execute([":token" => $token]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Remove expired tokens to keep the table clean (optional housekeeping).
     */
    public function purgeExpired(): void {
        $this->conn->exec("DELETE FROM {$this->table} WHERE expires_at < NOW()");
    }
}
