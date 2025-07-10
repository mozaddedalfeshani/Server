# MongoDB Integration Setup Guide

## Prerequisites

1. **Install Composer** (PHP Package Manager):
   - Download from: https://getcomposer.org/download/
   - Or use chocolatey: `choco install composer`

2. **Install MongoDB PHP Extension**:
   - Download from: https://pecl.php.net/package/mongodb
   - Or enable in php.ini: `extension=mongodb`

3. **Ensure MongoDB is running**:
   - Your MongoDB should be accessible at: `mongodb://localhost:27017`

## Installation Steps

1. **Install dependencies**:
   ```bash
   composer install
   ```

2. **Verify MongoDB connection** by testing the `/signup` endpoint

## API Usage

### Signup Endpoint
- **URL**: `POST /signup`
- **Content-Type**: `application/json`
- **Body**: JSON object with user data

**Example Request**:
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "securepassword"
}
```

**Example Response**:
```json
{
    "message": "User registered successfully",
    "user_id": "64f8b2c1a2b3c4d5e6f7g8h9",
    "data": {
        "name": "John Doe",
        "email": "john@example.com",
        "password": "securepassword",
        "created_at": "2025-07-10T10:30:00.000Z",
        "updated_at": "2025-07-10T10:30:00.000Z"
    },
    "status": "success"
}
```

## Database Structure

- **Database**: `muradian_backend`
- **Collection**: `users`
- **Automatic Fields**: `created_at`, `updated_at` (timestamps)

## Error Handling

The API handles various error scenarios:
- Missing data (400 Bad Request)
- MongoDB connection issues (500 Internal Server Error)
- Invalid JSON (400 Bad Request)
