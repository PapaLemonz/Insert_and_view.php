# Simple PHP CRUD Practice Project

A beginner-friendly PHP project demonstrating basic CRUD (Create, Read, Update, Delete) operations using PDO and MySQL.

## 📁 Project Structure

```
.
├── database.sql      # Database and table setup
├── db.php           # Database connection configuration
├── index.php        # Main page - Display users and add form
├── insert.php       # Handle adding new users
└── delete.php       # Handle deleting users
```

## 🚀 Getting Started

### Step 1: Database Setup

Run the `database.sql` file in your MySQL server to create the database and table:

```sql
CREATE DATABASE IF NOT EXISTS practice;

USE practice;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    email VARCHAR(100),
    password VARCHAR(100)
);
```

**What this does:**
- Creates a database named `practice`
- Creates a table named `users` with 4 columns:
  - `id`: Auto-incrementing primary key
  - `username`: User's name (max 50 characters)
  - `email`: User's email (max 100 characters)
  - `password`: User's password (max 100 characters)

### Step 2: Configure Database Connection

The `db.php` file handles the database connection using PDO (PHP Data Objects):

```php
<?php

$host = "localhost";
$dbname = "practice";
$user = "root";
$pass = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
```

**How it works:**
1. **Connection Parameters**: Define host, database name, username, and password
2. **PDO Instance**: Creates a new PDO connection with UTF-8 character set
3. **Error Handling**: Sets error mode to throw exceptions for better debugging
4. **Fetch Mode**: Sets default fetch mode to associative array for easier data handling

> **Note**: Update `$user` and `$pass` variables to match your MySQL credentials.

---

## 📖 How to Use

### Viewing Data (index.php)

The `index.php` file displays all users and provides a form to add new users:

```php
<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple Practice Website</title>
</head>
<body>

<h2>Add User</h2>
<form method="POST" action="insert.php">
    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="password" placeholder="Password" required>
    <button type="submit">Add</button>
</form>

<h2>User List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

<?php
$stmt = $conn->query("SELECT * FROM users");
$users = $stmt->fetchAll();

if ($users) {
    foreach ($users as $row) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['username']}</td>
                <td>{$row['email']}</td>
                <td>
                    <a href='delete.php?id={$row['id']}'>Delete</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No data</td></tr>";
}
?>
</table>

</body>
</html>
```

**How it works:**

1. **Include db.php**: `<?php include 'db.php'; ?>` - Includes the database connection at the top
2. **Add User Form**: HTML form that sends POST data to `insert.php`
   - `method="POST"`: Sends data via POST method
   - `action="insert.php"`: Form submits to insert.php file
   - `required`: HTML5 validation to ensure fields are not empty
3. **Display Users**: PHP code fetches and displays all users from database
   - `$conn->query("SELECT * FROM users")`: Executes SQL query to get all users
   - `$stmt->fetchAll()`: Fetches all results as an array
   - `foreach` loop: Iterates through each user and displays in table rows
   - **Delete Link**: Each row has a delete link that passes the user ID to `delete.php`

---

### Inserting Data (insert.php)

The `insert.php` file handles adding new users to the database:

```php
<?php
include 'db.php';

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->execute([$username, $email, $password]);

header("Location: index.php");
exit;
?>
```

**How it works:**

1. **Include db.php**: Includes the database connection
2. **Get Form Data**: Retrieves data from the POST request
   - `$_POST['username']`: Gets the username from the form
   - `$_POST['email']`: Gets the email from the form
   - `$_POST['password']`: Gets the password from the form
3. **Prepare Statement**: Uses prepared statements to prevent SQL injection
   - `?` placeholders: Used instead of directly inserting variables
   - `$conn->prepare()`: Prepares the SQL statement
4. **Execute**: `$stmt->execute([$username, $email, $password])` - Executes with actual values
5. **Redirect**: `header("Location: index.php")` - Redirects back to the main page

> **Security Note**: This example stores passwords in plain text for learning purposes. In production, always hash passwords using `password_hash()`.

---

### Deleting Data (delete.php)

The `delete.php` file handles removing users from the database:

```php
<?php
include 'db.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
?>
```

**How it works:**

1. **Include db.php**: Includes the database connection
2. **Get ID**: `$id = $_GET['id']` - Gets the user ID from the URL parameter
   - URL example: `delete.php?id=1`
3. **Prepare Delete Statement**: Uses prepared statement with `?` placeholder
4. **Execute**: `$stmt->execute([$id])` - Executes delete with the ID
5. **Redirect**: Returns to `index.php` after deletion

---

## 🔧 Requirements

- PHP 7.0 or higher
- MySQL or MariaDB
- Web server (Apache/Nginx) or XAMPP/WAMP/MAMP

## 🌐 How to Run

1. **Clone or download** this project to your web server directory
2. **Import** `database.sql` into your MySQL server
3. **Update** `db.php` with your database credentials
4. **Open** `index.php` in your browser
5. **Start adding users!**

## 📚 Learning Points

- **PDO (PHP Data Objects)**: A secure and consistent way to access databases in PHP
- **Prepared Statements**: Protect against SQL injection attacks
- **Separation of Concerns**: Database logic separated into `db.php`
- **CRUD Operations**: Create (insert), Read (select), Delete (remove)

## ⚠️ Security Improvements for Production

- Hash passwords using `password_hash()` and `password_verify()`
- Add input validation and sanitization
- Implement user authentication
- Use CSRF tokens for forms
- Add error handling for database operations

---

Happy Coding! 🎉
