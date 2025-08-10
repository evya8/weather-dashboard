<?php
// cors.php - Handle CORS for cross-origin requests from Vue.js frontend

require_once 'config.php';

function handleCORS() {
    // TEMPORARY: Allow all origins for testing
    header("Access-Control-Allow-Origin: *");
    
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    
    // Handle preflight OPTIONS request
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
}

function sendJSONResponse($data, $statusCode = 200) {
    header('Content-Type: application/json');
    http_response_code($statusCode);
    echo json_encode($data);
    exit();
}

function sendErrorResponse($message, $statusCode = 400) {
    sendJSONResponse([
        'error' => true,
        'message' => $message
    ], $statusCode);
}

// Call CORS handler
handleCORS();
?>
