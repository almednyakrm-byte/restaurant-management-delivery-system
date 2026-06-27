<?php
// Start the session to store user data
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return their status as JSON
    echo json_encode(['status' => 'logged_in', 'user_id' => $_SESSION['user_id']]);
    exit;
}

// Handle the login action
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the required fields are set
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // Prepare the SQL query to select the user
    $stmt = $db->prepare('SELECT * FROM users WHERE username = :username');
    $stmt->bindParam(':username', $_POST['username']);
    $stmt->execute();

    // Fetch the user data
    $user = $stmt->fetch();

    // Check if the user exists and the password is correct
    if ($user && password_verify($_POST['password'], $user['password'])) {
        // If the password is correct, log the user in and return their status as JSON
        $_SESSION['user_id'] = $user['id'];
        echo json_encode(['status' => 'logged_in', 'user_id' => $_SESSION['user_id']]);
    } else {
        // If the password is incorrect, return an error message as JSON
        echo json_encode(['error' => 'Invalid username or password']);
    }
    exit;
}

// Handle the register action
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the required fields are set
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password']) || !isset($_POST['confirm_password'])) {
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // Check if the password and confirm password match
    if ($_POST['password'] !== $_POST['confirm_password']) {
        echo json_encode(['error' => 'Passwords do not match']);
        exit;
    }

    // Check if the username and email are valid
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $_POST['username'])) {
        echo json_encode(['error' => 'Invalid username']);
        exit;
    }
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['error' => 'Invalid email']);
        exit;
    }

    // Prepare the SQL query to insert the new user
    $stmt = $db->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
    $stmt->bindParam(':username', $_POST['username']);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':password', password_hash($_POST['password'], PASSWORD_DEFAULT));
    $stmt->execute();

    // Return a success message as JSON
    echo json_encode(['status' => 'registered']);
    exit;
}

// Handle the logout action
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    echo json_encode(['status' => 'logged_out']);
    exit;
}


This script handles the following actions:

*   Checks the current session status (logged in or not) and returns the user ID if logged in.
*   Handles the login action by verifying the username and password using prepared statements and password verification.
*   Handles the register action by inserting a new user into the database with hashed password and returns a success message if registration is successful.
*   Handles the logout action by destroying the session and returning a logged out status.