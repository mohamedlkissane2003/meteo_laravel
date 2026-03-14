<?php

namespace App\Http\Controllers;

use App\Models\FavoriteCity;
use App\Services\WeatherService;
use Illuminate\Http\Request;
class FavoriteCityController extends Controller
{
   
    public function index(Request $request)
    {
        
        $favorites = FavoriteCity::query()->get();
        $weatherService = new WeatherService();

        $favoritesWithWeather = $favorites->map(function ($favorite) use ($weatherService) {
            $weather = $weatherService->getCurrentWeather($favorite->city_name);
            return [
                'favorite' => $favorite,
                'weather' => $weather,
            ];
        });

        return view('favorites.index', compact('favoritesWithWeather'));
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'city_name' => 'required|string|max:255',
            'country_code' => 'nullable|string|max:10',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

       
        $exists = FavoriteCity::query()
            ->where('city_name', $request->city_name)
            ->where('country_code', $request->country_code)
            ->exists();

        if ($exists) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'City already in favorites'], 409);
            }
            return back()->with('error', 'City already in favorites');
        }

        
        $newFavorite = FavoriteCity::create([
            'city_name' => $request->city_name,
            'country_code' => $request->country_code,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'City added to favorites',
                'favorite' => $newFavorite,
            ], 201);
        }

        return back()->with('success', 'City added to favorites');
    }

    
    public function destroy(Request $request, $id)
    {
        $deleted = FavoriteCity::query()->where('id', $id)->delete();

        if (!$deleted) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Favorite not found'], 404);
            }
            return back()->with('error', 'Favorite not found');
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => 'City removed from favorites']);
        }

        return back()->with('success', 'City removed from favorites');
    }

    public function check(Request $request)
    {
        $cityName = $request->query('city_name');
        $countryCode = $request->query('country_code');

        $favorite = FavoriteCity::query()
            ->where('city_name', $cityName)
            ->where('country_code', $countryCode)
            ->first();

        return response()->json([
            'is_favorite' => $favorite !== null,
            'favorite_id' => $favorite?->id,
        ]);
    }
}
