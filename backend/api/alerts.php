<?php
// api/alerts.php - Manage weather alerts and temperature thresholds

require_once '../cors.php';
require_once '../config.php';

// Load existing alerts
function loadAlerts() {
    if (file_exists(ALERTS_FILE)) {
        $content = file_get_contents(ALERTS_FILE);
        return json_decode($content, true) ?? [];
    }
    return [];
}

// Save alerts
function saveAlerts($alerts) {
    return file_put_contents(ALERTS_FILE, json_encode($alerts, JSON_PRETTY_PRINT));
}

// Get method - retrieve all alerts
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $alerts = loadAlerts();
    sendJSONResponse([
        'success' => true,
        'data' => $alerts
    ]);
}

// POST method - create or update alert
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data) {
        sendErrorResponse('Invalid JSON data');
    }
    
    // Validate required fields
    $requiredFields = ['city', 'type', 'threshold'];
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            sendErrorResponse("Field '$field' is required");
        }
    }
    
    // Validate alert type
    if (!in_array($data['type'], ['min_temp', 'max_temp'])) {
        sendErrorResponse('Alert type must be either "min_temp" or "max_temp"');
    }
    
    // Validate threshold
    if (!is_numeric($data['threshold'])) {
        sendErrorResponse('Threshold must be a number');
    }
    
    $alerts = loadAlerts();
    
    // Create new alert
    $alert = [
        'id' => uniqid(),
        'city' => trim($data['city']),
        'type' => $data['type'],
        'threshold' => (float)$data['threshold'],
        'enabled' => $data['enabled'] ?? true,
        'created_at' => date('Y-m-d H:i:s'),
        'triggered_at' => null
    ];
    
    $alerts[] = $alert;
    
    if (saveAlerts($alerts)) {
        sendJSONResponse([
            'success' => true,
            'message' => 'Alert created successfully',
            'data' => $alert
        ]);
    } else {
        sendErrorResponse('Failed to save alert', 500);
    }
}

// PUT method - update existing alert
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data || !isset($data['id'])) {
        sendErrorResponse('Alert ID is required');
    }
    
    $alerts = loadAlerts();
    $alertIndex = null;
    
    // Find alert by ID
    foreach ($alerts as $index => $alert) {
        if ($alert['id'] === $data['id']) {
            $alertIndex = $index;
            break;
        }
    }
    
    if ($alertIndex === null) {
        sendErrorResponse('Alert not found', 404);
    }
    
    // Update alert fields
    if (isset($data['enabled'])) {
        $alerts[$alertIndex]['enabled'] = (bool)$data['enabled'];
    }
    if (isset($data['threshold']) && is_numeric($data['threshold'])) {
        $alerts[$alertIndex]['threshold'] = (float)$data['threshold'];
    }
    
    if (saveAlerts($alerts)) {
        sendJSONResponse([
            'success' => true,
            'message' => 'Alert updated successfully',
            'data' => $alerts[$alertIndex]
        ]);
    } else {
        sendErrorResponse('Failed to update alert', 500);
    }
}

// DELETE method - remove alert
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $alertId = $_GET['id'] ?? '';
    
    if (empty($alertId)) {
        sendErrorResponse('Alert ID is required');
    }
    
    $alerts = loadAlerts();
    $newAlerts = array_filter($alerts, function($alert) use ($alertId) {
        return $alert['id'] !== $alertId;
    });
    
    if (count($newAlerts) === count($alerts)) {
        sendErrorResponse('Alert not found', 404);
    }
    
    if (saveAlerts(array_values($newAlerts))) {
        sendJSONResponse([
            'success' => true,
            'message' => 'Alert deleted successfully'
        ]);
    } else {
        sendErrorResponse('Failed to delete alert', 500);
    }
}

// Check alerts against current weather
function checkAlerts($city, $currentTemp) {
    $alerts = loadAlerts();
    $triggeredAlerts = [];
    
    foreach ($alerts as &$alert) {
        if (!$alert['enabled'] || strcasecmp($alert['city'], $city) !== 0) {
            continue;
        }
        
        $isTriggered = false;
        
        if ($alert['type'] === 'min_temp' && $currentTemp <= $alert['threshold']) {
            $isTriggered = true;
        } elseif ($alert['type'] === 'max_temp' && $currentTemp >= $alert['threshold']) {
            $isTriggered = true;
        }
        
        if ($isTriggered) {
            $alert['triggered_at'] = date('Y-m-d H:i:s');
            $triggeredAlerts[] = $alert;
        }
    }
    
    if (!empty($triggeredAlerts)) {
        saveAlerts($alerts);
    }
    
    return $triggeredAlerts;
}

// If no valid method, return error
sendErrorResponse('Invalid request method', 405);
?>
