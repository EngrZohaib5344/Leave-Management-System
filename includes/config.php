<?php
// PHP configuration for database connection

// IMPORTANT: Replace these dummy credentials with your actual database details.
// Default XAMPP settings are used here for demonstration.
$hostname = "localhost";
$username = "root";
$password = "";
$dbname = "leave_management"; // Ensure you have created this database.

// Attempt to establish a connection
$conn = mysqli_connect($hostname, $username, $password, $dbname);

// Check connection and exit if failed
if (!$conn) {
    // This message will be shown if the connection fails
    die("Connection failed: " . mysqli_connect_error());
}

// Dummy table creation for first run (Optional, but useful for a complete solution)
// This structure needs to match the logic in login.php
$sql_users = "
CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    email VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

$sql_leaves = "
CREATE TABLE IF NOT EXISTS leaves (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(6) UNSIGNED,
    leave_type VARCHAR(50) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

$sql_leave_types = "
CREATE TABLE IF NOT EXISTS leave_types (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type_name VARCHAR(50) UNIQUE NOT NULL
)";

// Execute table creation queries
mysqli_query($conn, $sql_users);
mysqli_query($conn, $sql_leaves);
mysqli_query($conn, $sql_leave_types);

// Insert default data if tables were just created/are empty
if (mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users LIMIT 1")) == 0) {
    // Create a default Admin user (password: admin123)
    mysqli_query($conn, "INSERT INTO users (name, email, password, role) VALUES ('System Admin', 'admin@lms.com', 'admin123', 'admin')");
    // Create a default regular User (password: user123)
    mysqli_query($conn, "INSERT INTO users (name, email, password, role) VALUES ('John Doe', 'user@lms.com', 'user123', 'user')");
}

if (mysqli_num_rows(mysqli_query($conn, "SELECT id FROM leave_types LIMIT 1")) == 0) {
    mysqli_query($conn, "INSERT INTO leave_types (type_name) VALUES ('Casual Leave')");
    mysqli_query($conn, "INSERT INTO leave_types (type_name) VALUES ('Sick Leave')");
    mysqli_query($conn, "INSERT INTO leave_types (type_name) VALUES ('Vacation')");
}

?>