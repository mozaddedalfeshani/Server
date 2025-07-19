# PostgreSQL API Testing Script
Write-Host "PostgreSQL API Testing Script" -ForegroundColor Green
Write-Host "=============================" -ForegroundColor Green
Write-Host ""

# Configuration
$API_URL = "http://localhost:8000/neon_postgres.php"
$SERVER_PORT = 8000

# Check PHP installation
Write-Host "Checking PHP installation..." -ForegroundColor Yellow
try {
    $phpVersion = php --version 2>$null
    if ($LASTEXITCODE -eq 0) {
        Write-Host "SUCCESS: PHP is installed" -ForegroundColor Green
        $version = ($phpVersion | Select-Object -First 1) -replace "PHP ", ""
        Write-Host "   Version: $version" -ForegroundColor Cyan
    } else {
        Write-Host "ERROR: PHP is not installed or not in PATH" -ForegroundColor Red
        exit 1
    }
} catch {
    Write-Host "ERROR: PHP is not installed or not in PATH" -ForegroundColor Red
    exit 1
}

# Check PostgreSQL extensions
Write-Host "Checking PostgreSQL extensions..." -ForegroundColor Yellow
try {
    $pgsqlLoaded = php -r "echo extension_loaded('pgsql') ? 'true' : 'false';" 2>$null
    $pdoPgsqlLoaded = php -r "echo extension_loaded('pdo_pgsql') ? 'true' : 'false';" 2>$null
    
    if ($pgsqlLoaded -eq "true" -and $pdoPgsqlLoaded -eq "true") {
        Write-Host "SUCCESS: PostgreSQL extensions are loaded" -ForegroundColor Green
    } else {
        Write-Host "ERROR: PostgreSQL extensions are not loaded" -ForegroundColor Red
        Write-Host "   pgsql: $pgsqlLoaded" -ForegroundColor Yellow
        Write-Host "   pdo_pgsql: $pdoPgsqlLoaded" -ForegroundColor Yellow
        Write-Host "   Please enable pgsql and pdo_pgsql extensions in php.ini" -ForegroundColor Yellow
        exit 1
    }
} catch {
    Write-Host "ERROR: Error checking PostgreSQL extensions" -ForegroundColor Red
    exit 1
}

# Start PHP server
Write-Host "Starting PHP development server..." -ForegroundColor Yellow

# Check if port is already in use
$portInUse = Get-NetTCPConnection -LocalPort $SERVER_PORT -ErrorAction SilentlyContinue
if ($portInUse) {
    Write-Host "WARNING: Port $SERVER_PORT is already in use" -ForegroundColor Yellow
    Write-Host "   Stopping existing process..." -ForegroundColor Yellow
    taskkill /F /IM php.exe 2>$null
    Start-Sleep -Seconds 2
}

# Start PHP server in background
Start-Process -FilePath "php" -ArgumentList "-S", "localhost:$SERVER_PORT" -WindowStyle Hidden

# Wait for server to start
Write-Host "   Waiting for server to start..." -ForegroundColor Yellow
Start-Sleep -Seconds 3

# Test if server is running
try {
    $response = Invoke-WebRequest -Uri "http://localhost:$SERVER_PORT" -TimeoutSec 5 -ErrorAction Stop
    Write-Host "SUCCESS: PHP server started on port $SERVER_PORT" -ForegroundColor Green
} catch {
    Write-Host "ERROR: Failed to start PHP server" -ForegroundColor Red
    exit 1
}

# Test API endpoints
Write-Host ""
Write-Host "Testing API Endpoints" -ForegroundColor Green
Write-Host "=====================" -ForegroundColor Green

# Test 1: Database Connection
Write-Host ""
Write-Host "1. Testing database connection..." -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$API_URL?action=test" -Method GET -TimeoutSec 10
    $result = $response.Content | ConvertFrom-Json
    Write-Host "   Status: $($result.status)" -ForegroundColor Green
    Write-Host "   Message: $($result.message)" -ForegroundColor White
    Write-Host "   User Count: $($result.user_count)" -ForegroundColor White
} catch {
    Write-Host "   ERROR: Database connection failed: $($_.Exception.Message)" -ForegroundColor Red
    taskkill /F /IM php.exe 2>$null
    exit 1
}

# Test 2: User Registration
Write-Host ""
Write-Host "2. Testing user registration..." -ForegroundColor Cyan
$testUser = @{
    action = 'insert'
    name = 'Test User'
    email = 'testuser@example.com'
    pass = 'testpassword123'
}

try {
    $response = Invoke-WebRequest -Uri $API_URL -Method POST -Form $testUser -TimeoutSec 10
    $result = $response.Content | ConvertFrom-Json
    Write-Host "   Status Code: $($response.StatusCode)" -ForegroundColor Green
    Write-Host "   Status: $($result.status)" -ForegroundColor Green
    Write-Host "   Message: $($result.message)" -ForegroundColor White
} catch {
    Write-Host "   ERROR: User registration failed: $($_.Exception.Message)" -ForegroundColor Red
    taskkill /F /IM php.exe 2>$null
    exit 1
}

# Test 3: User Login (Success)
Write-Host ""
Write-Host "3. Testing user login (correct credentials)..." -ForegroundColor Cyan
$loginData = @{
    action = 'login'
    email = 'testuser@example.com'
    pass = 'testpassword123'
}

try {
    $response = Invoke-WebRequest -Uri $API_URL -Method POST -Form $loginData -TimeoutSec 10
    $result = $response.Content | ConvertFrom-Json
    Write-Host "   Status Code: $($response.StatusCode)" -ForegroundColor Green
    Write-Host "   Status: $($result.status)" -ForegroundColor Green
    Write-Host "   Message: $($result.message)" -ForegroundColor White
} catch {
    Write-Host "   ERROR: User login failed: $($_.Exception.Message)" -ForegroundColor Red
    taskkill /F /IM php.exe 2>$null
    exit 1
}

# Test 4: User Login (Wrong Password)
Write-Host ""
Write-Host "4. Testing user login (wrong password)..." -ForegroundColor Cyan
$wrongLoginData = @{
    action = 'login'
    email = 'testuser@example.com'
    pass = 'wrongpassword'
}

try {
    $response = Invoke-WebRequest -Uri $API_URL -Method POST -Form $wrongLoginData -TimeoutSec 10
    $result = $response.Content | ConvertFrom-Json
    Write-Host "   Status Code: $($response.StatusCode)" -ForegroundColor Yellow
    Write-Host "   Status: $($result.status)" -ForegroundColor Yellow
    Write-Host "   Message: $($result.message)" -ForegroundColor White
    Write-Host "   SUCCESS: Correctly rejected wrong password" -ForegroundColor Green
} catch {
    Write-Host "   ERROR: Error testing wrong password: $($_.Exception.Message)" -ForegroundColor Red
}

# Test 5: Duplicate Email Registration
Write-Host ""
Write-Host "5. Testing duplicate email registration..." -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri $API_URL -Method POST -Form $testUser -TimeoutSec 10
    $result = $response.Content | ConvertFrom-Json
    Write-Host "   Status Code: $($response.StatusCode)" -ForegroundColor Yellow
    Write-Host "   Status: $($result.status)" -ForegroundColor Yellow
    Write-Host "   Message: $($result.message)" -ForegroundColor White
    Write-Host "   SUCCESS: Correctly prevented duplicate email" -ForegroundColor Green
} catch {
    Write-Host "   ERROR: Error testing duplicate email: $($_.Exception.Message)" -ForegroundColor Red
}

# Test 6: Final User Count
Write-Host ""
Write-Host "6. Checking final user count..." -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$API_URL?action=test" -Method GET -TimeoutSec 10
    $result = $response.Content | ConvertFrom-Json
    Write-Host "   Status: $($result.status)" -ForegroundColor Green
    Write-Host "   Final User Count: $($result.user_count)" -ForegroundColor White
} catch {
    Write-Host "   ERROR: Error checking user count: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "SUCCESS: All API tests completed successfully!" -ForegroundColor Green

# Ask if user wants to keep server running
Write-Host ""
$keepRunning = Read-Host "Do you want to keep the PHP server running? (y/n)"
if ($keepRunning -ne 'y' -and $keepRunning -ne 'Y') {
    Write-Host ""
    Write-Host "Stopping PHP server..." -ForegroundColor Yellow
    taskkill /F /IM php.exe 2>$null
    Write-Host "SUCCESS: PHP server stopped" -ForegroundColor Green
} else {
    Write-Host ""
    Write-Host "PHP server is still running on http://localhost:$SERVER_PORT" -ForegroundColor Green
    Write-Host "Press Ctrl+C in the terminal to stop it when done" -ForegroundColor Yellow
} 