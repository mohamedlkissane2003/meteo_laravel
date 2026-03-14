@extends('layouts.app')

@section('title', 'My Favorite Cities')

@section('content')
<div class="space-y-8">
    <div class="text-center">
        <h1 class="text-4xl font-bold text-gray-800">My Favorite Cities</h1>
        <p class="text-gray-600 mt-2">Quick access to weather in your saved locations</p>
    </div>

    @if($favoritesWithWeather->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center shadow-sm border border-gray-100">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
            </svg>
            <h2 class="text-2xl font-semibold text-gray-800 mb-2">No favorites yet</h2>
            <p class="text-gray-500 mb-6">Search for a city and click the star to add it to your favorites</p>
            <a href="{{ route('weather.index') }}" class="inline-block bg-primary-500 hover:bg-primary-600 text-white px-6 py-3 rounded-xl transition">
                Search for Cities
            </a>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($favoritesWithWeather as $item)
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 relative group">
                    <form action="{{ route('favorites.destroy', $item['favorite']->id) }}" method="POST" class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg bg-red-50 hover:bg-red-100 transition" title="Remove from favorites">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>

                    <a href="{{ route('weather.index', ['city' => $item['favorite']->city_name]) }}" class="block">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800">{{ $item['favorite']->city_name }}</h3>
                                <p class="text-gray-500">{{ $item['favorite']->country_code }}</p>
                            </div>
                            @if($item['weather'])
                                <img src="https://openweathermap.org/img/wn/{{ $item['weather']['icon'] }}@2x.png" alt="{{ $item['weather']['description'] }}" class="w-16 h-16">
                            @endif
                        </div>

                        @if($item['weather'])
                            <div class="flex items-end justify-between">
                                <div>
                                    <div class="text-4xl font-light text-gray-800">{{ $item['weather']['temperature'] }}°C</div>
                                    <p class="text-gray-600 capitalize">{{ $item['weather']['description'] }}</p>
                                </div>
                                <div class="text-right text-sm text-gray-500">
                                    <p>H: {{ $item['weather']['temp_max'] }}° L: {{ $item['weather']['temp_min'] }}°</p>
                                    <p>Humidity: {{ $item['weather']['humidity'] }}%</p>
                                </div>
                            </div>
                        @else
                            <p class="text-gray-400">Weather data unavailable</p>
                        @endif
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
