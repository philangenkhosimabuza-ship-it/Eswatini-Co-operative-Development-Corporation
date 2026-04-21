<?php
header('Content-Type: application/json');
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Get all students
    $sql = "SELECT s.*, COUNT(m.id) as marks_count 
            FROM students s 
            LEFT JOIN marks m ON s.id = m.student_id 
            GROUP BY s.id 
            ORDER BY s.created_at DESC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        respond(false, 'Query error: ' . $conn->error, []);
    }
    
    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    
    respond(true, 'Students retrieved', $students);

} elseif ($method === 'POST') {
    // Add new student
    $data = json_decode(file_get_contents('php://input'), true);
    
    $firstName = sanitize($data['firstName']);
    $lastName = sanitize($data['lastName']);
    $email = sanitize($data['email']);
    $class = sanitize($data['class']);
    
    $sql = "INSERT INTO students (firstName, lastName, email, class) 
            VALUES (?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        respond(false, 'Prepare error: ' . $conn->error, []);
    }
    
    $stmt->bind_param('ssss', $firstName, $lastName, $email, $class);
    
    if ($stmt->execute()) {
        respond(true, 'Student added successfully', ['id' => $stmt->insert_id]);
    } else {
        respond(false, 'Error adding student: ' . $stmt->error, []);
    }

} elseif ($method === 'DELETE') {
    // Delete student
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($id === 0) {
        respond(false, 'Invalid student ID', []);
    }
    
    $sql = "DELETE FROM students WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        respond(false, 'Prepare error: ' . $conn->error, []);
    }
    
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        respond(true, 'Student deleted successfully', []);
    } else {
        respond(false, 'Error deleting student: ' . $stmt->error, []);
    }

} else {
    respond(false, 'Invalid request method', []);
}

$conn->close();
?>