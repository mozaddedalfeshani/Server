#!/usr/bin/env pwsh

# Clean up workspace by removing unused files
$filesToRemove = @(
    "db.connection.php",
    "enable_pgsql.php",
    "enable_pgsql_ext.bat",
    "fix_pgsql_driver.php",
    "neon_postgres.php",
    "servertest.php",
    "setup_new_machine.bat",
    "setup_new_machine.ps1",
    "start_server_with_local_ini.bat",
    "test_api_simple.ps1",
    "test_postgres_connection.php",
    "test_signin.html",
    "test_signup.html"
)

Write-Host "Cleaning up workspace by removing unused files..." -ForegroundColor Yellow
foreach ($file in $filesToRemove) {
    $filePath = Join-Path -Path (Get-Location) -ChildPath $file
    if (Test-Path $filePath) {
        Remove-Item -Path $filePath -Force
        Write-Host "Removed: $file" -ForegroundColor Green
    } else {
        Write-Host "File not found: $file" -ForegroundColor Red
    }
}

Write-Host "`nCleanup completed!" -ForegroundColor Green
Write-Host "The workspace now contains only the necessary API files." -ForegroundColor Green
