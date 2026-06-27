<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/cars' => array(
        'GET' => 'getCars',
        'POST' => 'createCar'
    ),
    '/cars/:id' => array(
        'GET' => 'getCar',
        'PUT' => 'updateCar',
        'DELETE' => 'deleteCar'
    )
);

// Get route
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];
$parts = explode('/', $uri);
$parts = array_filter($parts);
$parts = array_map('intval', $parts);
$parts = array_filter($parts);

// Get route parameters
$route = $parts[0];
$params = array_slice($parts, 1);

// Get route handler
if (isset($routes[$route][$method])) {
    $handler = $routes[$route][$method];
} else {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Call route handler
$handler($params);

function getCars() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM cars');
    $stmt->execute();
    $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($cars);
}

function getCar($params) {
    global $db;
    if (count($params) !== 1) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    $id = $params[0];
    $stmt = $db->prepare('SELECT * FROM cars WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $car = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$car) {
        http_response_code(404);
        echo json_encode(array('error' => 'Car not found'));
        exit;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($car);
}

function createCar() {
    global $db;
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $db->prepare('INSERT INTO cars (name, price) VALUES (:name, :price)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':price', $price);
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array('message' => 'Car created successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to create car'));
    }
}

function updateCar($params) {
    global $db;
    if (count($params) !== 1) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    $id = $params[0];
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $db->prepare('UPDATE cars SET name = :name, price = :price WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':price', $price);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Car updated successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to update car'));
    }
}

function deleteCar($params) {
    global $db;
    if (count($params) !== 1) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid ID'));
        exit;
    }
    $id = $params[0];
    $stmt = $db->prepare('DELETE FROM cars WHERE id = :id');
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Car deleted successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to delete car'));
    }
}

?>