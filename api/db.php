<?php
// Database connection file
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Neon PostgreSQL connection string
$connectionString = 'postgresql://neondb_owner:npg_bFgKpxDUT25C@ep-sweet-fire-a1x5wt4h-pooler.ap-southeast-1.aws.neon.tech/neondb?sslmode=require&channel_binding=require';

function getDbConnection() {
    global $connectionString;
    
    try {
        // Parse the connection string
        $url = parse_url($connectionString);
        
        // Extract connection parameters
        $host = $url['host'];
        $port = $url['port'] ?? '5432';
        $dbname = ltrim($url['path'], '/');
        $user = $url['user'];
        $password = $url['pass'];
        
        // Build PDO connection string
        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";
        
        // Create PDO connection
        $pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
        
        // Create table if it doesn't exist
        $pdo->exec("CREATE TABLE IF NOT EXISTS info (
            id SERIAL PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            pass VARCHAR(255) NOT NULL
        )");
        
        return $pdo;
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            "status" => "error", 
            "message" => "Database connection failed: " . $e->getMessage()
        ]);
        exit;
    }
}
?>
