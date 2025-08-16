@echo off
REM Run the PowerShell test script
powershell -ExecutionPolicy Bypass -File "%~dp0test_api.ps1"
pause
