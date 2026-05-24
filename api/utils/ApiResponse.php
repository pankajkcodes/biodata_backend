<?php

function sendResponse($status, $message, $data = [], $statusCode = 200) {
    http_response_code($statusCode); // Set the HTTP status code

    $response = json_encode([
        'status' => $status,
        'statusCode' => $statusCode, // Include the status code in the response
        'message' => $message,
        'data' => $data
    ]);

    if (json_last_error() !== JSON_ERROR_NONE) {
        $response = json_encode([
            'status' => 'error',
            'statusCode' => 500, // Set to a general error code
            'message' => 'JSON encoding error: ' . json_last_error_msg(),
            'data' => []
        ]);
    }

    echo $response;
}