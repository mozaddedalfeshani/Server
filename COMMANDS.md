# 🚀 Command Reference - PostgreSQL API Testing

## 📁 Essential Files (Keep These)

- `neon_postgres.php` - Main API file
- `test_api_final.ps1` - PowerShell testing script
- `run_test.bat` - Easy launcher
- `README.md` - Full documentation
- `QUICK_START.md` - Quick start guide
- `COMMANDS.md` - This file

## ⚡ How to Run

### Method 1: Double-Click (Easiest)

```bash
# Just double-click this file:
run_test.bat
```

### Method 2: PowerShell Commands

```powershell
# Option A: Run directly
powershell -ExecutionPolicy Bypass -File "test_api_final.ps1"

# Option B: Open PowerShell first, then run
.\test_api_final.ps1

# Option C: With admin privileges
Start-Process PowerShell -ArgumentList "-ExecutionPolicy Bypass -File test_api_final.ps1" -Verb RunAs
```

### Method 3: Manual Testing

```bash
# Start PHP server
php -S localhost:8000

# Test database connection
curl -X GET "http://localhost:8000/neon_postgres.php?action=test"

# Register a user
curl -X POST "http://localhost:8000/neon_postgres.php" -d "action=insert&name=Test User&email=test@example.com&pass=password123"

# Login
curl -X POST "http://localhost:8000/neon_postgres.php" -d "action=login&email=test@example.com&pass=password123"
```

### Method 4: PowerShell Manual Testing

```powershell
# Start PHP server
Start-Process php -ArgumentList "-S", "localhost:8000" -WindowStyle Hidden

# Test database connection
Invoke-WebRequest -Uri "http://localhost:8000/neon_postgres.php?action=test" -Method GET

# Register a user
$form = @{action='insert'; name='Test User'; email='test@example.com'; pass='password123'}
Invoke-WebRequest -Uri "http://localhost:8000/neon_postgres.php" -Method POST -Form $form

# Login
$form = @{action='login'; email='test@example.com'; pass='password123'}
Invoke-WebRequest -Uri "http://localhost:8000/neon_postgres.php" -Method POST -Form $form
```

## 🛑 Stop Server

```bash
# Stop PHP server
taskkill /F /IM php.exe

# Or in PowerShell
Stop-Process -Name php -Force
```

## 🔧 Troubleshooting Commands

### Check PHP Installation

```bash
php --version
```

### Check PostgreSQL Extensions

```bash
php -r "echo extension_loaded('pgsql') ? 'true' : 'false';"
php -r "echo extension_loaded('pdo_pgsql') ? 'true' : 'false';"
```

### Check Available PDO Drivers

```bash
php -r "print_r(PDO::getAvailableDrivers());"
```

### Check Port Usage

```bash
netstat -an | findstr :8000
```

### Check PHP Configuration

```bash
php --ini
```

## 📋 Quick Test Sequence

```powershell
# 1. Check prerequisites
php --version
php -r "echo extension_loaded('pgsql') ? 'true' : 'false';"

# 2. Start server
php -S localhost:8000

# 3. Test in new terminal
Invoke-WebRequest -Uri "http://localhost:8000/neon_postgres.php?action=test" -Method GET

# 4. Stop server
taskkill /F /IM php.exe
```

## 🎯 Recommended Usage

**For Other Users:**

1. Double-click `run_test.bat` ✅

**For Developers:**

1. `powershell -ExecutionPolicy Bypass -File "test_api_final.ps1"` ✅

**For Manual Testing:**

1. `php -S localhost:8000`
2. Use curl or Postman to test endpoints ✅

---

**That's it! Choose your preferred method and start testing!** 🚀
