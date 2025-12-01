<?php
// Database configuration
define('DB_TYPE', getenv('DB_TYPE') ?: 'sqlite');
define('DB_PATH', getenv('DB_PATH') ?: '/var/www/html/data/users.db');

// Security Levels
define('SECURITY_LEVEL', getenv('SECURITY_LEVEL') ?: 'low');

// Function to get database connection
function get_db_connection() {
    try {
        $data_dir = dirname(DB_PATH);
        if (!is_dir($data_dir)) {
            mkdir($data_dir, 0777, true);
        }
        
        if (DB_TYPE === 'sqlite') {
            $db = new PDO('sqlite:' . DB_PATH);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $db;
        }
        // Add other database types here if needed
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
    return null;
}

// Initialize database if it doesn't exist
function init_database() {
    if (DB_TYPE === 'sqlite' && !file_exists(DB_PATH)) {
        $db = get_db_connection();
        $db->exec("CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            profile_picture VARCHAR(255) DEFAULT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            last_login DATETIME DEFAULT NULL
        )");
    }
}

// Call init to ensure DB is ready
init_database();