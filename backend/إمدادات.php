<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method === 'GET') {
    // Validate and sanitize input parameters
    $params = array();
    parse_str($_SERVER['QUERY_STRING'], $params);
    $limit = isset($params['limit']) ? (int)$params['limit'] : 10;
    $offset = isset($params['offset']) ? (int)$params['offset'] : 0;

    // SQL query to retrieve all supplies
    $sql = 'SELECT * FROM إمدادات ORDER BY id LIMIT :limit OFFSET :offset';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    // Process output
    $supplies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($supplies);
    exit;
}

// Handle POST request
if ($method === 'POST') {
    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    if (!isset($input['name']) || !isset($input['quantity'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    // SQL query to insert new supply
    $sql = 'INSERT INTO إمدادات (name, quantity) VALUES (:name, :quantity)';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $input['name'], PDO::PARAM_STR);
    $stmt->bindParam(':quantity', $input['quantity'], PDO::PARAM_INT);
    $stmt->execute();

    // Process output
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Supply created successfully'));
    exit;
}

// Handle PUT request
if ($method === 'PUT') {
    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['quantity'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // SQL query to update supply
    $sql = 'UPDATE إمدادات SET name = :name, quantity = :quantity WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $input['id'], PDO::PARAM_INT);
    $stmt->bindParam(':name', $input['name'], PDO::PARAM_STR);
    $stmt->bindParam(':quantity', $input['quantity'], PDO::PARAM_INT);
    $stmt->execute();

    // Process output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Supply updated successfully'));
    exit;
}

// Handle DELETE request
if ($method === 'DELETE') {
    // Read input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // SQL query to delete supply
    $sql = 'DELETE FROM إمدادات WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $input['id'], PDO::PARAM_INT);
    $stmt->execute();

    // Process output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Supply deleted successfully'));
    exit;
}

// Default response
http_response_code(405);
echo json_encode(array('error' => 'Method not allowed'));
exit;