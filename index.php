<?php
// Pure API Server with 3 endpoints: GET, POST, PUT

// Enable CORS for API access
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS');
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

// Simple data storage (in real app, this would be a database)
$data = [
    'message' => 'hello i am muradian backend',
    'users' => [
        ['id' => 1, 'name' => 'John', 'email' => 'john@example.com'],
        ['id' => 2, 'name' => 'Jane', 'email' => 'jane@example.com']
    ],
    'counter' => 0
];

// Handle different routes
switch ($path) {
    case '/':
        if ($request_method === 'GET') {
            sendResponse([
                'message' => $data['message'],
                'status' => 'success',
                'timestamp' => date('Y-m-d H:i:s'),
                'endpoints' => [
                    'GET /' => 'Get welcome message',
                    'POST /' => 'Create new data',
                    'PUT /' => 'Update existing data'
                ]
            ]);
        } elseif ($request_method === 'POST') {
            // Get POST data
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                sendError('Invalid JSON data');
            }
            
            // Create new data
            $newData = [
                'id' => time(),
                'data' => $input,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            sendResponse([
                'message' => 'Data created successfully',
                'data' => $newData,
                'status' => 'success'
            ], 201);
            
        } elseif ($request_method === 'PUT') {
            // Get PUT data
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                sendError('Invalid JSON data');
            }
            
            // Update existing data
            $data['message'] = $input['message'] ?? $data['message'];
            $data['counter'] = ($data['counter'] ?? 0) + 1;
            
            sendResponse([
                'message' => 'Data updated successfully',
                'data' => $data,
                'status' => 'success'
            ]);
            
        } else {
            sendError('Method not allowed', 405);
        }
        break;

    default:
        sendError('Endpoint not found', 404);
        break;
}
?> 