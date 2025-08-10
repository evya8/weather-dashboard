<?php
// config.php - Add your actual OpenWeatherMap API key here

// OpenWeatherMap API Configuration
define('OPENWEATHER_API_KEY', '00709c711f9991c1a54ad2cd799c5f91');  // Replace with your actual API key
define('OPENWEATHER_BASE_URL', 'https://api.openweathermap.org/data/2.5');

// CORS Configuration
define('ALLOWED_ORIGINS', [
    'http://localhost:5173',  // Vue.js dev server
    'http://localhost:3000',  // Alternative Vue.js port
    'http://127.0.0.1:5173',
    'http://127.0.0.1:3000'
]);

// Database Configuration (using JSON files for simplicity)
define('ALERTS_FILE', __DIR__ . '/data/alerts.json');

// Ensure data directory exists
if (!file_exists(__DIR__ . '/data')) {
    mkdir(__DIR__ . '/data', 0755, true);
}
?>
