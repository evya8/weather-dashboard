<?php
// api/forecast.php - Get 5-day weather forecast for a city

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

// Build API URL for 5-day forecast
$url = OPENWEATHER_BASE_URL . '/forecast?' . http_build_query([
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
    sendErrorResponse('Failed to fetch forecast data', 500);
}

$forecastData = json_decode($response, true);

if (!$forecastData || isset($forecastData['cod']) && $forecastData['cod'] != '200') {
    $errorMessage = $forecastData['message'] ?? 'City not found';
    sendErrorResponse($errorMessage, 404);
}

// Process and format forecast data
$formattedForecast = [
    'city' => $forecastData['city']['name'],
    'country' => $forecastData['city']['country'],
    'forecast' => []
];

// Group forecast by day
$dailyForecasts = [];
foreach ($forecastData['list'] as $item) {
    $date = date('Y-m-d', $item['dt']);
    $time = date('H:i', $item['dt']);
    
    if (!isset($dailyForecasts[$date])) {
        $dailyForecasts[$date] = [
            'date' => $date,
            'day_name' => date('l', $item['dt']),
            'items' => [],
            'min_temp' => $item['main']['temp'],
            'max_temp' => $item['main']['temp'],
            'main_weather' => $item['weather'][0]['main'],
            'description' => $item['weather'][0]['description'],
            'icon' => $item['weather'][0]['icon']
        ];
    }
    
    // Update min/max temperatures
    $dailyForecasts[$date]['min_temp'] = min($dailyForecasts[$date]['min_temp'], $item['main']['temp']);
    $dailyForecasts[$date]['max_temp'] = max($dailyForecasts[$date]['max_temp'], $item['main']['temp']);
    
    // Add hourly data for charts
    $dailyForecasts[$date]['items'][] = [
        'time' => $time,
        'datetime' => date('Y-m-d H:i:s', $item['dt']),
        'temperature' => round($item['main']['temp']),
        'feels_like' => round($item['main']['feels_like']),
        'humidity' => $item['main']['humidity'],
        'description' => $item['weather'][0]['description'],
        'icon' => $item['weather'][0]['icon'],
        'wind_speed' => $item['wind']['speed'] ?? 0,
        'precipitation' => $item['rain']['3h'] ?? $item['snow']['3h'] ?? 0
    ];
}

// Format daily forecasts
foreach ($dailyForecasts as $day) {
    $formattedForecast['forecast'][] = [
        'date' => $day['date'],
        'day_name' => $day['day_name'],
        'min_temp' => round($day['min_temp']),
        'max_temp' => round($day['max_temp']),
        'description' => ucfirst($day['description']),
        'icon' => $day['icon'],
        'hourly_data' => $day['items']
    ];
}

// Limit to 5 days
$formattedForecast['forecast'] = array_slice($formattedForecast['forecast'], 0, 5);

sendJSONResponse([
    'success' => true,
    'data' => $formattedForecast
]);
?>
