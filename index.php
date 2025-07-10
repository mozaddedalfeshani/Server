<?php
// Simple GET API for testing

// Include MongoDB library (make sure to install via Composer)
require_once 'vendor/autoload.php';

// Enable CORS for API access
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// MongoDB connection
try {
    $mongoClient = new MongoDB\Client("mongodb://localhost:27017");
    $database = $mongoClient->selectDatabase('muradian_backend');
    $usersCollection = $database->selectCollection('users');
} catch (Exception $e) {
    error_log('MongoDB connection failed: ' . $e->getMessage());
}

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Get the request URI and method
$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($request_uri, PHP_URL_PATH); // base url from path you written in browser

// Handle different routes
switch ($path) {
    case '/':
        $data = [
            'message' => 'hello i am muradian backend',
            'status' => 'success',
            'available_routes' => ['/hasnat', '/murad', '/juna', '/signup']
        ];
        break;


    case '/signup':
        if ($request_method === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            
            // Validate input data
            if (empty($input)) {
                http_response_code(400);
                $data = [
                    'error' => 'No data provided',
                    'status' => 'error'
                ];
                break;
            }
            
            try {
                // Add timestamp to user data
                $input['created_at'] = new MongoDB\BSON\UTCDateTime();
                $input['updated_at'] = new MongoDB\BSON\UTCDateTime();
                
                // Insert user data into MongoDB
                $result = $usersCollection->insertOne($input);
                
                $data = [
                    'message' => 'User registered successfully',
                    'user_id' => (string)$result->getInsertedId(),
                    'data' => $input,
                    'status' => 'success'
                ];
                
                // Log the information to console
                error_log('User Registration Data: ' . print_r($input, true));
                error_log('MongoDB Insert ID: ' . $result->getInsertedId());
                
            } catch (Exception $e) {
                http_response_code(500);
                $data = [
                    'error' => 'Failed to register user: ' . $e->getMessage(),
                    'status' => 'error'
                ];
                error_log('MongoDB Insert Error: ' . $e->getMessage());
            }
        } else {
            $data = [
                'message' => 'Send POST request to register',
                'required_method' => 'POST',
                'endpoint' => '/signup',
                'status' => 'info'
            ];
        }
        break;

    default:
        http_response_code(404);
        $data = [
            'error' => 'Route not found',
            'status' => 'error'
        ];
        break;
}

// Return the data as JSON
echo json_encode($data, JSON_PRETTY_PRINT);
?> 