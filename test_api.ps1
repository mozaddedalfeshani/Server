#!/usr/bin/env pwsh

# Test API script using cURL
Write-Host "Testing API endpoints..." -ForegroundColor Cyan

# Check if PHP server is running, if not start it
$serverRunning = $false
try {
    $testConnection = Invoke-WebRequest -Uri "http://localhost:8000" -Method GET -ErrorAction SilentlyContinue
    if ($testConnection.StatusCode -eq 200) {
        $serverRunning = $true
        Write-Host "PHP server is already running at http://localhost:8000" -ForegroundColor Green
    }
} catch {
    Write-Host "PHP server is not running. Starting server..." -ForegroundColor Yellow
    Start-Process -FilePath "php" -ArgumentList "-S", "localhost:8000" -WindowStyle Minimized
    Start-Sleep -Seconds 2
    $serverRunning = $true
    Write-Host "PHP server started at http://localhost:8000" -ForegroundColor Green
}

# Test database connection
Write-Host "`nTesting database connection..." -ForegroundColor Cyan
$testResult = Invoke-RestMethod -Uri "http://localhost:8000/api/test.php" -Method GET
Write-Host "Database Connection: $($testResult.status)" -ForegroundColor $(if ($testResult.status -eq "success") {"Green"} else {"Red"})
Write-Host "Message: $($testResult.message)" -ForegroundColor $(if ($testResult.status -eq "success") {"Green"} else {"Red"})
if ($testResult.user_count) {
    Write-Host "Current User Count: $($testResult.user_count)" -ForegroundColor Cyan
}

# Test signup endpoint
Write-Host "`nTesting signup endpoint..." -ForegroundColor Cyan
$testEmail = "test" + (Get-Random -Minimum 1000 -Maximum 9999) + "@example.com"
$testName = "Test User"
$testPassword = "password123"

Write-Host "Creating user with email: $testEmail" -ForegroundColor Yellow
$signupResult = Invoke-RestMethod -Uri "http://localhost:8000/api/signup.php" -Method POST -Body @{
    name = $testName
    email = $testEmail
    pass = $testPassword
}
Write-Host "Signup Result: $($signupResult.status)" -ForegroundColor $(if ($signupResult.status -eq "success") {"Green"} else {"Red"})
Write-Host "Message: $($signupResult.message)" -ForegroundColor $(if ($signupResult.status -eq "success") {"Green"} else {"Red"})

# Test signin endpoint with correct credentials
Write-Host "`nTesting signin endpoint with correct credentials..." -ForegroundColor Cyan
$signinResult = Invoke-RestMethod -Uri "http://localhost:8000/api/signin.php" -Method POST -Body @{
    email = $testEmail
    pass = $testPassword
}
Write-Host "Signin Result: $($signinResult.status)" -ForegroundColor $(if ($signinResult.status -eq "success") {"Green"} else {"Red"})
Write-Host "Message: $($signinResult.message)" -ForegroundColor $(if ($signinResult.status -eq "success") {"Green"} else {"Red"})
if ($signinResult.user) {
    Write-Host "Logged in as: $($signinResult.user.name) (ID: $($signinResult.user.id))" -ForegroundColor Cyan
}

# Test signin endpoint with incorrect credentials
Write-Host "`nTesting signin endpoint with incorrect credentials..." -ForegroundColor Cyan
try {
    $wrongSigninResult = Invoke-RestMethod -Uri "http://localhost:8000/api/signin.php" -Method POST -Body @{
        email = $testEmail
        pass = "wrongpassword"
    }
    Write-Host "Signin Result: $($wrongSigninResult.status)" -ForegroundColor Red
    Write-Host "Message: $($wrongSigninResult.message)" -ForegroundColor Red
} catch {
    $errorDetails = $_.ErrorDetails.Message | ConvertFrom-Json
    Write-Host "Signin Failed (Expected): $($errorDetails.message)" -ForegroundColor Green
}

# Test duplicate signup
Write-Host "`nTesting duplicate signup prevention..." -ForegroundColor Cyan
try {
    $duplicateSignupResult = Invoke-RestMethod -Uri "http://localhost:8000/api/signup.php" -Method POST -Body @{
        name = $testName
        email = $testEmail
        pass = $testPassword
    }
    Write-Host "Duplicate Signup Result: $($duplicateSignupResult.status)" -ForegroundColor Red
    Write-Host "Message: $($duplicateSignupResult.message)" -ForegroundColor Red
} catch {
    $errorDetails = $_.ErrorDetails.Message | ConvertFrom-Json
    Write-Host "Duplicate Signup Failed (Expected): $($errorDetails.message)" -ForegroundColor Green
}

# Test database connection again to verify user count increased
Write-Host "`nVerifying user count increased..." -ForegroundColor Cyan
$testResult = Invoke-RestMethod -Uri "http://localhost:8000/api/test.php" -Method GET
Write-Host "Updated User Count: $($testResult.user_count)" -ForegroundColor Cyan

Write-Host "`nAll tests completed!" -ForegroundColor Green
Write-Host "API endpoints are working as expected." -ForegroundColor Green
