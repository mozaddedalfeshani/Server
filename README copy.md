# PostgreSQL API Testing Suite

This repository contains a PHP API that connects to a Neon PostgreSQL database for user registration and login functionality.

## 📁 Files Included

- `neon_postgres.php` - Main API file with PostgreSQL connection
- `test_api_final.ps1` - PowerShell testing script
- `run_test.bat` - Batch file for easy execution
- `README.md` - This documentation file

## 🚀 Quick Start

### Option 1: Double-click Method (Easiest)

1. Double-click `run_test.bat`
2. Follow the prompts in the terminal

### Option 2: PowerShell Method

1. Open PowerShell as Administrator
2. Navigate to this directory
3. Run: `.\test_api_final.ps1`

### Option 3: Manual Testing

1. Start PHP server: `php -S localhost:8000`
2. Test endpoints manually using curl or Postman

## 📋 Prerequisites

### Required Software

- **PHP 8.0+** with PostgreSQL extensions
- **PowerShell 5.0+** (for automated testing)

### PHP Extensions Required

- `pgsql` - PostgreSQL extension
- `pdo_pgsql` - PDO PostgreSQL driver

### How to Enable PostgreSQL Extensions

#### Windows (PHP from tools/php84)

1. Open `C:\tools\php84\php.ini` in a text editor
2. Find these lines and remove the semicolon (;) at the beginning:
   ```ini
   extension=pgsql
   extension=pdo_pgsql
   ```
3. Save the file and restart any running PHP processes

#### Other PHP Installations

1. Locate your `php.ini` file: `php --ini`
2. Edit the file and enable the extensions as shown above
3. Restart PHP

## 🧪 What the Test Script Does

The automated test script performs the following checks:

1. **Prerequisites Check**

   - Verifies PHP installation
   - Checks PostgreSQL extensions
   - Tests server startup

2. **API Endpoint Testing**

   - Database connection test
   - User registration
   - User login (success case)
   - User login (wrong password)
   - Duplicate email prevention
   - Final user count verification

3. **Optional Features**
   - Creates additional test users
   - Keeps server running for manual testing

## 🌐 API Endpoints

### Base URL

```
http://localhost:8000/neon_postgres.php
```

### Available Actions

#### 1. Test Database Connection

```http
GET /neon_postgres.php?action=test
```

**Response:**

```json
{
  "status": "success",
  "message": "Database connected successfully",
  "user_count": 2
}
```

#### 2. User Registration

```http
POST /neon_postgres.php
Content-Type: application/x-www-form-urlencoded

action=insert&name=John Doe&email=john@example.com&pass=password123
```

**Response:**

```json
{
  "status": "success",
  "message": "User registered successfully."
}
```

#### 3. User Login

```http
POST /neon_postgres.php
Content-Type: application/x-www-form-urlencoded

action=login&email=john@example.com&pass=password123
```

**Response:**

```json
{
  "status": "success",
  "message": "Login successful."
}
```

## 🔧 Manual Testing Commands

### Using PowerShell

```powershell
# Test database connection
Invoke-WebRequest -Uri "http://localhost:8000/neon_postgres.php?action=test" -Method GET

# Register a user
$form = @{action='insert'; name='Test User'; email='test@example.com'; pass='password123'}
Invoke-WebRequest -Uri "http://localhost:8000/neon_postgres.php" -Method POST -Form $form

# Login
$form = @{action='login'; email='test@example.com'; pass='password123'}
Invoke-WebRequest -Uri "http://localhost:8000/neon_postgres.php" -Method POST -Form $form
```

### Using curl

```bash
# Test database connection
curl -X GET "http://localhost:8000/neon_postgres.php?action=test"

# Register a user
curl -X POST "http://localhost:8000/neon_postgres.php" \
  -d "action=insert&name=Test User&email=test@example.com&pass=password123"

# Login
curl -X POST "http://localhost:8000/neon_postgres.php" \
  -d "action=login&email=test@example.com&pass=password123"
```

## 🛠️ Troubleshooting

### Common Issues

#### 1. "could not find driver" Error

**Solution:** Enable PostgreSQL extensions in php.ini

#### 2. "Port 8000 is already in use"

**Solution:** The script will automatically stop existing PHP processes

#### 3. "Database connection failed"

**Solution:** Check your internet connection and Neon database status

#### 4. PowerShell Execution Policy Error

**Solution:** Run PowerShell as Administrator and execute:

```powershell
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
```

### Error Codes

- `200` - Success
- `201` - User created successfully
- `400` - Bad request (missing parameters)
- `401` - Unauthorized (wrong password)
- `404` - User not found
- `409` - Conflict (email already exists)
- `500` - Server error

## 🔒 Security Features

- **Password Hashing**: Uses PHP's `password_hash()` with bcrypt
- **SQL Injection Prevention**: Uses PDO prepared statements
- **SSL Connection**: Enforces SSL to Neon PostgreSQL
- **Channel Binding**: Enhanced security for PostgreSQL connections

## 📊 Database Schema

The API automatically creates the following table:

```sql
CREATE TABLE info (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    pass VARCHAR(255) NOT NULL
);
```

## 🤝 Support

If you encounter any issues:

1. Check the troubleshooting section above
2. Verify all prerequisites are met
3. Ensure the Neon PostgreSQL database is accessible
4. Check PHP error logs for detailed error messages

## 📝 License

This project is provided as-is for testing and educational purposes.
