@echo off
REM Test API using cURL commands

echo Testing API endpoints with cURL...
echo.

REM Test database connection
echo Testing database connection...
curl -X GET http://localhost:8000/api/test.php
echo.
echo.

REM Test signup endpoint
echo Testing signup endpoint...
set "email=user%RANDOM%@example.com"
echo Creating user with email: %email%
curl -X POST http://localhost:8000/api/signup.php -d "name=Test User&email=%email%&pass=password123"
echo.
echo.

REM Test signin endpoint
echo Testing signin endpoint...
curl -X POST http://localhost:8000/api/signin.php -d "email=%email%&pass=password123"
echo.
echo.

REM Test signin with wrong password
echo Testing signin with wrong password...
curl -X POST http://localhost:8000/api/signin.php -d "email=%email%&pass=wrongpassword"
echo.
echo.

REM Test duplicate signup
echo Testing duplicate signup...
curl -X POST http://localhost:8000/api/signup.php -d "name=Test User&email=%email%&pass=password123"
echo.
echo.

REM Check final user count
echo Checking final user count...
curl -X GET http://localhost:8000/api/test.php
echo.

echo All tests completed!
pause
