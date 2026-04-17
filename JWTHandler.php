<?php
// src/JWTHandler.php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/jwt.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;
use Firebase\JWT\BeforeValidException;

class JWTHandler {

    /**
     * Generate a signed JWT for the given user.
     */
    public static function generateToken(array $user): string {
        $issuedAt  = time();
        $expiresAt = $issuedAt + JWTConfig::EXPIRY_SECS;

        $payload = [
            "iss"  => JWTConfig::ISSUER,
            "aud"  => JWTConfig::AUDIENCE,
            "iat"  => $issuedAt,
            "exp"  => $expiresAt,
            "data" => [
                "id"       => $user["id"],
                "username" => $user["username"],
                "email"    => $user["email"],
            ]
        ];

        return JWT::encode($payload, JWTConfig::SECRET_KEY, JWTConfig::ALGORITHM);
    }

    /**
     * Validate and decode a JWT string.
     * Returns the decoded payload on success, or an error array on failure.
     */
    public static function validateToken(string $token): array {
        try {
            $decoded = JWT::decode($token, new Key(JWTConfig::SECRET_KEY, JWTConfig::ALGORITHM));
            return ["valid" => true, "data" => $decoded];
        } catch (ExpiredException $e) {
            return ["valid" => false, "error" => "Token has expired."];
        } catch (SignatureInvalidException $e) {
            return ["valid" => false, "error" => "Invalid token signature."];
        } catch (BeforeValidException $e) {
            return ["valid" => false, "error" => "Token is not yet valid."];
        } catch (Exception $e) {
            return ["valid" => false, "error" => "Invalid token: " . $e->getMessage()];
        }
    }

    /**
     * Extract a Bearer token from the Authorization header.
     */
    public static function getBearerToken(): ?string {
        $headers = null;

        if (isset($_SERVER["Authorization"])) {
            $headers = trim($_SERVER["Authorization"]);
        } elseif (isset($_SERVER["HTTP_AUTHORIZATION"])) {
            $headers = trim($_SERVER["HTTP_AUTHORIZATION"]);
        } elseif (function_exists("apache_request_headers")) {
            $requestHeaders = apache_request_headers();
            $requestHeaders = array_combine(
                array_map("ucwords", array_keys($requestHeaders)),
                array_values($requestHeaders)
            );
            if (isset($requestHeaders["Authorization"])) {
                $headers = trim($requestHeaders["Authorization"]);
            }
        }

        if ($headers !== null && preg_match("/Bearer\s(\S+)/", $headers, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
