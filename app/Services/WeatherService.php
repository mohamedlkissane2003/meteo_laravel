<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class WeatherService
{
    protected string $apiKey;
    protected string $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.weather.api_key');
        $this->apiUrl = config('services.weather.api_url');
    }

    
    public function getCurrentWeather(string $city): ?array
    {
        $cacheKey = 'weather_' . md5($city);
        
        return Cache::remember($cacheKey, 600, function () use ($city) {
            try {
                $response = Http::get("{$this->apiUrl}/weather", [
                    'q' => $city,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                ]);

                if ($response->successful()) {
                    return $this->formatWeatherData($response->json());
                }

                return null;
            } catch (\Exception $e) {
                return null;
            }
        });
    }

    
    public function getWeatherByCoords(float $lat, float $lon): ?array
    {
        $cacheKey = 'weather_coords_' . md5("{$lat}_{$lon}");
        
        return Cache::remember($cacheKey, 600, function () use ($lat, $lon) {
            try {
                $response = Http::get("{$this->apiUrl}/weather", [
                    'lat' => $lat,
                    'lon' => $lon,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                ]);

                if ($response->successful()) {
                    return $this->formatWeatherData($response->json());
                }

                return null;
            } catch (\Exception $e) {
                return null;
            }
        });
    }

    
    public function getForecast(string $city): ?array
    {
        $cacheKey = 'forecast_' . md5($city);
        
        return Cache::remember($cacheKey, 1800, function () use ($city) {
            try {
                $response = Http::get("{$this->apiUrl}/forecast", [
                    'q' => $city,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                ]);

                if ($response->successful()) {
                    return $this->formatForecastData($response->json());
                }

                return null;
            } catch (\Exception $e) {
                return null;
            }
        });
    }

    
    public function searchCities(string $query): array
    {
        try {
            $response = Http::get("https://api.openweathermap.org/geo/1.0/direct", [
                'q' => $query,
                'limit' => 5,
                'appid' => $this->apiKey,
            ]);

            if ($response->successful()) {
                return collect($response->json())->map(function ($city) {
                    return [
                        'name' => $city['name'],
                        'country' => $city['country'] ?? '',
                        'state' => $city['state'] ?? '',
                        'lat' => $city['lat'],
                        'lon' => $city['lon'],
                    ];
                })->toArray();
            }

            return [];
        } catch (\Exception $e) {
            return [];
        }
    }

    
    protected function formatWeatherData(array $data): array
    {
        return [
            'city' => $data['name'],
            'country' => $data['sys']['country'] ?? '',
            'temperature' => round($data['main']['temp']),
            'feels_like' => round($data['main']['feels_like']),
            'temp_min' => round($data['main']['temp_min']),
            'temp_max' => round($data['main']['temp_max']),
            'humidity' => $data['main']['humidity'],
            'pressure' => $data['main']['pressure'],
            'wind_speed' => round($data['wind']['speed'] * 3.6, 1),
            'wind_direction' => $data['wind']['deg'] ?? 0,
            'description' => ucfirst($data['weather'][0]['description']),
            'icon' => $data['weather'][0]['icon'],
            'main' => $data['weather'][0]['main'],
            'visibility' => isset($data['visibility']) ? round($data['visibility'] / 1000, 1) : null,
            'clouds' => $data['clouds']['all'] ?? 0,
            'sunrise' => $data['sys']['sunrise'] ?? null,
            'sunset' => $data['sys']['sunset'] ?? null,
            'timezone' => $data['timezone'] ?? 0,
            'lat' => $data['coord']['lat'],
            'lon' => $data['coord']['lon'],
        ];
    }

    
    protected function formatForecastData(array $data): array
    {
        $forecasts = collect($data['list'])->map(function ($item) {
            return [
                'datetime' => $item['dt'],
                'temperature' => round($item['main']['temp']),
                'feels_like' => round($item['main']['feels_like']),
                'temp_min' => round($item['main']['temp_min']),
                'temp_max' => round($item['main']['temp_max']),
                'humidity' => $item['main']['humidity'],
                'description' => ucfirst($item['weather'][0]['description']),
                'icon' => $item['weather'][0]['icon'],
                'main' => $item['weather'][0]['main'],
                'wind_speed' => round($item['wind']['speed'] * 3.6, 1),
                'pop' => round(($item['pop'] ?? 0) * 100),
            ];
        })->toArray();

        
        $dailyForecasts = collect($forecasts)->groupBy(function ($item) {
            return date('Y-m-d', $item['datetime']);
        })->map(function ($dayForecasts, $date) {
            $temps = collect($dayForecasts)->pluck('temperature');
            $firstItem = $dayForecasts->first();
            return [
                'date' => $date,
                'temp_min' => $temps->min(),
                'temp_max' => $temps->max(),
                'description' => $firstItem['description'],
                'icon' => $firstItem['icon'],
                'main' => $firstItem['main'],
            ];
        })->values()->take(5)->toArray();

        return [
            'city' => $data['city']['name'],
            'country' => $data['city']['country'],
            'hourly' => array_slice($forecasts, 0, 8), 
            'daily' => $dailyForecasts,
        ];
    }

    
    public static function getIconUrl(string $icon): string
    {
        return "https://openweathermap.org/img/wn/{$icon}@2x.png";
    }
}
