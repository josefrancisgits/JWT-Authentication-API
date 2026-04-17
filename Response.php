<?php
// src/Response.php

class Response {

    public static function json(int $statusCode, array $body): void {
        http_response_code($statusCode);
        echo json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit();
    }

    public static function success(string $message, array $data = [], int $code = 200): void {
        self::json($code, array_merge([
            "status"  => "success",
            "message" => $message,
        ], $data));
    }

    public static function error(string $message, int $code = 400): void {
        self::json($code, [
            "status"  => "error",
            "message" => $message,
        ]);
    }

    public static function methodNotAllowed(): void {
        self::error("Method not allowed.", 405);
    }
}
