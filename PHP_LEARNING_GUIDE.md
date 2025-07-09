# PHP Learning Guide: From Zero to API Hero 🚀

A comprehensive guide to learn PHP from scratch, covering everything from basic syntax to building a complete API server.

## Table of Contents

1. [What is PHP?](#what-is-php)
2. [Setting Up Your Environment](#setting-up-your-environment)
3. [Basic PHP Syntax](#basic-php-syntax)
4. [Variables and Data Types](#variables-and-data-types)
5. [Control Structures](#control-structures)
6. [Functions](#functions)
7. [Arrays](#arrays)
8. [Working with Files](#working-with-files)
9. [HTTP and Web Basics](#http-and-web-basics)
10. [Building Your First Web Page](#building-your-first-web-page)
11. [Forms and User Input](#forms-and-user-input)
12. [Sessions and Cookies](#sessions-and-cookies)
13. [Database Basics](#database-basics)
14. [Building APIs](#building-apis)
15. [Best Practices](#best-practices)
16. [Next Steps](#next-steps)

## What is PHP?

**PHP** (Hypertext Preprocessor) is a server-side scripting language designed for web development. It's:

- **Open source** and free to use
- **Cross-platform** (runs on Windows, macOS, Linux)
- **Easy to learn** with simple syntax
- **Powerful** for building dynamic websites and APIs
- **Widely used** by major platforms like WordPress, Facebook, and Wikipedia

## Setting Up Your Environment

### Step 1: Install PHP

#### Windows:

1. Download from [windows.php.net](https://windows.php.net/)
2. Extract to `C:\php`
3. Add `C:\php` to your system PATH
4. Copy `php.ini-development` to `php.ini`

#### macOS:

```bash
# Using Homebrew
brew install php

# Or using MAMP (includes Apache + MySQL)
# Download from mamp.info
```

#### Linux (Ubuntu/Debian):

```bash
sudo apt update
sudo apt install php php-cli php-common
```

### Step 2: Verify Installation

```bash
php --version
```

### Step 3: Install a Code Editor

- **VS Code** (recommended) - Download from code.visualstudio.com
- **PHPStorm** - Professional IDE with advanced features
- **Sublime Text** - Lightweight and fast

## Basic PHP Syntax

### Your First PHP File

Create a file called `hello.php`:

```php
<?php
// This is a comment
echo "Hello, World!";
?>
```

### Running PHP Files

#### Method 1: Command Line

```bash
php hello.php
```

#### Method 2: Web Server

```bash
php -S localhost:8000
# Then visit http://localhost:8000/hello.php
```

### PHP Tags

```php
<?php
// Standard PHP tags
echo "Hello World";
?>

<?= "Short echo tag" ?>

<?php if ($condition): ?>
    HTML content
<?php endif; ?>
```

## Variables and Data Types

### Declaring Variables

```php
<?php
// Variables start with $
$name = "John";
$age = 25;
$height = 5.9;
$isStudent = true;
$fruits = ["apple", "banana", "orange"];

// Display variables
echo "Name: " . $name;  // String concatenation with .
echo "Age: $age";       // Variable interpolation
?>
```

### Data Types

```php
<?php
// String
$text = "Hello World";
$text2 = 'Single quotes work too';

// Integer
$number = 42;
$negative = -10;

// Float (Decimal)
$price = 19.99;
$pi = 3.14159;

// Boolean
$isTrue = true;
$isFalse = false;

// Array
$colors = ["red", "green", "blue"];
$person = [
    "name" => "John",
    "age" => 25,
    "city" => "New York"
];

// Null
$empty = null;

// Check data type
var_dump($text);    // Shows type and value
echo gettype($text); // Shows just the type
?>
```

### Type Casting

```php
<?php
$number = "42";
$realNumber = (int)$number;  // Convert to integer
$floatNumber = (float)$number; // Convert to float
$stringNumber = (string)$realNumber; // Convert to string
?>
```

## Control Structures

### If Statements

```php
<?php
$age = 18;

if ($age >= 18) {
    echo "You are an adult";
} elseif ($age >= 13) {
    echo "You are a teenager";
} else {
    echo "You are a child";
}

// Shorthand if (ternary operator)
$status = ($age >= 18) ? "adult" : "minor";
?>
```

### Switch Statements

```php
<?php
$day = "Monday";

switch ($day) {
    case "Monday":
        echo "Start of the week";
        break;
    case "Friday":
        echo "TGIF!";
        break;
    default:
        echo "Regular day";
        break;
}
?>
```

### Loops

```php
<?php
// For loop
for ($i = 1; $i <= 5; $i++) {
    echo "Number: $i<br>";
}

// While loop
$count = 0;
while ($count < 3) {
    echo "Count: $count<br>";
    $count++;
}

// Foreach loop (for arrays)
$fruits = ["apple", "banana", "orange"];
foreach ($fruits as $fruit) {
    echo "I like $fruit<br>";
}

// Foreach with keys
$person = ["name" => "John", "age" => 25];
foreach ($person as $key => $value) {
    echo "$key: $value<br>";
}
?>
```

## Functions

### Basic Functions

```php
<?php
// Simple function
function sayHello() {
    echo "Hello, World!";
}

// Function with parameters
function greet($name) {
    echo "Hello, $name!";
}

// Function with return value
function add($a, $b) {
    return $a + $b;
}

// Function with default parameters
function createUser($name, $email = "default@example.com") {
    return [
        "name" => $name,
        "email" => $email
    ];
}

// Call functions
sayHello();
greet("Alice");
$result = add(5, 3);
$user = createUser("Bob");
?>
```

### Anonymous Functions (Closures)

```php
<?php
$greet = function($name) {
    echo "Hello, $name!";
};

$greet("World");

// Use in array functions
$numbers = [1, 2, 3, 4, 5];
$doubled = array_map(function($n) {
    return $n * 2;
}, $numbers);
?>
```

## Arrays

### Indexed Arrays

```php
<?php
// Creating arrays
$fruits = ["apple", "banana", "orange"];
$numbers = array(1, 2, 3, 4, 5);

// Adding elements
$fruits[] = "grape";
array_push($fruits, "mango");

// Accessing elements
echo $fruits[0]; // apple

// Array length
echo count($fruits);

// Loop through array
foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}
?>
```

### Associative Arrays

```php
<?php
// Key-value pairs
$person = [
    "name" => "John",
    "age" => 25,
    "city" => "New York"
];

// Adding elements
$person["email"] = "john@example.com";

// Accessing elements
echo $person["name"];

// Loop through associative array
foreach ($person as $key => $value) {
    echo "$key: $value<br>";
}
?>
```

### Array Functions

```php
<?php
$numbers = [3, 1, 4, 1, 5, 9, 2, 6];

// Sort arrays
sort($numbers);           // Sort by value
rsort($numbers);          // Sort in reverse
asort($person);           // Sort associative array by value
ksort($person);           // Sort associative array by key

// Array operations
$merged = array_merge($array1, $array2);
$sliced = array_slice($numbers, 0, 3);
$filtered = array_filter($numbers, function($n) {
    return $n > 3;
});
?>
```

## Working with Files

### Reading Files

```php
<?php
// Read entire file
$content = file_get_contents("data.txt");
echo $content;

// Read file line by line
$lines = file("data.txt");
foreach ($lines as $line) {
    echo $line . "<br>";
}

// Using file handle
$handle = fopen("data.txt", "r");
while (($line = fgets($handle)) !== false) {
    echo $line;
}
fclose($handle);
?>
```

### Writing Files

```php
<?php
// Write to file
file_put_contents("output.txt", "Hello World");

// Append to file
file_put_contents("output.txt", "\nNew line", FILE_APPEND);

// Using file handle
$handle = fopen("output.txt", "w");
fwrite($handle, "Some content");
fclose($handle);
?>
```

### File Operations

```php
<?php
// Check if file exists
if (file_exists("data.txt")) {
    echo "File exists";
}

// Get file info
$size = filesize("data.txt");
$modified = filemtime("data.txt");

// Delete file
unlink("file.txt");

// Copy file
copy("source.txt", "destination.txt");

// Rename file
rename("old.txt", "new.txt");
?>
```

## HTTP and Web Basics

### Understanding HTTP

**HTTP** (Hypertext Transfer Protocol) is how web browsers communicate with servers:

- **GET**: Request data from server
- **POST**: Send data to server
- **PUT**: Update existing data
- **DELETE**: Remove data

### Superglobal Variables

```php
<?php
// $_GET - URL parameters
// URL: page.php?name=John&age=25
echo $_GET['name'];  // John
echo $_GET['age'];   // 25

// $_POST - Form data
echo $_POST['username'];
echo $_POST['email'];

// $_SERVER - Server information
echo $_SERVER['REQUEST_METHOD'];  // GET, POST, etc.
echo $_SERVER['HTTP_USER_AGENT']; // Browser info
echo $_SERVER['REMOTE_ADDR'];     // Client IP

// $_REQUEST - GET + POST data
echo $_REQUEST['parameter'];

// $_FILES - Uploaded files
$file = $_FILES['upload'];
?>
```

## Building Your First Web Page

### Basic HTML with PHP

Create `index.php`:

```php
<!DOCTYPE html>
<html>
<head>
    <title>My First PHP Page</title>
</head>
<body>
    <h1>Welcome to PHP</h1>

    <?php
    $currentTime = date("Y-m-d H:i:s");
    echo "<p>Current time: $currentTime</p>";

    $greeting = "Hello, World!";
    echo "<h2>$greeting</h2>";
    ?>

    <p>This is regular HTML content.</p>
</body>
</html>
```

### Dynamic Content

```php
<?php
$users = [
    ["name" => "John", "age" => 25],
    ["name" => "Jane", "age" => 30],
    ["name" => "Bob", "age" => 35]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
</head>
<body>
    <h1>Users</h1>
    <ul>
        <?php foreach ($users as $user): ?>
            <li><?= $user['name'] ?> (<?= $user['age'] ?> years old)</li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
```

## Forms and User Input

### HTML Form

```html
<form method="POST" action="process.php">
  <label for="name">Name:</label>
  <input type="text" name="name" id="name" required />

  <label for="email">Email:</label>
  <input type="email" name="email" id="email" required />

  <label for="message">Message:</label>
  <textarea name="message" id="message"></textarea>

  <button type="submit">Send</button>
</form>
```

### Processing Form Data

Create `process.php`:

```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    // Validate data
    if (empty($name) || empty($email)) {
        echo "Name and email are required!";
        exit;
    }

    // Process the data
    echo "Thank you, $name!";
    echo "We'll contact you at $email.";
    echo "Your message: $message";
} else {
    echo "Please submit the form.";
}
?>
```

### Form Validation

```php
<?php
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);

    $errors = [];

    if (empty($name)) {
        $errors[] = "Name is required";
    }

    if (!validateEmail($email)) {
        $errors[] = "Valid email is required";
    }

    if (empty($errors)) {
        // Process valid data
        echo "Form submitted successfully!";
    } else {
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
    }
}
?>
```

## Sessions and Cookies

### Sessions

```php
<?php
// Start session
session_start();

// Set session data
$_SESSION['user_id'] = 123;
$_SESSION['username'] = 'john_doe';

// Get session data
echo $_SESSION['username'];

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    echo "Welcome back!";
} else {
    echo "Please log in";
}

// Destroy session (logout)
session_destroy();
?>
```

### Cookies

```php
<?php
// Set cookie
setcookie("user_preference", "dark_theme", time() + 3600); // 1 hour

// Get cookie
if (isset($_COOKIE['user_preference'])) {
    echo "Theme: " . $_COOKIE['user_preference'];
}

// Delete cookie
setcookie("user_preference", "", time() - 3600);
?>
```

## Database Basics

### MySQL Connection

```php
<?php
// Database connection
$host = 'localhost';
$dbname = 'myapp';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully";
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
```

### Basic Database Operations

```php
<?php
// Create table
$sql = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$pdo->exec($sql);

// Insert data
$sql = "INSERT INTO users (name, email) VALUES (?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute(['John Doe', 'john@example.com']);

// Select data
$sql = "SELECT * FROM users";
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    echo "Name: " . $user['name'] . ", Email: " . $user['email'] . "<br>";
}

// Update data
$sql = "UPDATE users SET name = ? WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute(['Jane Doe', 1]);

// Delete data
$sql = "DELETE FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([1]);
?>
```

## Building APIs

### Basic API Structure

```php
<?php
// Set headers for API
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Get request method and path
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// API response function
function sendResponse($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit();
}

// Route handling
switch ($path) {
    case '/api/users':
        if ($method === 'GET') {
            sendResponse(['users' => []]);
        } elseif ($method === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            sendResponse(['message' => 'User created'], 201);
        }
        break;

    default:
        sendResponse(['error' => 'Not found'], 404);
}
?>
```

### RESTful API Example

```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Mock database
$users = [
    1 => ['id' => 1, 'name' => 'John', 'email' => 'john@example.com'],
    2 => ['id' => 2, 'name' => 'Jane', 'email' => 'jane@example.com']
];

function sendResponse($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit();
}

// API Routes
if (preg_match('/^\/api\/users\/(\d+)$/', $path, $matches)) {
    $id = $matches[1];

    switch ($method) {
        case 'GET':
            if (isset($users[$id])) {
                sendResponse($users[$id]);
            } else {
                sendResponse(['error' => 'User not found'], 404);
            }
            break;

        case 'PUT':
            $input = json_decode(file_get_contents('php://input'), true);
            $users[$id] = array_merge($users[$id] ?? [], $input);
            sendResponse($users[$id]);
            break;

        case 'DELETE':
            if (isset($users[$id])) {
                unset($users[$id]);
                sendResponse(['message' => 'User deleted']);
            } else {
                sendResponse(['error' => 'User not found'], 404);
            }
            break;
    }
} elseif ($path === '/api/users') {
    switch ($method) {
        case 'GET':
            sendResponse(['users' => array_values($users)]);
            break;

        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);
            $newId = max(array_keys($users)) + 1;
            $users[$newId] = ['id' => $newId] + $input;
            sendResponse($users[$newId], 201);
            break;
    }
} else {
    sendResponse(['error' => 'Endpoint not found'], 404);
}
?>
```

## Best Practices

### Code Organization

```php
<?php
// 1. Use meaningful variable names
$userName = "John";  // Good
$u = "John";         // Bad

// 2. Comment your code
function calculateTotal($price, $tax) {
    // Calculate total including tax
    return $price * (1 + $tax);
}

// 3. Use constants for configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'myapp');

// 4. Handle errors properly
try {
    $result = someFunction();
} catch (Exception $e) {
    error_log($e->getMessage());
    echo "An error occurred";
}

// 5. Validate and sanitize input
$userInput = $_POST['data'] ?? '';
$cleanInput = htmlspecialchars(trim($userInput));

// 6. Use prepared statements for database queries
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
?>
```

### Security Tips

```php
<?php
// 1. Always validate input
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email");
}

// 2. Use prepared statements
$stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
$stmt->execute([$name, $email]);

// 3. Hash passwords
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$isValid = password_verify($password, $hashedPassword);

// 4. Use HTTPS in production
if (!isset($_SERVER['HTTPS'])) {
    header("Location: https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit();
}

// 5. Set secure headers
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
?>
```

## Next Steps

### Learning Path

1. **Master the Basics** (1-2 weeks)

   - Variables, functions, arrays
   - Control structures
   - File operations

2. **Web Development** (2-3 weeks)

   - Forms and user input
   - Sessions and cookies
   - Basic HTML integration

3. **Database Integration** (2-3 weeks)

   - MySQL basics
   - CRUD operations
   - Data relationships

4. **API Development** (2-3 weeks)

   - RESTful principles
   - JSON handling
   - Authentication

5. **Advanced Topics** (ongoing)
   - Object-Oriented Programming
   - Frameworks (Laravel, Symfony)
   - Testing and debugging

### Recommended Resources

- **Official Documentation**: [php.net](https://www.php.net/manual/)
- **Online Courses**:
  - PHP for Beginners on Udemy
  - Laracasts (for advanced topics)
- **Practice Platforms**:
  - HackerRank PHP challenges
  - LeetCode PHP problems
- **Community**:
  - Stack Overflow
  - Reddit r/PHP
  - PHP Discord servers

### Project Ideas

1. **Todo List App** - CRUD operations, sessions
2. **Blog System** - Database, forms, file uploads
3. **Weather API** - External API integration
4. **E-commerce Cart** - Sessions, database relationships
5. **Social Media Clone** - Complex database design

### Tools to Learn

- **Composer** - PHP package manager
- **Git** - Version control
- **Docker** - Containerization
- **Postman** - API testing
- **XAMPP/WAMP** - Local development environment

---

**Remember**: The best way to learn PHP is by building projects. Start small, practice regularly, and gradually increase complexity. Happy coding! 🎉
