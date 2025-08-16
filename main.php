<?php
/**
 * Main PHP Server Entry Point
 * 
 * This file serves as the main entry point for the authentication API server.
 * It can be used to run the server with custom configuration and routing.
 */

// Load environment variables using shared loader
require_once __DIR__ . '/api/env_loader.php';

// Load environment variables
$envPath = __DIR__ . '/.env';
if (!loadEnv($envPath)) {
    // If .env not found, use defaults
    $_ENV['PHP_TIMEZONE'] = 'UTC';
    $_ENV['PHP_DISPLAY_ERRORS'] = '1';
}

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', $_ENV['PHP_DISPLAY_ERRORS'] ?? 1);

// Set timezone
date_default_timezone_set($_ENV['PHP_TIMEZONE'] ?? 'UTC');

// Set headers for API responses
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

// Get the request URI
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);

// Remove leading slash and get the endpoint
$endpoint = ltrim($path, '/');

// Route the request to appropriate API endpoint
switch ($endpoint) {
    case 'api/signup.php':
        // Include and execute signup logic
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle JSON request body
            $input = file_get_contents('php://input');
            if (!empty($input)) {
                $json_data = json_decode($input, true);
                if ($json_data) {
                    // Set POST data from JSON for compatibility with existing signup.php
                    $_POST = $json_data;
                }
            }
            require_once 'api/signup.php';
        } else {
            http_response_code(405);
            echo json_encode([
                "status" => "error",
                "message" => "Only POST method is allowed for signup"
            ]);
        }
        break;
        
    case 'api/signin.php':
        // Include and execute signin logic
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle JSON request body
            $input = file_get_contents('php://input');
            if (!empty($input)) {
                $json_data = json_decode($input, true);
                if ($json_data) {
                    // Set POST data from JSON for compatibility with existing signin.php
                    $_POST = $json_data;
                }
            }
            require_once 'api/signin.php';
        } else {
            http_response_code(405);
            echo json_encode([
                "status" => "error",
                "message" => "Only POST method is allowed for signin"
            ]);
        }
        break;
        
    case 'api/users.php':
        // Get all users list
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require_once 'api/users.php';
        } else {
            http_response_code(405);
            echo json_encode([
                "status" => "error",
                "message" => "Only GET method is allowed for users list"
            ]);
        }
        break;
        
    case 'api/db.php':
        // Database connection test endpoint
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            try {
                require_once 'api/db.php';
                $pdo = getDbConnection();
                
                // Test query
                $stmt = $pdo->query("SELECT COUNT(*) as user_count FROM info");
                $result = $stmt->fetch();
                
                echo json_encode([
                    "status" => "success",
                    "message" => "Database connection successful",
                    "user_count" => $result['user_count'],
                    "timestamp" => date('Y-m-d H:i:s')
                ]);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode([
                    "status" => "error",
                    "message" => "Database connection failed: " . $e->getMessage()
                ]);
            }
        } else {
            http_response_code(405);
            echo json_encode([
                "status" => "error",
                "message" => "Only GET method is allowed for database test"
            ]);
        }
        break;
        
    case '':
    case 'index.php':
        // Root endpoint - API information
        echo json_encode([
            "status" => "success",
            "message" => "PHP Authentication API Server",
            "version" => "1.0.0",
            "endpoints" => [
                "POST /api/signup.php" => "User registration",
                "POST /api/signin.php" => "User authentication",
                "GET /api/users.php" => "Get all users list",
                "GET /api/db.php" => "Database connection test"
            ],
            "timestamp" => date('Y-m-d H:i:s'),
            "server_info" => [
                "php_version" => PHP_VERSION,
                "server_software" => $_SERVER['SERVER_SOFTWARE'] ?? 'PHP Built-in Server'
            ]
        ]);
        break;
        
    default:
        // 404 Not Found
        http_response_code(404);
        echo json_encode([
            "status" => "error",
            "message" => "Endpoint not found: /$endpoint",
            "available_endpoints" => [
                "/" => "API information",
                "/api/signup.php" => "User registration",
                "/api/signin.php" => "User authentication",
                "/api/users.php" => "Get all users list",
                "/api/db.php" => "Database connection test"
            ]
        ]);
        break;
}

/**
 * Helper function to get server status
 */
function getServerStatus() {
    return [
        "status" => "running",
        "uptime" => "N/A", // Would need to implement uptime tracking
        "memory_usage" => memory_get_usage(true),
        "peak_memory" => memory_get_peak_usage(true),
        "php_version" => PHP_VERSION,
        "extensions" => get_loaded_extensions()
    ];
}

/**
 * Helper function to validate request method
 */
function validateMethod($allowed_methods) {
    if (!in_array($_SERVER['REQUEST_METHOD'], $allowed_methods)) {
        http_response_code(405);
        echo json_encode([
            "status" => "error",
            "message" => "Method not allowed. Allowed methods: " . implode(', ', $allowed_methods)
        ]);
        exit;
    }
}

/**
 * Helper function to get request data
 */
function getRequestData() {
    $input = file_get_contents('php://input');
    $data = [];
    
    if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
        $data = json_decode($input, true) ?? [];
    } else {
        $data = $_POST;
    }
    
    return $data;
}
?>
