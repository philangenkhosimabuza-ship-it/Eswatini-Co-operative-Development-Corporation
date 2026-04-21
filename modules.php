<?php
header('Content-Type: application/json');
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Get all modules
    $sql = "SELECT m.*, COUNT(mk.id) as marks_count 
            FROM modules m 
            LEFT JOIN marks mk ON m.id = mk.module_id 
            GROUP BY m.id 
            ORDER BY m.created_at DESC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        respond(false, 'Query error: ' . $conn->error, []);
    }
    
    $modules = [];
    while ($row = $result->fetch_assoc()) {
        $modules[] = $row;
    }
    
    respond(true, 'Modules retrieved', $modules);

} elseif ($method === 'POST') {
    // Add new module
    $data = json_decode(file_get_contents('php://input'), true);
    
    $name = sanitize($data['name']);
    $code = sanitize($data['code']);
    $description = sanitize($data['description'] ?? '');
    
    $sql = "INSERT INTO modules (name, code, description) 
            VALUES (?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        respond(false, 'Prepare error: ' . $conn->error, []);
    }
    
    $stmt->bind_param('sss', $name, $code, $description);
    
    if ($stmt->execute()) {
        respond(true, 'Module added successfully', ['id' => $stmt->insert_id]);
    } else {
        respond(false, 'Error adding module: ' . $stmt->error, []);
    }

} elseif ($method === 'DELETE') {
    // Delete module
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($id === 0) {
        respond(false, 'Invalid module ID', []);
    }
    
    $sql = "DELETE FROM modules WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        respond(false, 'Prepare error: ' . $conn->error, []);
    }
    
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        respond(true, 'Module deleted successfully', []);
    } else {
        respond(false, 'Error deleting module: ' . $stmt->error, []);
    }

} else {
    respond(false, 'Invalid request method', []);
}

$conn->close();
?>