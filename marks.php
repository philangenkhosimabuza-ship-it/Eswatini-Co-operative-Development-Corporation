<?php
header('Content-Type: application/json');
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Get all marks
    $sql = "SELECT m.*, 
            CONCAT(s.firstName, ' ', s.lastName) as student_name,
            mo.code as module_code,
            mo.name as module_name
            FROM marks m 
            JOIN students s ON m.student_id = s.id 
            JOIN modules mo ON m.module_id = mo.id 
            ORDER BY m.created_at DESC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        respond(false, 'Query error: ' . $conn->error, []);
    }
    
    $marks = [];
    while ($row = $result->fetch_assoc()) {
        $marks[] = $row;
    }
    
    respond(true, 'Marks retrieved', $marks);

} elseif ($method === 'POST') {
    // Add new mark
    $data = json_decode(file_get_contents('php://input'), true);
    
    $student_id = (int)$data['student_id'];
    $module_id = (int)$data['module_id'];
    $marks = (float)$data['marks'];
    $semester = (int)$data['semester'];
    $remarks = sanitize($data['remarks'] ?? '');
    
    // Check if mark already exists
    $check_sql = "SELECT id FROM marks WHERE student_id = ? AND module_id = ? AND semester = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param('iii', $student_id, $module_id, $semester);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        // Update existing mark
        $row = $check_result->fetch_assoc();
        $mark_id = $row['id'];
        
        $sql = "UPDATE marks SET marks = ?, remarks = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('dsi', $marks, $remarks, $mark_id);
        
        if ($stmt->execute()) {
            respond(true, 'Mark updated successfully', ['id' => $mark_id]);
        } else {
            respond(false, 'Error updating mark: ' . $stmt->error, []);
        }
    } else {
        // Insert new mark
        $sql = "INSERT INTO marks (student_id, module_id, marks, semester, remarks) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            respond(false, 'Prepare error: ' . $conn->error, []);
        }
        
        $stmt->bind_param('iidis', $student_id, $module_id, $marks, $semester, $remarks);
        
        if ($stmt->execute()) {
            respond(true, 'Mark added successfully', ['id' => $stmt->insert_id]);
        } else {
            respond(false, 'Error adding mark: ' . $stmt->error, []);
        }
    }

} elseif ($method === 'DELETE') {
    // Delete mark
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($id === 0) {
        respond(false, 'Invalid mark ID', []);
    }
    
    $sql = "DELETE FROM marks WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        respond(false, 'Prepare error: ' . $conn->error, []);
    }
    
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        respond(true, 'Mark deleted successfully', []);
    } else {
        respond(false, 'Error deleting mark: ' . $stmt->error, []);
    }

} else {
    respond(false, 'Invalid request method', []);
}

$conn->close();
?>