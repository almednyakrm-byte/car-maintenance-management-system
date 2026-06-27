<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their user data
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array('status' => 'logged_in', 'user_id' => $user_id, 'username' => $username);
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register or login
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Check if the user is trying to register
    if ($action == 'register') {
        // Check if all required fields are present
        if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Check if the username and email are not empty
            if (!empty($username) && !empty($email)) {
                // Check if the email is valid
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    // Check if the username and email are not already taken
                    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
                    $stmt->bind_param("ss", $username, $email);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result->num_rows > 0) {
                        // If the username or email is already taken, return an error message
                        $response = array('status' => 'error', 'message' => 'Username or email already taken');
                        echo json_encode($response);
                        exit;
                    }

                    // Hash the password using password_hash()
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    // Insert the user into the database
                    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $username, $email, $hashed_password);
                    $stmt->execute();

                    // Return a success message
                    $response = array('status' => 'success', 'message' => 'User registered successfully');
                    echo json_encode($response);
                    exit;
                } else {
                    // If the email is not valid, return an error message
                    $response = array('status' => 'error', 'message' => 'Invalid email');
                    echo json_encode($response);
                    exit;
                }
            } else {
                // If the username or email is empty, return an error message
                $response = array('status' => 'error', 'message' => 'Username and email are required');
                echo json_encode($response);
                exit;
            }
        } else {
            // If any of the required fields are missing, return an error message
            $response = array('status' => 'error', 'message' => 'Missing required fields');
            echo json_encode($response);
            exit;
        }
    }

    // Check if the user is trying to login
    elseif ($action == 'login') {
        // Check if all required fields are present
        if (isset($_POST['username']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Check if the username is not empty
            if (!empty($username)) {
                // Check if the password is not empty
                if (!empty($password)) {
                    // Check if the username and password are not already taken
                    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
                    $stmt->bind_param("s", $username);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result->num_rows > 0) {
                        // Get the user's data from the database
                        $row = $result->fetch_assoc();
                        $hashed_password = $row['password'];

                        // Verify the password using password_verify()
                        if (password_verify($password, $hashed_password)) {
                            // If the password is correct, log the user in
                            $_SESSION['user_id'] = $row['id'];
                            $_SESSION['username'] = $username;
                            $response = array('status' => 'logged_in', 'user_id' => $_SESSION['user_id'], 'username' => $_SESSION['username']);
                            echo json_encode($response);
                            exit;
                        } else {
                            // If the password is incorrect, return an error message
                            $response = array('status' => 'error', 'message' => 'Invalid password');
                            echo json_encode($response);
                            exit;
                        }
                    } else {
                        // If the username is not found, return an error message
                        $response = array('status' => 'error', 'message' => 'Invalid username');
                        echo json_encode($response);
                        exit;
                    }
                } else {
                    // If the password is empty, return an error message
                    $response = array('status' => 'error', 'message' => 'Password is required');
                    echo json_encode($response);
                    exit;
                }
            } else {
                // If the username is empty, return an error message
                $response = array('status' => 'error', 'message' => 'Username is required');
                echo json_encode($response);
                exit;
            }
        } else {
            // If any of the required fields are missing, return an error message
            $response = array('status' => 'error', 'message' => 'Missing required fields');
            echo json_encode($response);
            exit;
        }
    }

    // If the action is neither login nor register, return an error message
    else {
        $response = array('status' => 'error', 'message' => 'Invalid action');
        echo json_encode($response);
        exit;
    }
}

// If the user is not logged in, return a JSON response with their session status
$response = array('status' => 'logged_out');
echo json_encode($response);
exit;

// Close the database connection
$conn->close();
?>