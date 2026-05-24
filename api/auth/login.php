<?php
header('Content-Type: application/json');
include_once '../../config/dbConfig.php';
include_once '../utils/ApiResponse.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $username = $conn->real_escape_string($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        sendResponse('error', 'Username and password are required', null, 400);
        exit;
    }

    // Query the database securely
    $query = "SELECT * FROM admins WHERE username = '$username'";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        
        // Verify the hashed password
        if (password_verify($password, $admin['password'])) {
            sendResponse('success', 'Login successful', ['role' => 'admin']);
        } else {
            sendResponse('error', 'Invalid credentials', null, 401);
        }
    } else {
        sendResponse('error', 'Invalid credentials', null, 401);
    }
} else {
    sendResponse('error', 'Invalid request method', null, 405);
}
