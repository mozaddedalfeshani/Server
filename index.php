<?php
// API-based PHP Server
// This server provides multiple API endpoints with JSON responses

// Enable CORS for API access
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Get the request URI and method
$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];

// Remove query parameters from URI
$path = parse_url($request_uri, PHP_URL_PATH);

// API Response helper function
function sendResponse($data, $status_code = 200) {
    http_response_code($status_code);
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit();
}

// API Error response helper function
function sendError($message, $status_code = 400) {
    sendResponse(['error' => $message], $status_code);
}

// Handle different routes
switch ($path) {
    case '/':
        sendResponse([
            'message' => 'hello i am muradian backend',
            'status' => 'success',
            'timestamp' => date('Y-m-d H:i:s'),
            'endpoints' => [
                'GET /' => 'Welcome message',
                'GET /test' => 'Test endpoint',
                'GET /example' => 'Example endpoint',
                'GET /api/users' => 'Get users list',
                'GET /api/users/{id}' => 'Get specific user',
                'POST /api/users' => 'Create new user',
                'GET /api/status' => 'Server status',
                'GET /api/health' => 'Health check'
            ]
        ]);
        break;

    case '/test':
        sendResponse([
            'message' => 'Test endpoint working!',
            'status' => 'success',
            'data' => [
                'id' => 1,
                'name' => 'Test Item',
                'description' => 'This is a test response'
            ],
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        break;

    case '/example':
        sendResponse([
            'message' => 'Example API response',
            'status' => 'success',
            'examples' => [
                'string' => 'Hello World',
                'number' => 42,
                'boolean' => true,
                'array' => [1, 2, 3, 4, 5],
                'object' => [
                    'key1' => 'value1',
                    'key2' => 'value2'
                ]
            ],
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        break;

    case '/api/status':
        sendResponse([
            'status' => 'online',
            'server' => 'PHP API Server',
            'version' => '1.0.0',
            'uptime' => 'Running',
            'timestamp' => date('Y-m-d H:i:s'),
            'memory_usage' => memory_get_usage(true),
            'php_version' => PHP_VERSION
        ]);
        break;

    case '/api/health':
        sendResponse([
            'health' => 'OK',
            'status' => 'healthy',
            'checks' => [
                'database' => 'N/A',
                'cache' => 'N/A',
                'external_services' => 'N/A'
            ],
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        break;

    case '/api/users':
        if ($request_method === 'GET') {
            // Mock users data
            $users = [
                [
                    'id' => 1,
                    'name' => 'John Doe',
                    'email' => 'john@example.com',
                    'role' => 'user'
                ],
                [
                    'id' => 2,
                    'name' => 'Jane Smith',
                    'email' => 'jane@example.com',
                    'role' => 'admin'
                ],
                [
                    'id' => 3,
                    'name' => 'Bob Johnson',
                    'email' => 'bob@example.com',
                    'role' => 'user'
                ]
            ];
            sendResponse([
                'users' => $users,
                'total' => count($users),
                'status' => 'success'
            ]);
        } elseif ($request_method === 'POST') {
            // Get POST data
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                sendError('Invalid JSON data');
            }
            
            // Mock user creation
            $newUser = [
                'id' => rand(100, 999),
                'name' => $input['name'] ?? 'Unknown',
                'email' => $input['email'] ?? 'unknown@example.com',
                'role' => $input['role'] ?? 'user',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            sendResponse([
                'message' => 'User created successfully',
                'user' => $newUser,
                'status' => 'success'
            ], 201);
        } else {
            sendError('Method not allowed', 405);
        }
        break;

    default:
        // Check if it's a user ID endpoint
        if (preg_match('/^\/api\/users\/(\d+)$/', $path, $matches)) {
            $user_id = $matches[1];
            
            // Mock user data
            $users = [
                1 => ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com', 'role' => 'user'],
                2 => ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com', 'role' => 'admin'],
                3 => ['id' => 3, 'name' => 'Bob Johnson', 'email' => 'bob@example.com', 'role' => 'user']
            ];
            
            if (isset($users[$user_id])) {
                sendResponse([
                    'user' => $users[$user_id],
                    'status' => 'success'
                ]);
            } else {
                sendError('User not found', 404);
            }
        } else {
            sendError('Endpoint not found', 404);
        }
        break;
}
?> 