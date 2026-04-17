<?php
// api/protected.php
// GET /api/protected
// Header: Authorization: Bearer <token>

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/User.php';
require_once __DIR__ . '/../src/JWTHandler.php';
require_once __DIR__ . '/../src/TokenBlacklist.php';
require_once __DIR__ . '/../src/Response.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    Response::methodNotAllowed();
}

// ── Extract Bearer token ──────────────────────────────────────
$token = JWTHandler::getBearerToken();

if ($token === null) {
    Response::error("No token provided. Access denied.", 401);
}

// ── Validate token ────────────────────────────────────────────
$result = JWTHandler::validateToken($token);

if (!$result["valid"]) {
    Response::error($result["error"], 401);
}

// ── Check blacklist (logged-out tokens) ───────────────────────
$db        = new Database();
$conn      = $db->getConnection();
$blacklist = new TokenBlacklist($conn);

if ($blacklist->isBlacklisted($token)) {
    Response::error("Token has been invalidated. Please log in again.", 401);
}

// ── Fetch fresh user data ─────────────────────────────────────
$userId = (int) $result["data"]->data->id;
$user   = new User($conn);
$record = $user->findById($userId);

if ($record === null) {
    Response::error("User not found.", 404);
}

// ── Return protected resource ─────────────────────────────────
Response::success(
    "Access granted to protected route.",
    [
        "user" => [
            "id"         => $record["id"],
            "username"   => $record["username"],
            "email"      => $record["email"],
            "created_at" => $record["created_at"],
        ],
        "message" => "Welcome, {$record["username"]}! You are authenticated via JWT.",
    ]
);
