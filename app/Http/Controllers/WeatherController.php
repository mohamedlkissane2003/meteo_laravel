<?php

namespace App\Http\Controllers;

use App\Models\FavoriteCity;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    protected WeatherService $weatherService;

    public function __construct(WeatherService $weatherService)
    {
        $this->weatherService = $weatherService;
    }

    public function index(Request $request)
    {
        $weather = null;
        $forecast = null;
        $city = $request->query('city');
        $error = null;

        if ($city) {
            $weather = $this->weatherService->getCurrentWeather($city);
            if ($weather) {
                $forecast = $this->weatherService->getForecast($city);
            } else {
                $error = 'City not found. Please try another search.';
            }
        }

        $favorites = FavoriteCity::query()->get();

        return view('weather.index', compact('weather', 'forecast', 'city', 'error', 'favorites'));
    }

    public function search(Request $request)
    {
        $query = $request->query('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $cities = $this->weatherService->searchCities($query);
        
        return response()->json($cities);
    }

    public function getWeather(Request $request)
    {
        $city = $request->query('city');
        
        if (!$city) {
            return response()->json(['error' => 'City is required'], 400);
        }

        $weather = $this->weatherService->getCurrentWeather($city);
        
        if (!$weather) {
            return response()->json(['error' => 'City not found'], 404);
        }

        $forecast = $this->weatherService->getForecast($city);

        return response()->json([
            'weather' => $weather,
            'forecast' => $forecast,
        ]);
    }
}
