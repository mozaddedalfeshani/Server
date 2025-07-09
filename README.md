# PHP API Backend Server

A fully API-based PHP server that provides multiple endpoints with JSON responses. The server includes CORS support and follows RESTful API conventions.

## Prerequisites

- PHP 7.4 or higher
- Web server (Apache, Nginx) or PHP's built-in server

## Quick Start

### Option 1: Using PHP's Built-in Server (Recommended for Development)

1. Open your terminal/command prompt
2. Navigate to the project directory:
   ```bash
   cd /path/to/your/project
   ```
3. Start the PHP development server:
   ```bash
   php -S localhost:8000
   ```
4. Test the API endpoints using your browser or API client

### Option 2: Using Apache/Nginx

1. Copy the project files to your web server's document root
2. Ensure your web server is configured to handle PHP files
3. Access the API endpoints via your server's URL

## API Endpoints

### Base URL: `http://localhost:8000`

| Method | Endpoint          | Description                                  | Response |
| ------ | ----------------- | -------------------------------------------- | -------- |
| `GET`  | `/`               | Welcome message with available endpoints     | JSON     |
| `GET`  | `/test`           | Test endpoint with sample data               | JSON     |
| `GET`  | `/example`        | Example API response with various data types | JSON     |
| `GET`  | `/api/status`     | Server status and system information         | JSON     |
| `GET`  | `/api/health`     | Health check endpoint                        | JSON     |
| `GET`  | `/api/users`      | Get all users                                | JSON     |
| `GET`  | `/api/users/{id}` | Get specific user by ID                      | JSON     |
| `POST` | `/api/users`      | Create a new user                            | JSON     |

## Testing the API

### Using Browser

Visit any endpoint in your browser to see the JSON response:

- `http://localhost:8000/`
- `http://localhost:8000/test`
- `http://localhost:8000/example`

### Using cURL

#### Get all endpoints info:

```bash
curl http://localhost:8000/
```

#### Test endpoint:

```bash
curl http://localhost:8000/test
```

#### Get users:

```bash
curl http://localhost:8000/api/users
```

#### Get specific user:

```bash
curl http://localhost:8000/api/users/1
```

#### Create new user:

```bash
curl -X POST http://localhost:8000/api/users \
  -H "Content-Type: application/json" \
  -d '{"name": "New User", "email": "newuser@example.com", "role": "user"}'
```

#### Check server status:

```bash
curl http://localhost:8000/api/status
```

### Using PowerShell (Windows)

#### Get all endpoints info:

```powershell
Invoke-WebRequest -Uri "http://localhost:8000/" | Select-Object -ExpandProperty Content
```

#### Create new user:

```powershell
$body = @{
    name = "New User"
    email = "newuser@example.com"
    role = "user"
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://localhost:8000/api/users" -Method POST -Body $body -ContentType "application/json"
```

### Using JavaScript/Fetch

```javascript
// Get all users
fetch("http://localhost:8000/api/users")
  .then((response) => response.json())
  .then((data) => console.log(data));

// Create new user
fetch("http://localhost:8000/api/users", {
  method: "POST",
  headers: {
    "Content-Type": "application/json",
  },
  body: JSON.stringify({
    name: "New User",
    email: "newuser@example.com",
    role: "user",
  }),
})
  .then((response) => response.json())
  .then((data) => console.log(data));
```

## API Response Format

All endpoints return JSON responses with the following structure:

### Success Response:

```json
{
  "message": "Success message",
  "status": "success",
  "data": {...},
  "timestamp": "2024-01-01 12:00:00"
}
```

### Error Response:

```json
{
  "error": "Error message"
}
```

## Features

- **CORS Support**: Cross-origin requests are enabled
- **RESTful Design**: Follows REST API conventions
- **JSON Responses**: All responses are in JSON format
- **Error Handling**: Proper HTTP status codes and error messages
- **Mock Data**: Includes sample data for testing
- **Multiple HTTP Methods**: Supports GET and POST requests

## Project Structure

```
Server/
├── index.php          # Main API server file
├── README.md          # This file
└── .gitignore         # Git ignore file
```

## Development

To modify the API:

1. Edit `index.php` to add new endpoints
2. The server will automatically reload changes when using PHP's built-in server
3. For production servers, you may need to restart the web server

## Adding New Endpoints

To add a new endpoint, add a new case in the switch statement:

```php
case '/api/new-endpoint':
    sendResponse([
        'message' => 'New endpoint response',
        'data' => 'Your data here'
    ]);
    break;
```

## Troubleshooting

### Port Already in Use

If port 8000 is already in use, try a different port:

```bash
php -S localhost:8080
```

### PHP Not Found

Make sure PHP is installed and added to your system's PATH:

- Windows: Download from https://windows.php.net/
- macOS: Use Homebrew: `brew install php`
- Linux: Use your package manager (e.g., `sudo apt install php`)

### CORS Issues

The server includes CORS headers, but if you're still having issues, check your browser's developer console for specific error messages.

## Next Steps

This is a basic API server setup. You can extend it by:

- Adding database integration (MySQL, PostgreSQL)
- Implementing authentication and authorization
- Adding more CRUD operations
- Implementing input validation
- Adding rate limiting
- Creating API documentation with OpenAPI/Swagger
- Adding logging and monitoring

## License

This project is open source and available under the MIT License.
