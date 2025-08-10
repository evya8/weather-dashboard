<template>
  <div id="app">
    <!-- ROW 1: HEADER -->
    <header class="header">
      <div class="header-content">
        <h1>🌤️ Weather Dashboard</h1>
      </div>
    </header>

    <!-- ROW 2: SEARCH -->
    <div class="search-row">
      <div class="search-container">
        <input
          v-model="searchCity"
          @keyup.enter="searchWeather"
          type="text"
          placeholder="Search for any city..."
          class="search-input"
        >
        <button @click="searchWeather" class="search-button" :disabled="loading">
          <span v-if="loading">⏳</span>
          <span v-else>🔍</span>
          {{ loading ? 'Searching...' : 'Search' }}
        </button>
      </div>
    </div>

    <main class="main-content">
      <!-- Loading State -->
      <div v-if="loading" class="loading">
        <div class="loading-animation">
          <div class="weather-icon-loading">🌤️</div>
          <div class="loading-text">Fetching weather data...</div>
          <div class="loading-bar">
            <div class="loading-progress"></div>
          </div>
        </div>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="error">
        <div class="error-icon">❌</div>
        <h3>Oops! Something went wrong</h3>
        <p>{{ error }}</p>
        <button @click="clearError" class="retry-button">🔄 Try Again</button>
      </div>

      <!-- Weather Content - 4 Row Layout -->
      <div v-else-if="currentWeather" class="weather-layout">
        
        <!-- ROW 3: TODAY WEATHER + STATS -->
        <div class="today-and-stats-row">
          <!-- Today's Weather -->
          <div class="today-weather-card">
            <div class="location-header">
              <h2>{{ currentWeather.city }}, {{ currentWeather.country }}</h2>
              <p class="last-updated">{{ formatTimestamp(currentWeather.timestamp) }}</p>
            </div>
            
            <div class="current-weather-display">
              <div class="temperature-section">
                <div class="main-temperature">{{ currentWeather.temperature }}°C</div>
                <div class="temperature-details">
                  <div class="feels-like">Feels like {{ currentWeather.feels_like }}°C</div>
                  <div class="weather-description">{{ currentWeather.description }}</div>
                </div>
              </div>
              
              <div class="weather-visual">
                <img 
                  :src="`https://openweathermap.org/img/wn/${currentWeather.icon}@4x.png`" 
                  :alt="currentWeather.description"
                  class="weather-icon-large"
                >
              </div>
            </div>
          </div>

          <!-- Stats Grid -->
          <div class="stats-section">
            <h3 class="stats-title">Weather Details</h3>
            <div class="stats-grid">
              <div class="stat-card humidity">
                <div class="stat-icon">💧</div>
                <div class="stat-content">
                  <div class="stat-value">{{ currentWeather.humidity }}%</div>
                  <div class="stat-label">Humidity</div>
                  <div class="stat-bar">
                    <div class="stat-progress" :style="{width: currentWeather.humidity + '%'}"></div>
                  </div>
                </div>
              </div>

              <div class="stat-card wind">
                <div class="stat-icon">🌪️</div>
                <div class="stat-content">
                  <div class="stat-value">{{ currentWeather.wind_speed }} m/s</div>
                  <div class="stat-label">Wind Speed</div>
                  <div class="wind-direction">{{ getWindDirection(currentWeather.wind_direction) }}</div>
                </div>
              </div>

              <div class="stat-card pressure">
                <div class="stat-icon">📊</div>
                <div class="stat-content">
                  <div class="stat-value">{{ currentWeather.pressure }}</div>
                  <div class="stat-label">Pressure (hPa)</div>
                  <div class="pressure-status">{{ getPressureStatus(currentWeather.pressure) }}</div>
                </div>
              </div>

              <div class="stat-card visibility">
                <div class="stat-icon">👁️</div>
                <div class="stat-content">
                  <div class="stat-value">{{ currentWeather.visibility }} km</div>
                  <div class="stat-label">Visibility</div>
                  <div class="visibility-status">{{ getVisibilityStatus(currentWeather.visibility) }}</div>
                </div>
              </div>

              <div class="stat-card sunrise">
                <div class="stat-icon">🌅</div>
                <div class="stat-content">
                  <div class="stat-value">{{ currentWeather.sunrise }}</div>
                  <div class="stat-label">Sunrise</div>
                </div>
              </div>

              <div class="stat-card sunset">
                <div class="stat-icon">🌇</div>
                <div class="stat-content">
                  <div class="stat-value">{{ currentWeather.sunset }}</div>
                  <div class="stat-label">Sunset</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ROW 4: FORECAST -->
        <div v-if="forecast" class="forecast-row">
          <h3 class="section-title">📅 5-Day Weather Forecast</h3>
          
          <!-- Temperature Chart -->
          <div class="chart-container">
            <h4>🌡️ Temperature Trends</h4>
            <canvas ref="temperatureChart" height="200"></canvas>
          </div>

          <!-- Forecast Cards -->
          <div class="forecast-grid">
            <div 
              v-for="(day, index) in forecast.forecast" 
              :key="day.date"
              class="forecast-day-card"
              :class="{ today: index === 0 }"
            >
              <div class="forecast-day-header">
                <h4>{{ index === 0 ? 'Today' : day.day_name }}</h4>
                <p class="forecast-date">{{ formatDate(day.date) }}</p>
              </div>
              
              <div class="forecast-weather">
                <img 
                  :src="`https://openweathermap.org/img/wn/${day.icon}@2x.png`" 
                  :alt="day.description"
                  class="forecast-icon"
                >
                <div class="forecast-temps">
                  <span class="temp-high">{{ day.max_temp }}°</span>
                  <div class="temp-bar">
                    <div class="temp-range" 
                         :style="getTempBarStyle(day.min_temp, day.max_temp)"></div>
                  </div>
                  <span class="temp-low">{{ day.min_temp }}°</span>
                </div>
              </div>
              
              <p class="forecast-description">{{ day.description }}</p>
              
              <!-- Hourly Preview -->
              <div v-if="day.hourly_data && day.hourly_data.length > 0" class="hourly-preview">
                <div class="hourly-item" v-for="hour in day.hourly_data.slice(0, 4)" :key="hour.datetime">
                  <div class="hour-time">{{ hour.time }}</div>
                  <img :src="`https://openweathermap.org/img/wn/${hour.icon}.png`" class="hour-icon">
                  <div class="hour-temp">{{ hour.temperature }}°</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Welcome State -->
      <div v-else class="welcome-screen">
        <div class="welcome-content">
          <div class="welcome-icon">🌍</div>
          <h2>Welcome to Advanced Weather Dashboard</h2>
          <p>Get comprehensive weather information for any city worldwide</p>
          
          <div class="sample-searches">
            <h4>Try searching for:</h4>
            <div class="sample-buttons">
              <button @click="searchCity = 'London'; searchWeather()" class="sample-btn">🇬🇧 London</button>
              <button @click="searchCity = 'New York'; searchWeather()" class="sample-btn">🇺🇸 New York</button>
              <button @click="searchCity = 'Tokyo'; searchWeather()" class="sample-btn">🇯🇵 Tokyo</button>
              <button @click="searchCity = 'Paris'; searchWeather()" class="sample-btn">🇫🇷 Paris</button>
              <button @click="searchCity = 'Sydney'; searchWeather()" class="sample-btn">🇦🇺 Sydney</button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script>
import axios from 'axios'
import Chart from 'chart.js/auto'

const API_BASE_URL = 'http://localhost:8000/api'

export default {
  name: 'App',
  data() {
    return {
      searchCity: '',
      currentWeather: null,
      forecast: null,
      loading: false,
      error: null,
      temperatureChart: null
    }
  },
  methods: {
    async searchWeather() {
      if (!this.searchCity.trim()) {
        this.error = 'Please enter a city name'
        return
      }

      this.loading = true
      this.error = null

      try {
        const [weatherResponse, forecastResponse] = await Promise.all([
          axios.get(`${API_BASE_URL}/weather.php`, {
            params: { city: this.searchCity }
          }),
          axios.get(`${API_BASE_URL}/forecast.php`, {
            params: { city: this.searchCity }
          })
        ])

        this.currentWeather = weatherResponse.data.data
        this.forecast = forecastResponse.data.data

        this.$nextTick(() => {
          this.createTemperatureChart()
        })

      } catch (error) {
        console.error('Error fetching weather data:', error)
        this.error = error.response?.data?.message || 'Failed to fetch weather data'
      } finally {
        this.loading = false
      }
    },

    createTemperatureChart() {
      if (!this.forecast || !this.$refs.temperatureChart) return
      
      if (this.temperatureChart) {
        this.temperatureChart.destroy()
      }

      const ctx = this.$refs.temperatureChart.getContext('2d')
      
      const labels = this.forecast.forecast.map(day => day.day_name.slice(0, 3))
      const maxTemps = this.forecast.forecast.map(day => day.max_temp)
      const minTemps = this.forecast.forecast.map(day => day.min_temp)

      this.temperatureChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [
            {
              label: 'Max Temperature',
              data: maxTemps,
              borderColor: '#ff6b6b',
              backgroundColor: 'rgba(255, 107, 107, 0.1)',
              borderWidth: 3,
              fill: '+1',
              tension: 0.4,
              pointBackgroundColor: '#ff6b6b',
              pointBorderColor: '#ffffff',
              pointBorderWidth: 2,
              pointRadius: 6,
              pointHoverRadius: 8
            },
            {
              label: 'Min Temperature',
              data: minTemps,
              borderColor: '#74b9ff',
              backgroundColor: 'rgba(116, 185, 255, 0.1)',
              borderWidth: 3,
              fill: 'origin',
              tension: 0.4,
              pointBackgroundColor: '#74b9ff',
              pointBorderColor: '#ffffff',
              pointBorderWidth: 2,
              pointRadius: 6,
              pointHoverRadius: 8
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          interaction: {
            intersect: false,
            mode: 'index'
          },
          plugins: {
            legend: {
              display: true,
              position: 'top',
              labels: {
                color: '#ffffff',
                font: { size: 14, weight: 'bold' },
                usePointStyle: true,
                padding: 20
              }
            },
            tooltip: {
              backgroundColor: 'rgba(0, 0, 0, 0.8)',
              titleColor: '#ffffff',
              bodyColor: '#ffffff',
              borderColor: '#74b9ff',
              borderWidth: 1
            }
          },
          scales: {
            y: {
              beginAtZero: false,
              grid: {
                color: 'rgba(255, 255, 255, 0.1)',
                drawBorder: false
              },
              ticks: {
                color: '#ffffff',
                font: { size: 12 },
                callback: function(value) {
                  return value + '°C'
                }
              }
            },
            x: {
              grid: {
                color: 'rgba(255, 255, 255, 0.1)',
                drawBorder: false
              },
              ticks: {
                color: '#ffffff',
                font: { size: 12 }
              }
            }
          }
        }
      })
    },

    // Helper methods for enhanced data display
    getWindDirection(degrees) {
      if (!degrees) return 'N/A'
      const directions = ['N', 'NNE', 'NE', 'ENE', 'E', 'ESE', 'SE', 'SSE', 'S', 'SSW', 'SW', 'WSW', 'W', 'WNW', 'NW', 'NNW']
      return directions[Math.round(degrees / 22.5) % 16]
    },

    getPressureStatus(pressure) {
      if (pressure > 1020) return 'High'
      if (pressure < 1000) return 'Low'
      return 'Normal'
    },

    getVisibilityStatus(visibility) {
      if (visibility >= 10) return 'Excellent'
      if (visibility >= 5) return 'Good'
      if (visibility >= 2) return 'Moderate'
      return 'Poor'
    },

    getTempBarStyle(min, max) {
      const range = 50 // Assumed temperature range for visualization
      const minPos = ((min + 20) / range) * 100
      const maxPos = ((max + 20) / range) * 100
      return {
        left: Math.max(0, minPos) + '%',
        right: Math.max(0, 100 - maxPos) + '%',
        background: `linear-gradient(90deg, #74b9ff, #00b894, #fdcb6e, #e17055)`
      }
    },

    clearError() {
      this.error = null
    },

    formatTimestamp(timestamp) {
      const date = new Date(timestamp)
      return date.toLocaleString('en-US', {
        weekday: 'short',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      })
    },

    formatDate(dateString) {
      const date = new Date(dateString)
      return date.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric'
      })
    }
  },

  beforeUnmount() {
    if (this.temperatureChart) {
      this.temperatureChart.destroy()
    }
  }
}
</script>

<style scoped>
/* Global Styles */
* {
  box-sizing: border-box;
}

#app {
  min-height: 100vh;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
  color: white;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
  overflow-x: hidden;
}

/* Header */
.header {
  background: rgba(0, 0, 0, 0.2);
  backdrop-filter: blur(20px);
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  padding: 20px 0;
  margin-right: 300px;
  position: sticky;
  top: 0;
  z-index: 100;
}

.header-content {
  max-width: 1400px;
  margin: 0 auto;
  padding: 0 20px;
  text-align: center;
}

.header h1 {
  margin: 0;
  font-size: 2.5rem;
  font-weight: 300;
  background: linear-gradient(45deg, #fff, #f0f0f0);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

/* ROW 2: Search Row - Dedicated search section */
.search-row {
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(10px);
  margin-right: 220px;
  padding: 20px 0;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.search-container {
  max-width: 600px;
  margin: 0 auto;
  padding: 0 20px;
  display: grid;
  gap: 12px;
}

.search-input {
  flex: 1;
  padding: 14px 20px;
  border: none;
  border-radius: 30px;
  font-size: 16px;
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: white;
  outline: none;
  transition: all 0.3s ease;
}

.search-input::placeholder {
  color: rgba(255, 255, 255, 0.7);
}

.search-input:focus {
  background: rgba(255, 255, 255, 0.25);
  border-color: rgba(255, 255, 255, 0.4);
  box-shadow: 0 0 30px rgba(255, 255, 255, 0.2);
}

.search-button {
  padding: 14px 28px;
  border: none;
  border-radius: 30px;
  background: linear-gradient(45deg, #00b894, #00a085);
  color: white;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  gap: 8px;
}

.search-button:hover:not(:disabled) {
  background: linear-gradient(45deg, #00a085, #00947a);
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(0, 184, 148, 0.3);
}

.search-button:disabled {
  background: rgba(108, 117, 125, 0.5);
  cursor: not-allowed;
  transform: none;
}

/* Main Content */
.main-content {
  padding: 30px 20px;
  max-width: 1400px;
  margin: 0 auto;
  width: 100%;
}

/* Loading States */
.loading {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 60vh;
}

.loading-animation {
  text-align: center;
}

.weather-icon-loading {
  font-size: 4rem;
  margin-bottom: 20px;
  animation: bounce 2s infinite;
}

@keyframes bounce {
  0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
  40% { transform: translateY(-20px); }
  60% { transform: translateY(-10px); }
}

.loading-text {
  font-size: 1.2rem;
  margin-bottom: 20px;
  opacity: 0.9;
}

.loading-bar {
  width: 200px;
  height: 4px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 2px;
  overflow: hidden;
  margin: 0 auto;
}

.loading-progress {
  height: 100%;
  background: linear-gradient(90deg, #00b894, #74b9ff);
  animation: loading 1.5s infinite;
}

@keyframes loading {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(200px); }
}

/* Error States */
.error {
  text-align: center;
  padding: 60px 20px;
  background: rgba(231, 76, 60, 0.1);
  border: 1px solid rgba(231, 76, 60, 0.3);
  border-radius: 20px;
  backdrop-filter: blur(10px);
}

.error-icon {
  font-size: 3rem;
  margin-bottom: 20px;
}

.error h3 {
  margin: 0 0 10px 0;
  font-size: 1.5rem;
}

.retry-button {
  padding: 12px 24px;
  border: none;
  border-radius: 25px;
  background: rgba(255, 255, 255, 0.2);
  color: white;
  cursor: pointer;
  margin-top: 20px;
  transition: all 0.3s ease;
}

.retry-button:hover {
  background: rgba(255, 255, 255, 0.3);
  transform: translateY(-2px);
}

/* Main 4-Row Layout Structure */
.weather-layout {
  display: flex;
  flex-direction: column;
  gap: 30px;
  width: 100%;
}

/* ROW 3: Today Weather + Stats side by side */
.today-and-stats-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 30px;
  width: 100%;
}

.today-weather-card {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(20px);
  border-radius: 20px;
  padding: 30px;
  border: 1px solid rgba(255, 255, 255, 0.2);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.location-header h2 {
  margin: 0 0 5px 0;
  font-size: 2rem;
  font-weight: 300;
}

.last-updated {
  margin: 0 0 20px 0;
  opacity: 0.7;
  font-size: 0.9rem;
}

.current-weather-display {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.temperature-section {
  flex: 1;
}

.main-temperature {
  font-size: 5rem;
  font-weight: 100;
  line-height: 1;
  margin-bottom: 10px;
}

.feels-like {
  font-size: 1.1rem;
  opacity: 0.8;
  margin-bottom: 8px;
}

.weather-description {
  font-size: 1.3rem;
  text-transform: capitalize;
  font-weight: 500;
}

.weather-visual {
  display: flex;
  align-items: center;
}

.weather-icon-large {
  width: 140px;
  height: 140px;
  filter: drop-shadow(0 4px 20px rgba(0, 0, 0, 0.3));
}

/* Stats Section */
.stats-section {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(20px);
  border-radius: 20px;
  width: 500px;
  height: 800px;
  padding: 30px;
  border: 1px solid rgba(255, 255, 255, 0.2);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.stats-title {
  margin: 0 0 20px 0;
  font-size: 1.3rem;
  font-weight: 400;
  text-align: center;
  opacity: 0.9;
}

/* Stats Grid - 2x3 layout */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  grid-template-rows: repeat(3, 1fr);
  gap: 15px;
}

.stat-card {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(20px);
  border-radius: 16px;
  padding: 20px;
  border: 1px solid rgba(255, 255, 255, 0.2);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
}

.stat-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #00b894, #74b9ff);
}

.stat-icon {
  font-size: 1.5rem;
  margin-bottom: 8px;
}

.stat-value {
  font-size: 1.4rem;
  font-weight: 600;
  margin-bottom: 4px;
}

.stat-label {
  font-size: 0.8rem;
  opacity: 0.8;
  margin-bottom: 8px;
}

.stat-bar {
  height: 4px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 2px;
  overflow: hidden;
  margin-top: 8px;
}

.stat-progress {
  height: 100%;
  background: linear-gradient(90deg, #74b9ff, #00b894);
  border-radius: 2px;
  transition: width 1s ease;
}

.wind-direction, .pressure-status, .visibility-status {
  font-size: 0.75rem;
  margin-top: 4px;
  padding: 2px 6px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 8px;
  display: inline-block;
}

/* ROW 4: Forecast - Full width */
.forecast-row {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(20px);
  border-radius: 20px;
  padding: 30px;
  border: 1px solid rgba(255, 255, 255, 0.2);
  width: 100%;
}

.section-title {
  margin: 0 0 30px 0;
  font-size: 1.8rem;
  font-weight: 300;
  text-align: center;
}

/* Chart Container */
.chart-container {
  background: rgba(0, 0, 0, 0.1);
  border-radius: 16px;
  padding: 24px;
  margin-bottom: 30px;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.chart-container h4 {
  margin: 0 0 20px 0;
  font-size: 1.2rem;
  text-align: center;
  opacity: 0.9;
}

/* Forecast Grid */
.forecast-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 20px;
}

.forecast-day-card {
  background: rgba(255, 255, 255, 0.08);
  border-radius: 16px;
  padding: 20px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  transition: all 0.3s ease;
  position: relative;
}

.forecast-day-card.today {
  background: rgba(0, 184, 148, 0.2);
  border-color: rgba(0, 184, 148, 0.4);
}

.forecast-day-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
}

.forecast-day-header h4 {
  margin: 0 0 4px 0;
  font-size: 1.1rem;
  font-weight: 600;
}

.forecast-date {
  margin: 0 0 16px 0;
  opacity: 0.7;
  font-size: 0.9rem;
}

.forecast-weather {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
}

.forecast-icon {
  width: 60px;
  height: 60px;
}

.forecast-temps {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 4px;
}

.temp-high {
  font-size: 1.4rem;
  font-weight: 600;
}

.temp-low {
  font-size: 1rem;
  opacity: 0.7;
}

.temp-bar {
  width: 60px;
  height: 4px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 2px;
  position: relative;
  overflow: hidden;
}

.temp-range {
  position: absolute;
  height: 100%;
  border-radius: 2px;
}

.forecast-description {
  margin: 0 0 16px 0;
  font-size: 0.9rem;
  opacity: 0.8;
  text-transform: capitalize;
  text-align: center;
}

/* Hourly Preview */
.hourly-preview {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 8px;
  padding-top: 12px;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.hourly-item {
  text-align: center;
  font-size: 0.75rem;
}

.hour-time {
  margin-bottom: 4px;
  opacity: 0.8;
}

.hour-icon {
  width: 24px;
  height: 24px;
  margin: 2px 0;
}

.hour-temp {
  font-weight: 600;
}

/* Welcome Screen */
.welcome-screen {
  text-align: center;
  padding: 60px 20px;
}

.welcome-content {
  max-width: 800px;
  margin: 0 auto;
}

.welcome-icon {
  font-size: 4rem;
  margin-bottom: 20px;
}

.welcome-screen h2 {
  font-size: 2.5rem;
  margin-bottom: 15px;
  font-weight: 300;
}

.welcome-screen p {
  font-size: 1.2rem;
  opacity: 0.8;
  margin-bottom: 40px;
}

.sample-searches {
  margin-bottom: 50px;
}

.sample-searches h4 {
  margin-bottom: 20px;
  font-size: 1.1rem;
  opacity: 0.9;
}

.sample-buttons {
  display: flex;
  justify-content: center;
  gap: 12px;
  flex-wrap: wrap;
}

.sample-btn {
  padding: 10px 20px;
  border: none;
  border-radius: 25px;
  background: rgba(255, 255, 255, 0.15);
  color: white;
  cursor: pointer;
  transition: all 0.3s ease;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
}

.sample-btn:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: translateY(-2px);
}

/* Responsive Design for 4-row layout */
@media (max-width: 1200px) {
  .today-and-stats-row {
    grid-template-columns: 1fr;
    gap: 20px;
  }
  
  .stats-grid {
    grid-template-columns: repeat(3, 1fr);
    grid-template-rows: repeat(2, 1fr);
  }
  
  .current-weather-display {
    flex-direction: column;
    text-align: center;
    gap: 20px;
  }
}

@media (max-width: 768px) {
  .header h1 {
    font-size: 2rem;
  }
  
  .main-content {
    padding: 20px 15px;
  }
  
  .search-container {
    flex-direction: column;
  }
  
  .main-temperature {
    font-size: 4rem;
  }
  
  .forecast-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
  }
  
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
    grid-template-rows: repeat(3, 1fr);
  }
}

@media (max-width: 480px) {
  .forecast-grid {
    grid-template-columns: 1fr;
  }
  
  .stats-grid {
    grid-template-columns: 1fr;
  }
  
  .sample-buttons {
    flex-direction: column;
    align-items: center;
  }
}
</style>