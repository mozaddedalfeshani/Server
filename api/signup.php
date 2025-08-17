<?php
// Signup API endpoint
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
$name = $_POST['name'] ?? null;
$email = $_POST['email'] ?? null;
$pass = $_POST['pass'] ?? null;

// Validate required fields
if (!$name || !$email || !$pass) {
 
    http_response_code(400);
    echo json_encode([
        "status" => "error", 
        "message" => "All fields (name, email, pass) are required. ",
    ]);
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        "status" => "error", 
        "message" => "Invalid email format."
    ]);
    exit;
}

// Validate password strength (at least 8 characters)
if (strlen($pass) < 8) {
    http_response_code(400);
    echo json_encode([
        "status" => "error", 
        "message" => "Password must be at least 8 characters long."
    ]);
    exit;
}

try {
    $pdo = getDbConnection();
    
    // Check if email already exists
    $checkStmt = $pdo->prepare("SELECT email FROM info WHERE email = ?");
    $checkStmt->execute([$email]);
    
    if ($checkStmt->rowCount() > 0) {
        http_response_code(409);
        echo json_encode([
            "status" => "error", 
            "message" => "Email already exists."
        ]);
        exit;
    }
    
    // Hash password and insert
    $hashedPass = password_hash($pass, PASSWORD_DEFAULT);
    $insertStmt = $pdo->prepare("INSERT INTO info (name, email, pass) VALUES (?, ?, ?)");
    $insertStmt->execute([$name, $email, $hashedPass]);
    
    http_response_code(201);
    echo json_encode([
        "status" => "success", 
        "message" => "User registered successfully."
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error", 
        "message" => "Registration failed: " . $e->getMessage()
    ]);
} finally {
    // Close database connection
    $pdo = null;
}
?>


