@echo off
echo ========================================
echo   Quick PostgreSQL API Test
echo ========================================
echo.

echo Starting PHP server...
start /B php -S localhost:8000 >nul 2>&1

echo Waiting for server to start...
timeout /t 3 /nobreak >nul

echo.
echo Testing database connection...
curl -s -X GET "http://localhost:8000/neon_postgres.php?action=test"

echo.
echo.
echo Testing user registration...
curl -s -X POST "http://localhost:8000/neon_postgres.php" -d "action=insert&name=Quick Test User&email=quicktest@example.com&pass=quickpass123"

echo.
echo.
echo Testing user login...
curl -s -X POST "http://localhost:8000/neon_postgres.php" -d "action=login&email=quicktest@example.com&pass=quickpass123"

echo.
echo.
echo Final user count...
curl -s -X GET "http://localhost:8000/neon_postgres.php?action=test"

echo.
echo.
echo Stopping server...
taskkill /F /IM php.exe >nul 2>&1

echo.
echo ========================================
echo   Test Complete!
echo ========================================
pause 