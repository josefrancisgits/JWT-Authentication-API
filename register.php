<?php
// api/register.php
// POST /api/register
// Body (JSON): { "username": "...", "email": "...", "password": "..." }

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/User.php';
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

$username = trim($body["username"] ?? "");
$email    = trim($body["email"]    ?? "");
$password = trim($body["password"] ?? "");

// ── Validation ──────────────────────────────────────────────
if (empty($username) || empty($email) || empty($password)) {
    Response::error("Username, email, and password are required.", 422);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    Response::error("Invalid email format.", 422);
}

if (strlen($password) < 6) {
    Response::error("Password must be at least 6 characters.", 422);
}

if (strlen($username) < 3) {
    Response::error("Username must be at least 3 characters.", 422);
}

// ── Register ─────────────────────────────────────────────────
$db   = new Database();
$conn = $db->getConnection();
$user = new User($conn);

$result = $user->register($username, $email, $password);

if (!$result["success"]) {
    Response::error($result["message"], 409);
}

Response::success(
    "User registered successfully.",
    [
        "user" => [
            "id"       => $result["id"],
            "username" => $username,
            "email"    => $email,
        ]
    ],
    201
);
