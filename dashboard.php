<?php
header('Content-Type: application/json');
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Get dashboard statistics
    
    // Total students
    $result = $conn->query("SELECT COUNT(*) as total FROM students");
    $total_students = $result->fetch_assoc()['total'];
    
    // Total modules
    $result = $conn->query("SELECT COUNT(*) as total FROM modules");
    $total_modules = $result->fetch_assoc()['total'];
    
    // Total marks
    $result = $conn->query("SELECT COUNT(*) as total FROM marks");
    $total_marks = $result->fetch_assoc()['total'];
    
    // Average marks
    $result = $conn->query("SELECT AVG(marks) as average FROM marks");
    $average_marks = round($result->fetch_assoc()['average'] ?? 0, 1);
    
    respond(true, 'Dashboard data retrieved', [
        'total_students' => $total_students,
        'total_modules' => $total_modules,
        'total_marks' => $total_marks,
        'average_marks' => $average_marks
    ]);

} else {
    respond(false, 'Invalid request method', []);
}

$conn->close();
?>