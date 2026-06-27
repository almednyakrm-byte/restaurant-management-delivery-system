<?php
require_once 'db.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Get the user role and ID from the session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if the user is logged in
if ($userRole !== 'admin' && $userRole !== 'user') {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Handle GET requests
if ($method === 'GET') {
    // Get the request parameters
    $params = json_decode(file_get_contents('php://input'), true);

    // Validate the parameters
    if (!isset($params['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize the parameters
    $id = intval($params['id']);

    // Prepare the SQL query
    $stmt = $pdo->prepare('SELECT * FROM الطلبات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Fetch the result
    $result = $stmt->fetch();

    // Check if the result exists
    if ($result) {
        http_response_code(200);
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
}

// Handle POST requests
if ($method === 'POST') {
    // Get the request body
    $body = json_decode(file_get_contents('php://input'), true);

    // Validate the request body
    if (!isset($body['name']) || !isset($body['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize the request body
    $name = trim($body['name']);
    $description = trim($body['description']);

    // Prepare the SQL query
    $stmt = $pdo->prepare('INSERT INTO الطلبات (name, description, created_by) VALUES (:name, :description, :created_by)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':created_by', $userID);
    $stmt->execute();

    // Get the last inserted ID
    $id = $pdo->lastInsertId();

    // Return the inserted ID
    http_response_code(201);
    echo json_encode(['id' => $id]);
}

// Handle PUT requests
if ($method === 'PUT') {
    // Get the request parameters
    $params = json_decode(file_get_contents('php://input'), true);

    // Validate the parameters
    if (!isset($params['id']) || !isset($params['name']) || !isset($params['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize the parameters
    $id = intval($params['id']);
    $name = trim($params['name']);
    $description = trim($params['description']);

    // Check if the user is an admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('UPDATE الطلبات SET name = :name, description = :description, updated_by = :updated_by WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':updated_by', $userID);
    $stmt->execute();

    // Check if the update was successful
    if ($stmt->rowCount() === 1) {
        http_response_code(200);
        echo json_encode(['message' => 'Updated successfully']);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
}

// Handle DELETE requests
if ($method === 'DELETE') {
    // Get the request parameters
    $params = json_decode(file_get_contents('php://input'), true);

    // Validate the parameters
    if (!isset($params['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize the parameters
    $id = intval($params['id']);

    // Check if the user is an admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('DELETE FROM الطلبات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Check if the delete was successful
    if ($stmt->rowCount() === 1) {
        http_response_code(200);
        echo json_encode(['message' => 'Deleted successfully']);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
}