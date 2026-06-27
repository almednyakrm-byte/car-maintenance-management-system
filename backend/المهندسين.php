<?php
require_once 'db.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if the user is an admin
if ($method === 'PUT' || $method === 'DELETE') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
}

// Get the input data
$input = json_decode(file_get_contents('php://input'), true);

// Validate the input data
if (!$input) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Handle the request
if ($method === 'GET') {
    // Get all engineers
    $stmt = $pdo->prepare('SELECT * FROM المهندسين');
    $stmt->execute();
    $engineers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($engineers);
} elseif ($method === 'POST') {
    // Create a new engineer
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare('INSERT INTO المهندسين (name, email, phone) VALUES (:name, :email, :phone)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array('message' => 'Engineer created successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Error creating engineer'));
    }
} elseif ($method === 'PUT') {
    // Update an engineer
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare('UPDATE المهندسين SET name = :name, email = :email, phone = :phone WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Engineer updated successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Error updating engineer'));
    }
} elseif ($method === 'DELETE') {
    // Delete an engineer
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare('DELETE FROM المهندسين WHERE id = :id');
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Engineer deleted successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Error deleting engineer'));
    }
}