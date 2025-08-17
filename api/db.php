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

// Load environment variables using shared loader
require_once __DIR__ . '/env_loader.php';

// Load environment variables
$envPath = __DIR__ . '/../.env';
if (!loadEnv($envPath)) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Environment file (.env) not found"
    ]);
    exit;
}

// Get database connection string from environment
$connectionString = getenv('DATABASE_URL');

if (!$connectionString) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection string not found in environment variables (DATABASE_URL)"
    ]);
    exit;
}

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

        // Derive Neon endpoint ID from host for clients without SNI (libpq issue)
        // Neon requires passing endpoint ID via options when SNI isn't supported
        $hostFirstLabel = explode('.', $host)[0] ?? '';
        // Remove optional '-pooler' suffix if present
        $endpointId = str_ends_with($hostFirstLabel, '-pooler')
            ? substr($hostFirstLabel, 0, -strlen('-pooler'))
            : $hostFirstLabel;
        
        // Build PDO connection string with Neon endpoint option for non-SNI clients
        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require;options=endpoint=$endpointId";
        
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
            pass VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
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
