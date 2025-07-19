# 🚀 Quick Start Guide - PostgreSQL API Testing

## 📋 What You Need

1. **PHP 8.0+** with PostgreSQL extensions enabled
2. **PowerShell** (comes with Windows)
3. **Internet connection** (for Neon PostgreSQL database)

## ⚡ Super Quick Test

### Method 1: Double-Click (Easiest)

1. **Double-click** `run_test.bat`
2. **Follow the prompts** in the terminal
3. **Done!** ✅

### Method 2: PowerShell

1. **Right-click** in the folder → "Open PowerShell window here"
2. **Run:** `.\test_api_final.ps1`
3. **Done!** ✅

## 🔧 If You Get Errors

### "PHP not found"

- Install PHP and add to PATH
- Or use XAMPP/WAMP

### "PostgreSQL extensions not loaded"

- Edit `php.ini` file
- Remove `;` from these lines:
  ```ini
  extension=pgsql
  extension=pdo_pgsql
  ```

### "Port 8000 in use"

- The script will automatically fix this
- Or manually: `taskkill /F /IM php.exe`

### "Database connection failed"

- Check your internet connection
- The Neon database should be accessible

## 📁 Files You Need

- ✅ `neon_postgres.php` - Main API file
- ✅ `test_api_final.ps1` - Testing script
- ✅ `run_test.bat` - Easy launcher
- ✅ `README.md` - Full documentation

## 🎯 What the Test Does

1. ✅ Checks PHP installation
2. ✅ Verifies PostgreSQL extensions
3. ✅ Starts PHP server
4. ✅ Tests database connection
5. ✅ Creates a test user
6. ✅ Tests login (success & failure)
7. ✅ Tests duplicate email prevention
8. ✅ Shows final user count

## 🌐 API Endpoints

- **Test:** `GET /neon_postgres.php?action=test`
- **Register:** `POST /neon_postgres.php` (action=insert)
- **Login:** `POST /neon_postgres.php` (action=login)

## 🔒 Security Features

- ✅ Password hashing with bcrypt
- ✅ SQL injection prevention
- ✅ SSL connection to database
- ✅ Input validation

## 📞 Need Help?

1. Check the full `README.md`
2. Look at error messages in terminal
3. Verify PHP extensions are enabled
4. Check internet connection

---

**That's it!** Your PostgreSQL API is ready to test! 🎉
