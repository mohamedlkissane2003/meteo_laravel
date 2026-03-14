
## Requirements

- PHP 8.2+
- Composer
- MySQL
- OpenWeatherMap API key

## Setup

1. Install PHP dependencies:

   ```bash
   composer install
   ```

2. Create your environment file:

   ```bash
   cp .env.example .env
   ```

3. Configure the weather API credentials in `.env`:

   ```env
   WEATHER_API_KEY=your_api_key_here
   WEATHER_API_URL=https://api.openweathermap.org/data/2.5
   ```

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Set up the database.

   **MySQL (optional)**

   Update `.env` with your connection details:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=weather_app
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

6. Run the migrations:

   ```bash
   php artisan migrate
   ```

## Run the App

- Start the Laravel server:

  ```bash
  php artisan serve
  ```

  Visit http://localhost:8000.
