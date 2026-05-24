<?php
header('Content-Type: application/json');
include_once '../utils/ApiResponse.php';

// In a stateless REST API using cookies for the frontend, logout usually means the frontend deletes the cookie.
sendResponse('success', 'Logged out successfully');
