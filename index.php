<?php
// index.php  –  Front controller / router

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit();
}

// Strip query string and leading slash
$uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$uri = rtrim(ltrim($uri, "/"), "/");

// Remove a common sub-folder prefix when running inside htdocs/jwt-auth-api
$prefix = "jwt-auth-api";
if (str_starts_with($uri, $prefix)) {
    $uri = ltrim(substr($uri, strlen($prefix)), "/");
}

$routes = [
    "api/register"  => __DIR__ . "/api/register.php",
    "api/login"     => __DIR__ . "/api/login.php",
    "api/protected" => __DIR__ . "/api/protected.php",
    "api/logout"    => __DIR__ . "/api/logout.php",
];

if (isset($routes[$uri])) {
    require $routes[$uri];
} else {
    http_response_code(404);
    echo json_encode([
        "status"  => "error",
        "message" => "Route not found: /{$uri}",
        "available_routes" => [
            "POST /api/register"  => "Register a new user",
            "POST /api/login"     => "Login and receive JWT",
            "GET  /api/protected" => "Access protected resource (Bearer token required)",
            "POST /api/logout"    => "Logout and invalidate token",
        ]
    ], JSON_PRETTY_PRINT);
}
