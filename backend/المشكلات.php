<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/get' => 'getProblems',
    '/create' => 'createProblem',
    '/edit/:id' => 'editProblem',
    '/delete/:id' => 'deleteProblem'
);

// Get route
$match = null;
foreach ($routes as $route => $method) {
    if (strpos($route, '/') !== false) {
        $routeParts = explode('/', $route);
        if (count($routeParts) == 2 && $routeParts[0] == 'edit' && $routeParts[1] == ':id') {
            if (isset($input['id']) && is_numeric($input['id'])) {
                $match = $route;
                break;
            }
        } elseif (count($routeParts) == 1 && $routeParts[0] == 'get') {
            $match = $route;
            break;
        }
    } elseif ($route == $route) {
        $match = $route;
        break;
    }
}

// Call method
if ($match) {
    $method = $routes[$match];
    $response = $method($match, $input);
} else {
    http_response_code(404);
    echo json_encode(array('error' => 'Not Found'));
}

// Output response
header('Content-Type: application/json');
echo json_encode($response);

// Methods
function getProblems($route, $input) {
    global $db;
    $stmt = $db->prepare('SELECT * FROM المشكلات');
    $stmt->execute();
    $problems = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return array('problems' => $problems);
}

function createProblem($route, $input) {
    global $db;
    // Validate input
    if (!isset($input['title']) || !isset($input['description'])) {
        http_response_code(400);
        return array('error' => 'Invalid request');
    }
    
    // Sanitize input
    $title = htmlspecialchars($input['title']);
    $description = htmlspecialchars($input['description']);
    
    // Check if user is admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        return array('error' => 'Forbidden');
    }
    
    // Insert problem
    $stmt = $db->prepare('INSERT INTO المشكلات (title, description) VALUES (:title, :description)');
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    
    return array('message' => 'Problem created successfully');
}

function editProblem($route, $input) {
    global $db;
    // Validate input
    if (!isset($input['id']) || !isset($input['title']) || !isset($input['description'])) {
        http_response_code(400);
        return array('error' => 'Invalid request');
    }
    
    // Sanitize input
    $id = intval($input['id']);
    $title = htmlspecialchars($input['title']);
    $description = htmlspecialchars($input['description']);
    
    // Check if user is admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        return array('error' => 'Forbidden');
    }
    
    // Update problem
    $stmt = $db->prepare('UPDATE المشكلات SET title = :title, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    
    return array('message' => 'Problem updated successfully');
}

function deleteProblem($route, $input) {
    global $db;
    // Validate input
    if (!isset($input['id'])) {
        http_response_code(400);
        return array('error' => 'Invalid request');
    }
    
    // Sanitize input
    $id = intval($input['id']);
    
    // Check if user is admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        return array('error' => 'Forbidden');
    }
    
    // Delete problem
    $stmt = $db->prepare('DELETE FROM المشكلات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    return array('message' => 'Problem deleted successfully');
}