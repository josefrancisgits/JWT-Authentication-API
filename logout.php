<?php
// api/logout.php
// POST /api/logout
// Header: Authorization: Bearer <token>

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/JWTHandler.php';
require_once __DIR__ . '/../src/TokenBlacklist.php';
require_once __DIR__ . '/../src/Response.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    Response::methodNotAllowed();
}

// ── Extract token ─────────────────────────────────────────────
$token = JWTHandler::getBearerToken();

if ($token === null) {
    Response::error("No token provided.", 401);
}

// ── Validate token ────────────────────────────────────────────
$result = JWTHandler::validateToken($token);

if (!$result["valid"]) {
    Response::error($result["error"], 401);
}

// ── Blacklist token ───────────────────────────────────────────
$db        = new Database();
$conn      = $db->getConnection();
$blacklist = new TokenBlacklist($conn);

// Already logged out?
if ($blacklist->isBlacklisted($token)) {
    Response::error("Token is already invalidated.", 400);
}

$expiresAt = (int) $result["data"]->exp;
$blacklist->add($token, $expiresAt);
$blacklist->purgeExpired();   // housekeeping – remove expired rows

Response::success("Logged out successfully. Token has been invalidated.");
