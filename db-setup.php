<?php
/**
 * Database Setup Script
 * Run this once to create all tables
 */

$conn = new mysqli('localhost', 'root', '', '');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS school_marks";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

$conn->select_db('school_marks');

// Create students table
$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    firstName VARCHAR(100) NOT NULL,
    lastName VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    class VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "Students table created<br>";
} else {
    echo "Error: " . $conn->error . "<br>";
}

// Create modules table
$sql = "CREATE TABLE IF NOT EXISTS modules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "Modules table created<br>";
} else {
    echo "Error: " . $conn->error . "<br>";
}

// Create marks table
$sql = "CREATE TABLE IF NOT EXISTS marks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    module_id INT NOT NULL,
    marks DECIMAL(5,2) NOT NULL,
    semester INT NOT NULL,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_module (module_id)
)";
if ($conn->query($sql) === TRUE) {
    echo "Marks table created<br>";
} else {
    echo "Error: " . $conn->error . "<br>";
}

echo "<br>Database setup complete! You can delete this file now.";

$conn->close();
?>