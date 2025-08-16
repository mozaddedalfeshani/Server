# API Server

This repository contains a PHP API that connects to a Neon PostgreSQL database for user registration and login functionality.

## 📁 Files Included

- `/api/db.php` - Database connection file
- `/api/signup.php` - Signup API endpoint
- `/api/signin.php` - Signin API endpoint
- `/api/test.php` - Test API endpoint
- `start_server.bat` - Batch file to start the server
- `README.md` - This documentation file

## 🚀 Quick Start

1. Start the PHP server by running `start_server.bat` or execute:
   ```bash
   php -S localhost:8000
   ```
2. The server will be available at `http://localhost:8000`

## 📋 API Endpoints

### 1. Signup
- **URL**: `/api/signup.php`
- **Method**: `POST`
- **Parameters**:
  - `name`: User's name
  - `email`: User's email
  - `pass`: User's password (min 8 characters)
- **Success Response**: 
  ```json
  {
    "status": "success",
    "message": "User registered successfully."
  }
  ```

### 2. Signin
- **URL**: `/api/signin.php`
- **Method**: `POST`
- **Parameters**:
  - `email`: User's email
  - `pass`: User's password
- **Success Response**: 
  ```json
  {
    "status": "success",
    "message": "Login successful.",
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com"
    }
  }
  ```

### 3. Test Database Connection
- **URL**: `/api/test.php`
- **Method**: `GET`
- **Success Response**: 
  ```json
  {
    "status": "success",
    "message": "Database connected successfully",
    "user_count": 2
  }
  ```

## 🧪 How to Test with cURL

### 1. Test Database Connection
```bash
curl -X GET http://localhost:8000/api/test.php
```

### 2. Signup
```bash
curl -X POST http://localhost:8000/api/signup.php -d "name=John Doe&email=john@example.com&pass=password123"
```

### 3. Signin
```bash
curl -X POST http://localhost:8000/api/signin.php -d "email=john@example.com&pass=password123"
```

## 📋 Prerequisites

### Required Software

- **PHP 8.0+** with PostgreSQL extensions

### PHP Extensions Required

- `pgsql` - PostgreSQL extension
- `pdo_pgsql` - PDO PostgreSQL driver

### How to Enable PostgreSQL Extensions

#### Windows

1. Locate your `php.ini` file: `php --ini`
2. Find these lines and remove the semicolon (;) at the beginning:
   ```ini
   extension=pgsql
   extension=pdo_pgsql
   ```
3. Save the file and restart any running PHP processes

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
