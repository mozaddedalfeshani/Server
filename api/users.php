<?php
// Users List API endpoint
require_once 'db.php';

// Accept only GET method for security
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Method Not Allowed
    echo json_encode([
        "status" => "error",
        "message" => "Only GET method is allowed"
    ]);
    exit;
}

try {
    $pdo = getDbConnection();
    
    // First check if created_at column exists
    $checkColumn = $pdo->query("SELECT column_name FROM information_schema.columns WHERE table_name = 'info' AND column_name = 'created_at'");
    $hasCreatedAt = $checkColumn->rowCount() > 0;
    
    if ($hasCreatedAt) {
        // Query to get all users with created_at
        $stmt = $pdo->prepare("SELECT id, name, email, created_at FROM info ORDER BY id ASC");
    } else {
        // Query to get all users without created_at (fallback for existing tables)
        $stmt = $pdo->prepare("SELECT id, name, email FROM info ORDER BY id ASC");
    }
    
    $stmt->execute();
    $users = $stmt->fetchAll();
    
    // Get total count
    $countStmt = $pdo->query("SELECT COUNT(*) as total FROM info");
    $totalCount = $countStmt->fetch()['total'];
    
    // Format response
    $response = [
        "status" => "success",
        "message" => "Users retrieved successfully",
        "total_users" => $totalCount,
        "users" => []
    ];
    
    // Add each user to the response (excluding sensitive data)
    foreach ($users as $user) {
        $userData = [
            "id" => $user['id'],
            "name" => $user['name'],
            "email" => $user['email']
        ];
        
        // Add created_at if it exists
        if ($hasCreatedAt && isset($user['created_at'])) {
            $userData['created_at'] = $user['created_at'];
        } else {
            $userData['created_at'] = 'N/A';
        }
        
        $response['users'][] = $userData;
    }
    
    http_response_code(200);
    echo json_encode($response);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Failed to retrieve users: " . $e->getMessage()
    ]);
} finally {
    // Close database connection
    $pdo = null;
}
?>
