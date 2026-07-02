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
    // Validate and sanitize input
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

    // Check if user is admin or trying to access their own data
    if ($userRole === 'admin' || $id === $userID) {
        try {
            // Prepare and execute SELECT query
            $stmt = $pdo->prepare('SELECT * FROM تخزين WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            // Fetch and return data
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($data);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(array('error' => 'Internal Server Error'));
        }
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
} elseif ($method === 'POST') {
    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);

    // Check if user is admin or trying to create new data
    if ($userRole === 'admin') {
        try {
            // Prepare and execute INSERT query
            $stmt = $pdo->prepare('INSERT INTO تخزين (name, description) VALUES (:name, :description)');
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->execute();

            // Return created ID
            $id = $pdo->lastInsertId();
            http_response_code(201);
            header('Content-Type: application/json');
            echo json_encode(array('id' => $id));
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(array('error' => 'Internal Server Error'));
        }
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
} elseif ($method === 'PUT') {
    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $id = filter_var($input['id'], FILTER_VALIDATE_INT);
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);

    // Check if user is admin or trying to update their own data
    if ($userRole === 'admin' || $id === $userID) {
        try {
            // Prepare and execute UPDATE query
            $stmt = $pdo->prepare('UPDATE تخزين SET name = :name, description = :description WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->execute();

            // Return updated ID
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('id' => $id));
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(array('error' => 'Internal Server Error'));
        }
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
} elseif ($method === 'DELETE') {
    // Validate and sanitize input
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

    // Check if user is admin or trying to delete their own data
    if ($userRole === 'admin' || $id === $userID) {
        try {
            // Prepare and execute DELETE query
            $stmt = $pdo->prepare('DELETE FROM تخزين WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            // Return deleted ID
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('id' => $id));
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(array('error' => 'Internal Server Error'));
        }
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
}