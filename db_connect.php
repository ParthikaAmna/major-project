<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "cyberguard";

// Create connection
$conn = mysqli_connect($host, $username, $password);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if not exists
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $database");

// Select database
if (!mysqli_select_db($conn, $database)) {
    die("Database selection failed: " . mysqli_error($conn));
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8");

// Create users table if not exists
$create_table = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    is_admin TINYINT(1) DEFAULT 0,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $create_table);

// Create content table
$create_content = "CREATE TABLE IF NOT EXISTS content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    short_description TEXT,
    content_type VARCHAR(50) NOT NULL,
    badge_type VARCHAR(50) DEFAULT 'NEW',
    icon_class VARCHAR(100) DEFAULT 'fas fa-file-alt',
    content TEXT NOT NULL,
    status VARCHAR(20) DEFAULT 'Published',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
)";
mysqli_query($conn, $create_content);

// Add new columns to existing content table if they don't exist
$columns_to_add = [
    ['name' => 'slug', 'definition' => 'VARCHAR(255) UNIQUE'],
    ['name' => 'short_description', 'definition' => 'TEXT'],
    ['name' => 'badge_type', 'definition' => "VARCHAR(50) DEFAULT 'NEW'"],
    ['name' => 'icon_class', 'definition' => "VARCHAR(100) DEFAULT 'fas fa-file-alt'"]
];

foreach ($columns_to_add as $column) {
    $check_column = mysqli_query($conn, "SHOW COLUMNS FROM content LIKE '{$column['name']}'");
    if (mysqli_num_rows($check_column) == 0) {
        mysqli_query($conn, "ALTER TABLE content ADD COLUMN {$column['name']} {$column['definition']}");
    }
}

// Create quiz questions table
$create_quiz = "CREATE TABLE IF NOT EXISTS quiz_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_answer CHAR(1) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $create_quiz);

// Create quiz results table
$create_quiz_results = "CREATE TABLE IF NOT EXISTS quiz_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL,
    percentage DECIMAL(5,2) NOT NULL,
    time_taken VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
mysqli_query($conn, $create_quiz_results);

// Fix: Add created_at column if it doesn't exist (for old tables)
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM quiz_results LIKE 'created_at'");
if (mysqli_num_rows($check_column) == 0) {
    mysqli_query($conn, "ALTER TABLE quiz_results ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
}

// Create contact messages table
$create_contact_messages = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
)";
mysqli_query($conn, $create_contact_messages);
?>