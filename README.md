# PHP API Backend Server

A simple PHP API server with 3 endpoints (GET, POST, PUT) that provides JSON responses. The server includes CORS support and follows RESTful API conventions.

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

| Method | Endpoint | Description                                 | Response |
| ------ | -------- | ------------------------------------------- | -------- |
| `GET`  | `/`      | Get welcome message and available endpoints | JSON     |
| `POST` | `/`      | Create new data                             | JSON     |
| `PUT`  | `/`      | Update existing data                        | JSON     |

## Testing the API

### Using Browser

Visit the endpoint in your browser to see the JSON response:

- `http://localhost:8000/` (GET request)

### Using cURL

#### GET - Get welcome message:

```bash
curl http://localhost:8000/
```

#### POST - Create new data:

```bash
curl -X POST http://localhost:8000/ \
  -H "Content-Type: application/json" \
  -d '{"name": "New Item", "description": "This is a test item"}'
```

#### PUT - Update existing data:

```bash
curl -X PUT http://localhost:8000/ \
  -H "Content-Type: application/json" \
  -d '{"message": "Updated message"}'
```

### Using PowerShell (Windows)

#### GET - Get welcome message:

```powershell
Invoke-WebRequest -Uri "http://localhost:8000/" | Select-Object -ExpandProperty Content
```

#### POST - Create new data:

```powershell
$body = @{
    name = "New Item"
    description = "This is a test item"
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://localhost:8000/" -Method POST -Body $body -ContentType "application/json"
```

#### PUT - Update existing data:

```powershell
$body = @{
    message = "Updated message"
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://localhost:8000/" -Method PUT -Body $body -ContentType "application/json"
```

### Using JavaScript/Fetch

```javascript
// GET - Get welcome message
fetch("http://localhost:8000/")
  .then((response) => response.json())
  .then((data) => console.log(data));

// POST - Create new data
fetch("http://localhost:8000/", {
  method: "POST",
  headers: {
    "Content-Type": "application/json",
  },
  body: JSON.stringify({
    name: "New Item",
    description: "This is a test item",
  }),
})
  .then((response) => response.json())
  .then((data) => console.log(data));

// PUT - Update existing data
fetch("http://localhost:8000/", {
  method: "PUT",
  headers: {
    "Content-Type": "application/json",
  },
  body: JSON.stringify({
    message: "Updated message",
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
- **Simple Structure**: Only 3 endpoints for easy understanding

## Project Structure

```
Server/
├── index.php          # Main API server file
├── README.md          # This file
├── PHP_LEARNING_GUIDE.md # PHP learning guide
└── .gitignore         # Git ignore file
```

## Development

To modify the API:

1. Edit `index.php` to add new endpoints or modify existing ones
2. The server will automatically reload changes when using PHP's built-in server
3. For production servers, you may need to restart the web server

## Adding New Endpoints

To add a new endpoint, add a new case in the switch statement:

```php
case '/api/new-endpoint':
    if ($request_method === 'GET') {
        sendResponse([
            'message' => 'New endpoint response',
            'data' => 'Your data here'
        ]);
    }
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
