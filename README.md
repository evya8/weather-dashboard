# Weather Dashboard - PHP & Vue.js

A weather dashboard application built with PHP backend and Vue.js frontend, featuring current weather, 5-day forecast, and customizable weather alerts.

## Features

1. **Current Weather Display** - Shows current weather for user's location or searched city
2. **5-Day Forecast** - Displays weather forecast with interactive charts
3. **Weather Alerts** - Set temperature thresholds and receive visual alerts

## Prerequisites

### PHP Setup
- **PHP 7.4 or higher** - Download from [php.net](https://www.php.net/downloads.php)
- **Composer** (PHP package manager) - Download from [getcomposer.org](https://getcomposer.org/)

### Node.js Setup (for Vue.js)
- **Node.js 16 or higher** - Download from [nodejs.org](https://nodejs.org/)
- **npm** (comes with Node.js)

### API Key
- Get a free API key from [OpenWeatherMap](https://openweathermap.org/api)

## Installation & Setup

### 1. Clone/Download this project
```bash
cd /path/to/this/project
```

### 2. Backend Setup (PHP)
```bash
cd backend
# Install PHP dependencies (if any)
composer install

# Copy and configure the API key
cp config.example.php config.php
# Edit config.php and add your OpenWeatherMap API key
```

### 3. Frontend Setup (Vue.js)
```bash
cd frontend
# Install Node.js dependencies
npm install
```

### 4. Start the Application

#### Terminal 1 - Start PHP Backend Server
```bash
cd backend
php -S localhost:8000
```

#### Terminal 2 - Start Vue.js Frontend
```bash
cd frontend
npm run dev
```

### 5. Access the Application
- Frontend: http://localhost:5173 (Vue.js dev server)
- Backend API: http://localhost:8000 (PHP server)

## Project Structure

```
php-vue-weather-dashboard/
├── backend/
│   ├── api/
│   │   ├── weather.php          # Current weather endpoint
│   │   ├── forecast.php         # 5-day forecast endpoint
│   │   └── alerts.php           # Weather alerts endpoint
│   ├── config.php               # Configuration file
│   ├── cors.php                 # CORS handling
│   └── composer.json            # PHP dependencies
├── frontend/
│   ├── public/
│   ├── src/
│   │   ├── components/
│   │   │   ├── CurrentWeather.vue
│   │   │   ├── WeatherForecast.vue
│   │   │   └── WeatherAlerts.vue
│   │   ├── App.vue
│   │   └── main.js
│   ├── package.json             # Node.js dependencies
│   └── vite.config.js           # Vue.js build configuration
└── README.md
```

## Usage

1. **Search for Weather**: Enter a city name in the search box
2. **View Current Weather**: See temperature, humidity, wind speed, and conditions
3. **Check 5-Day Forecast**: View forecast with temperature charts
4. **Set Alerts**: Configure temperature thresholds to receive visual notifications

## API Endpoints

- `GET /api/weather.php?city={cityName}` - Get current weather
- `GET /api/forecast.php?city={cityName}` - Get 5-day forecast
- `POST /api/alerts.php` - Manage weather alerts

## Troubleshooting

### Common Issues

1. **CORS Errors**: Make sure the PHP backend is running on port 8000
2. **API Key Errors**: Verify your OpenWeatherMap API key in config.php
3. **Port Already in Use**: Try different ports if 8000 or 5173 are occupied

### Check if PHP is installed:
```bash
php --version
```

### Check if Node.js is installed:
```bash
node --version
npm --version
```
