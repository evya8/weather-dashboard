<?php
// api/weather.php - Get current weather for a city

require_once '../cors.php';
require_once '../config.php';

// Check if API key is configured
if (OPENWEATHER_API_KEY === 'YOUR_API_KEY_HERE') {
    sendErrorResponse('OpenWeatherMap API key not configured. Please add your API key to config.php', 500);
}

// Get city from query parameter
$city = $_GET['city'] ?? '';

if (empty($city)) {
    sendErrorResponse('City parameter is required');
}

// Build API URL
$url = OPENWEATHER_BASE_URL . '/weather?' . http_build_query([
    'q' => $city,
    'appid' => OPENWEATHER_API_KEY,
    'units' => 'metric'  // Use Celsius
]);

// Make API request
$context = stream_context_create([
    'http' => [
        'timeout' => 10,
        'user_agent' => 'Weather Dashboard/1.0'
    ]
]);

$response = @file_get_contents($url, false, $context);

if ($response === false) {
    sendErrorResponse('Failed to fetch weather data', 500);
}

$weatherData = json_decode($response, true);

if (!$weatherData || isset($weatherData['cod']) && $weatherData['cod'] != 200) {
    $errorMessage = $weatherData['message'] ?? 'City not found';
    sendErrorResponse($errorMessage, 404);
}

// Format the response
$formattedWeather = [
    'city' => $weatherData['name'],
    'country' => $weatherData['sys']['country'],
    'temperature' => round($weatherData['main']['temp']),
    'feels_like' => round($weatherData['main']['feels_like']),
    'humidity' => $weatherData['main']['humidity'],
    'pressure' => $weatherData['main']['pressure'],
    'description' => ucfirst($weatherData['weather'][0]['description']),
    'icon' => $weatherData['weather'][0]['icon'],
    'wind_speed' => $weatherData['wind']['speed'] ?? 0,
    'wind_direction' => $weatherData['wind']['deg'] ?? 0,
    'visibility' => ($weatherData['visibility'] ?? 0) / 1000, // Convert to km
    'timestamp' => date('Y-m-d H:i:s'),
    'sunrise' => date('H:i', $weatherData['sys']['sunrise']),
    'sunset' => date('H:i', $weatherData['sys']['sunset'])
];

sendJSONResponse([
    'success' => true,
    'data' => $formattedWeather
]);
?>
