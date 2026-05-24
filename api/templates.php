<?php
header('Content-Type: application/json');
include_once '../config/dbConfig.php';    // Include the database configuration
include_once '../api/utils/ApiResponse.php';    // Include the response function

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $id = $conn->real_escape_string($_GET['id']);
            $query = "SELECT * FROM templates WHERE id =" . $id;
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                $templates = array();
                while ($row = mysqli_fetch_assoc($result)) {
                    $templates[] = $row;
                }
                sendResponse('success', 'Records found.', $templates);
            } else {
                sendResponse('success', 'No Records found.', [], 404);
            }
        } else if (isset($_GET['ids'])) {
            $ids = $_GET['ids'];
            $idArray = explode(',', $ids);
            $sanitizedIds = array_map(function ($id) use ($conn) {
                return $conn->real_escape_string($id);
            }, $idArray);
            $idList = implode(',', $sanitizedIds);
            $query = "SELECT * FROM templates WHERE id IN ($idList)";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                $templates = array();
                while ($row = mysqli_fetch_assoc($result)) {
                    $templates[] = $row;
                }
                sendResponse('success', 'Records found.', $templates);
            } else {
                sendResponse('success', 'No Records found.', [], 404);
            }
        } else {
            if (isset($_GET['all']) && $_GET['all'] == 'true') {
                $query = "SELECT * FROM templates ORDER BY id DESC";
            } else {
                $query = "SELECT * FROM templates WHERE status = 'Active'";
            }
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                $templates = array();
                while ($row = mysqli_fetch_assoc($result)) {
                    $templates[] = $row;
                }
                sendResponse('success', 'Records found.', $templates);
            } else {
                sendResponse('error', 'No Records found.', [], 404);
            }
        }
        break;
    case 'POST':
        if (!empty($_FILES['image']['name']) && !empty($_POST['title']) && !empty($_POST['link'])) {
            $title = $conn->real_escape_string($_POST['title']);
            $link = $conn->real_escape_string($_POST['link']);
            $status = isset($_POST['status']) ? $conn->real_escape_string($_POST['status']) : 'Active';

            $image = $_FILES['image'];
            $uploadDir = '../uploads/templates/';;

            $uploadFile = $uploadDir . rand(99999999999999, 10000000000000) . basename($image['name']);

            if (move_uploaded_file($image['tmp_name'], $uploadFile)) {
                $iconPath = $conn->real_escape_string($uploadFile);

                $conn->query("INSERT INTO templates (title,link,status,image) VALUES ('$title','$link','$status','$iconPath')");
                sendResponse('success', 'Data inserted', [
                    'id' => $conn->insert_id,
                    'title' => $title,
                    'link' => $link,
                    'image' => $iconPath
                ]);
            } else {
                sendResponse('error', 'Failed to upload icon', null, 500);
            }
        } else {
            sendResponse('error', 'All fields are required', null, 404);
        }
        break;
    case 'DELETE':
        if (isset($_GET['id'])) {
            $id = $conn->real_escape_string($_GET['id']);

            // Delete the subject from the database
            $conn->query("DELETE FROM templates WHERE id = $id");
            sendResponse('success', 'Data and associated image deleted', ['id' => $id]);
        } else {
            sendResponse('error', 'No ID provided');
        }
        break;
    default:
        sendResponse('error', 'Invalid request method');
        break;
}
