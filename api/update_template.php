<?php
header('Content-Type: application/json');
include_once '../config/dbConfig.php';
include_once '../api/utils/ApiResponse.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $id = isset($_POST['id']) ? $conn->real_escape_string($_POST['id']) : null;
    $title = isset($_POST['title']) ? $conn->real_escape_string($_POST['title']) : '';
    $link = isset($_POST['link']) ? $conn->real_escape_string($_POST['link']) : '';
    $status = isset($_POST['status']) ? $conn->real_escape_string($_POST['status']) : 'Active';

    if (empty($id) || empty($title) || empty($link)) {
        sendResponse('error', 'ID, Title, and Link are required', null, 400);
        exit;
    }

    $iconPath = null;
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image'];
        $uploadDir = '../uploads/templates/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $uploadFile = $uploadDir . rand(99999999999999, 10000000000000) . basename($image['name']);
        if (move_uploaded_file($image['tmp_name'], $uploadFile)) {
            $iconPath = $conn->real_escape_string($uploadFile);
        } else {
            sendResponse('error', 'Failed to upload icon', null, 500);
            exit;
        }
    }

    // Update Existing Template
    if ($iconPath) {
        $query = "UPDATE templates SET title='$title', link='$link', status='$status', image='$iconPath' WHERE id=$id";
    } else {
        $query = "UPDATE templates SET title='$title', link='$link', status='$status' WHERE id=$id";
    }
    
    if ($conn->query($query)) {
        sendResponse('success', 'Template updated successfully', ['id' => $id]);
    } else {
        sendResponse('error', 'Database update failed', null, 500);
    }
} else {
    sendResponse('error', 'Invalid request method. Expected POST', null, 405);
}
