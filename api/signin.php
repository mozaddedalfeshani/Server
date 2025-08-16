<?php
// Signin API endpoint
require_once 'db.php';

// Accept only POST method for security
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode([
        "status" => "error",
        "message" => "Only POST method is allowed"
    ]);
    exit;
}

// Get form data
$email = $_POST['email'] ?? null;
$pass = $_POST['pass'] ?? null;

// Validate required fields
if (!$email || !$pass) {
    http_response_code(400);
    echo json_encode([
        "status" => "error", 
        "message" => "Email and password are required."
    ]);
    exit;
}

try {
    $pdo = getDbConnection();
    
    // Query to get hashed password
    $stmt = $pdo->prepare("SELECT id, name, email, pass FROM info WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch();
        $hashedPassword = $row['pass'];
        
        if (password_verify($pass, $hashedPassword)) {
            // Don't include password in response
            unset($row['pass']);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Login successful.",
                "user" => $row
            ]);
        } else {
            http_response_code(401);
            echo json_encode([
                "status" => "error", 
                "message" => "Invalid email or password."
            ]);
        }
    } else {
        http_response_code(404);
        echo json_encode([
            "status" => "error", 
            "message" => "User not found."
        ]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error", 
        "message" => "Database error: " . $e->getMessage()
    ]);
} finally {
    // Close database connection
    $pdo = null;
}
?>
