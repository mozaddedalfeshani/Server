
# 🔐 PHP Authentication API - Complete Guide

A simple and secure PHP-based authentication server with **signup** and **signin** endpoints.

## 🚀 Quick Start

```bash
# Start the server
php -S localhost:8000 -t .

# Server will be running at: http://localhost:8000
```

## 📡 API Endpoints Overview

| Endpoint | Method | Purpose | Status Codes |
|----------|--------|---------|--------------|
| `/api/signup.php` | POST | User Registration | 201, 400, 409, 500 |
| `/api/signin.php` | POST | User Authentication | 200, 400, 401, 404, 500 |

---

## 🔑 Signup API (`/api/signup.php`)

**Creates a new user account**

### Request Format
```http
POST /api/signup.php
Content-Type: application/x-www-form-urlencoded

name=John Doe&email=john@example.com&pass=password123
```

### Parameters
| Parameter | Type | Required | Validation |
|-----------|------|----------|------------|
| `name` | string | ✅ Yes | Any non-empty string |
| `email` | string | ✅ Yes | Valid email format |
| `pass` | string | ✅ Yes | Minimum 8 characters |

### Success Response (201)
```json
{
  "status": "success",
  "message": "User registered successfully."
}
```

### Error Responses

#### Missing Fields (400)
```json
{
  "status": "error",
  "message": "All fields (name, email, pass) are required."
}
```

#### Invalid Email (400)
```json
{
  "status": "error",
  "message": "Invalid email format."
}
```

#### Weak Password (400)
```json
{
  "status": "error",
  "message": "Password must be at least 8 characters long."
}
```

#### Email Already Exists (409)
```json
{
  "status": "error",
  "message": "Email already exists."
}
```

---

## 🔓 Signin API (`/api/signin.php`)

**Authenticates existing user**

### Request Format
```http
POST /api/signin.php
Content-Type: application/x-www-form-urlencoded

email=john@example.com&pass=password123
```

### Parameters
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `email` | string | ✅ Yes | User's registered email |
| `pass` | string | ✅ Yes | User's password |

### Success Response (200)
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

### Error Responses

#### Missing Fields (400)
```json
{
  "status": "error",
  "message": "Email and password are required."
}
```

#### User Not Found (404)
```json
{
  "status": "error",
  "message": "User not found."
}
```

#### Invalid Credentials (401)
```json
{
  "status": "error",
  "message": "Invalid email or password."
}
```

---

## 🧪 Testing with cURL

### Test Signup
```bash
curl -X POST http://localhost:8000/api/signup.php \
  -d "name=TestUser&email=test@example.com&pass=password123" \
  -H "Content-Type: application/x-www-form-urlencoded"
```

### Test Signin
```bash
curl -X POST http://localhost:8000/api/signin.php \
  -d "email=test@example.com&pass=password123" \
  -H "Content-Type: application/x-www-form-urlencoded"
```

### Test Error Cases
```bash
# Missing password
curl -X POST http://localhost:8000/api/signup.php \
  -d "name=TestUser&email=test@example.com" \
  -H "Content-Type: application/x-www-form-urlencoded"

# Wrong password
curl -X POST http://localhost:8000/api/signin.php \
  -d "email=test@example.com&pass=wrongpass" \
  -H "Content-Type: application/x-www-form-urlencoded"
```

---

## 📊 HTTP Status Codes

| Code | Meaning | When Used |
|------|---------|-----------|
| **200** | OK | Successful login |
| **201** | Created | Successful registration |
| **400** | Bad Request | Missing/invalid parameters |
| **401** | Unauthorized | Wrong password |
| **404** | Not Found | User doesn't exist |
| **409** | Conflict | Email already registered |
| **405** | Method Not Allowed | Wrong HTTP method |
| **500** | Server Error | Database/connection issues |

---

## 🛡️ Security Features

- **Password Hashing**: Uses PHP's `password_hash()` with bcrypt
- **SQL Injection Protection**: PDO prepared statements
- **Input Validation**: Server-side validation for all inputs
- **CORS Headers**: Cross-origin request support
- **SSL Database**: Secure PostgreSQL connection

---

## 🗄️ Database Schema

The API automatically creates this table:

```sql
CREATE TABLE info (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    pass VARCHAR(255) NOT NULL
);
```

---

## 🔧 Troubleshooting

### Common Issues

1. **"Database connection failed"**
   - Check internet connection
   - Verify Neon PostgreSQL is accessible

2. **"Port 8000 is already in use"**
   - Kill existing PHP processes: `pkill php`
   - Use different port: `php -S localhost:8001 -t .`

3. **"Method Not Allowed"**
   - Ensure you're using POST method
   - Check Content-Type header

### Testing Checklist

- [ ] Server is running (`php -S localhost:8000 -t .`)
- [ ] All required parameters are provided
- [ ] Email format is valid
- [ ] Password is at least 8 characters
- [ ] Using POST method
- [ ] Content-Type header is set

---

## 📝 Example Workflow

1. **Start Server**
   ```bash
   php -S localhost:8000 -t .
   ```

2. **Register User**
   ```bash
   curl -X POST http://localhost:8000/api/signup.php \
     -d "name=Alice&email=alice@example.com&pass=securepass123" \
     -H "Content-Type: application/x-www-form-urlencoded"
   ```

3. **Login User**
   ```bash
   curl -X POST http://localhost:8000/api/signin.php \
     -d "email=alice@example.com&pass=securepass123" \
     -H "Content-Type: application/x-www-form-urlencoded"
   ```

4. **Verify Response**
   - Signup should return 201 status
   - Signin should return 200 status with user data
