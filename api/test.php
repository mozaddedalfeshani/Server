<?php
// Test API endpoint to verify database connection
require_once 'db.php';

try {
    $pdo = getDbConnection();
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM info");
    $row = $stmt->fetch();
    
    echo json_encode([
        "status" => "success", 
        "message" => "Database connected successfully",
        "user_count" => $row['count']
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error", 
        "message" => "Database query failed: " . $e->getMessage()
    ]);
} finally {
    // Close database connection
    $pdo = null;
}
?>
