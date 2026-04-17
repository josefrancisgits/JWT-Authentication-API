<?php
// api/login.php
// POST /api/login
// Body (JSON): { "username": "...", "password": "..." }
//   (username can be either the username or the email)

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/jwt.php';
require_once __DIR__ . '/../src/User.php';
require_once __DIR__ . '/../src/JWTHandler.php';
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

// ── Parse request body ──────────────────────────────────────
$body = json_decode(file_get_contents("php://input"), true);

$identifier = trim($body["username"] ?? "");   // accepts username OR email
$password   = trim($body["password"] ?? "");

if (empty($identifier) || empty($password)) {
    Response::error("Username/email and password are required.", 422);
}

// ── Look up user ─────────────────────────────────────────────
$db   = new Database();
$conn = $db->getConnection();
$user = new User($conn);

$record = $user->findByUsernameOrEmail($identifier);

if ($record === null || !password_verify($password, $record["password"])) {
    Response::error("Invalid credentials.", 401);
}

// ── Issue JWT ─────────────────────────────────────────────────
$token = JWTHandler::generateToken($record);

Response::success(
    "Login successful.",
    [
        "token"      => $token,
        "token_type" => "Bearer",
        "expires_in" => JWTConfig::EXPIRY_SECS,
        "user"       => [
            "id"       => $record["id"],
            "username" => $record["username"],
            "email"    => $record["email"],
        ]
    ]
);
