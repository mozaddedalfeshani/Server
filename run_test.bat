@echo off
echo ========================================
echo   PostgreSQL API Testing Script
echo ========================================
echo.
echo This script will test your PostgreSQL API
echo Make sure you have the following files in this directory:
echo   - neon_postgres.php
echo   - test_api.ps1
echo.
echo Press any key to continue...
pause >nul

powershell -ExecutionPolicy Bypass -File "test_api_final.ps1"

echo.
echo Press any key to exit...
pause >nul 