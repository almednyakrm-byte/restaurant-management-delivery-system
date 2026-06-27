<?php
// Import database connection file
require_once 'db.php';

// Initialize database connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
    $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Connection failed: ' . $e->getMessage()]);
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'You must be logged in to perform this action.']);
    exit;
}

// Check if user is admin for edit and delete operations
function isAdmin() {
    return $_SESSION['role'] === 'admin';
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

    // SQL query structure: Select all records or a specific record by id
    if ($id) {
        $stmt = $pdo->prepare('SELECT * FROM التوصيلات WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $records = $stmt->fetch();
    } else {
        $stmt = $pdo->prepare('SELECT * FROM التوصيلات');
        $stmt->execute();
        $records = $stmt->fetchAll();
    }

    // Output processing: Return records in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($records);
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $data = json_decode(file_get_contents('php://input'), true);
    $name = filter_var($data['name'] ?? null, FILTER_SANITIZE_STRING);
    $description = filter_var($data['description'] ?? null, FILTER_SANITIZE_STRING);

    // Check if required fields are present
    if (!$name || !$description) {
        http_response_code(400);
        echo json_encode(['error' => 'Name and description are required.']);
        exit;
    }

    // SQL query structure: Insert a new record
    $stmt = $pdo->prepare('INSERT INTO التوصيلات (name, description) VALUES (:name, :description)');
    $stmt->execute([':name' => $name, ':description' => $description]);

    // Output processing: Return the newly created record in JSON format
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $pdo->lastInsertId(), 'name' => $name, 'description' => $description]);
}

// Handle PUT requests
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if (!isAdmin()) {
        http_response_code(403);
        echo json_encode(['error' => 'You do not have permission to perform this action.']);
        exit;
    }

    // Validate and sanitize input
    $data = json_decode(file_get_contents('php://input'), true);
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($data['name'] ?? null, FILTER_SANITIZE_STRING);
    $description = filter_var($data['description'] ?? null, FILTER_SANITIZE_STRING);

    // Check if required fields are present
    if (!$id || !$name || !$description) {
        http_response_code(400);
        echo json_encode(['error' => 'Id, name, and description are required.']);
        exit;
    }

    // SQL query structure: Update a record
    $stmt = $pdo->prepare('UPDATE التوصيلات SET name = :name, description = :description WHERE id = :id');
    $stmt->execute([':id' => $id, ':name' => $name, ':description' => $description]);

    // Output processing: Return the updated record in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['id' => $id, 'name' => $name, 'description' => $description]);
}

// Handle DELETE requests
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if (!isAdmin()) {
        http_response_code(403);
        echo json_encode(['error' => 'You do not have permission to perform this action.']);
        exit;
    }

    // Validate and sanitize input
    $data = json_decode(file_get_contents('php://input'), true);
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if required fields are present
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Id is required.']);
        exit;
    }

    // SQL query structure: Delete a record
    $stmt = $pdo->prepare('DELETE FROM التوصيلات WHERE id = :id');
    $stmt->execute([':id' => $id]);

    // Output processing: Return a success message in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Record deleted successfully.']);
}