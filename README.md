# WagonMate 🚋

WagonMate is a Laravel-based web application designed to be the ultimate companion for public transport users in Paris and Île-de-France. It combines social features with real-time transport data to enhance the commuting experience.

## key Features

### 1. 🗺️ SnapMap (Real-Time RER Map)
A dynamic, full-screen map interface that visualizes RER trains moving in real-time.
- **Technology Stack**: Google Maps JavaScript API + Mock Data (Simulating Île-de-France Mobilités API).
- **Functionality**:
    - **Visual Layer**: Uses Google Maps API (`MAPS_API_KEY`) for the base map, centered on Paris.
    - **Data Layer (Simulation)**: Currently simulates the movement of RER A and RER B trains using JavaScript. In production, this would connect to the **PRIM (Île-de-France Mobilités)** API to fetch real `GTFS-RT` positions.
    - **Animations**: Trains smoothly animate between positions to mimic real movement.
- **Codebase**: Located in `resources/views/snapmap.blade.php`.

### 2. 🚦 Live Traffic & Weather
A dedicated dashboard for commuters to check the status of their lines and local weather.
- **Traffic**: Implementation ready for displaying line delays and incidents.
- **Weather**: Integrated widget layout (ready for OpenWeatherMap API connection).
- **Codebase**: Located in `resources/views/live_traffic.blade.php`.

### 3. 👤 User Dashboard & Profile
- **Trips**: Users can log their trips (Origin -> Destination).
- **Saved Locations**: Users can save home/work addresses for quick access.
- **Authentication**: Secure login/registration system (Laravel Breeze/Jetstream).

## 🛠️ Technical Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- SQLite (default database)

### Installation
1.  **Clone the repository**
2.  **Install dependencies**:
    ```bash
    composer install
    npm install
    ```
3.  **Environment Setup**:
    - Copy `.env.example` to `.env`.
    - Generate app key: `php artisan key:generate`.
    - **Configure APIs**: Add your keys to `.env`:
        ```dotenv
        MAPS_API_KEY=your_google_maps_key_here
        # OPENWEATHER_API_KEY=your_weather_key_here
        ```
4.  **Database**:
    ```bash
    php artisan migrate --seed
    ```
    *Creates tables for Users, Trips, Locations, and Messages.*
5.  **Run the App**:
    ```bash
    npm run build
    php artisan serve
    ```

## 🤖 SnapMap 'Prompt' Explanation
*For developers or AI agents working on this project:*

The **SnapMap** feature is a "Mixed Reality" interface. It doesn't rely on a single API but combines two distinct layers:
1.  **The Canvas (Google Maps)**: Provides the geographical context (streets, stations).
2.  **The Actors (Trains)**: Independent data objects that are plotted onto the canvas.

**Current Logic (`snapmap.blade.php`)**:
- Initializes a Google Map centered on Paris.
- Defines a `mockTrains` array with `lat`/`lng` coordinates for RER A and B.
- Uses `setInterval` to randomly adjust these coordinates every 1.5 seconds, creating a "movement" effect.
- **Goal**: Replace `mockTrains` with an `axios.get('/api/realtime-positions')` call that returns live data from the IDFM API.

## Database Schema
- **Users**: Standard auth users.
- **Trips**: Logs user journeys (`origin`, `destination`, `status`).
- **User_Locations**: Saved addresses (`label`, `lat`, `lng`).
- **Messages**: (Planned) Chat or alerts between users.

## 📄 SnapMap Code Snippet
Here is the core logic used in `resources/views/snapmap.blade.php` to simulate the trains:

```javascript
// Mock Data for RER Trains
const mockTrains = [
    { id: 'RER A-01', lat: 48.8566, lng: 2.3522, line: 'A', color: '#e61919' }, // Châtelet
    { id: 'RER A-02', lat: 48.8738, lng: 2.2950, line: 'A', color: '#e61919' }, // Etoile
    { id: 'RER B-01', lat: 48.8357, lng: 2.3387, line: 'B', color: '#4c6fb5' }, // Denfert
    { id: 'RER B-02', lat: 48.8140, lng: 2.3630, line: 'B', color: '#4c6fb5' }, // Gentilly
];

function initMap() {
    // Center on Paris
    map = new google.maps.Map(document.getElementById('map'), {
        center: { lat: 48.8566, lng: 2.3522 },
        zoom: 12,
        // ... styles
    });

    // Start Simulation
    loadTrainMarkers();
    setInterval(moveTrains, 1500);
}
```
