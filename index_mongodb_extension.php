<?php
// Alternative MongoDB implementation without Composer
// Simple GET API for testing with MongoDB integration

// Enable CORS for API access
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// MongoDB connection using MongoDB extension (without Composer)
function connectToMongoDB() {
    try {
        $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");
        return $manager;
    } catch (Exception $e) {
        error_log('MongoDB connection failed: ' . $e->getMessage());
        return null;
    }
}

// Insert document into MongoDB
function insertUser($userData) {
    $manager = connectToMongoDB();
    if (!$manager) {
        throw new Exception('Could not connect to MongoDB');
    }
    
    // Add timestamps
    $userData['created_at'] = new MongoDB\BSON\UTCDateTime();
    $userData['updated_at'] = new MongoDB\BSON\UTCDateTime();
    
    $bulk = new MongoDB\Driver\BulkWrite;
    $insertedId = $bulk->insert($userData);
    
    $result = $manager->executeBulkWrite('muradian_backend.users', $bulk);
    
    return [
        'insertedId' => (string)$insertedId,
        'insertedCount' => $result->getInsertedCount()
    ];
}

// Get the request URI and method
$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($request_uri, PHP_URL_PATH);

// Handle different routes
switch ($path) {
    case '/':
        $data = [
            'message' => 'hello i am muradian backend',
            'status' => 'success',
            'available_routes' => ['/hasnat', '/murad', '/juna', '/signup'],
            'database' => 'MongoDB integrated'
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
                // Insert user data into MongoDB
                $result = insertUser($input);
                
                $data = [
                    'message' => 'User registered successfully',
                    'user_id' => $result['insertedId'],
                    'data' => $input,
                    'status' => 'success'
                ];
                
                // Log the information to console
                error_log('User Registration Data: ' . print_r($input, true));
                error_log('MongoDB Insert ID: ' . $result['insertedId']);
                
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
                'example_body' => [
                    'name' => 'John Doe',
                    'email' => 'john@example.com',
                    'password' => 'your_password'
                ],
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
