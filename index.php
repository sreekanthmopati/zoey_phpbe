<?php

require_once __DIR__ . "/vendor/autoload.php";

/*
|--------------------------------------------------------------------------
| Load .env
|--------------------------------------------------------------------------
*/
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

/*
|--------------------------------------------------------------------------
| Headers
|--------------------------------------------------------------------------
*/
header("Content-Type: application/json");

$allowedOrigins = [
    // Production
    "https://zoeysemiconductors.com",
    "https://www.zoeysemiconductors.com",
    "https://careers.zoeysemiconductors.com",

    // Local Dev
    "http://localhost:3000",
    "http://localhost:5173",
    "http://localhost:5500",
    "http://127.0.0.1:5500"
];

if (isset($_SERVER['HTTP_ORIGIN']) && in_array($_SERVER['HTTP_ORIGIN'], $allowedOrigins)) {
    header("Access-Control-Allow-Origin: " . $_SERVER['HTTP_ORIGIN']);
}

header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

/*
|--------------------------------------------------------------------------
| Router Setup
|--------------------------------------------------------------------------
*/
require_once __DIR__ . "/core/Router.php";

$router = new Router();

require_once __DIR__ . "/routes/jobs.php";
require_once __DIR__ . "/routes/applications.php";

// Equivalent to app.get('/check')
$router->get("/check", function() {
    echo json_encode(["message" => "Hello, World!"]);
});

/*
|--------------------------------------------------------------------------
| Normalize URI (important for subfolder projects)
|--------------------------------------------------------------------------
*/
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove project folder name
$basePath = "/zoey-api";
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

$uri = rtrim($uri, "/");
if ($uri === "") {
    $uri = "/";
}

$router->resolve($_SERVER['REQUEST_METHOD'], $uri);