@extends('layouts.app')

@section('title', 'Weather Search')

@section('content')
<div class="space-y-8">
    <div class="text-center space-y-6">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800">
            Check the Weather
        </h1>
        <p class="text-gray-600 text-lg">
            Search for any city to get current weather and forecast
        </p>
        
        <div class="max-w-2xl mx-auto relative">
            <form action="{{ route('weather.index') }}" method="GET" class="relative">
                <input 
                    type="text" 
                    name="city" 
                    id="city-search"
                    value="{{ $city ?? '' }}"
                    placeholder="Enter city name..."
                    autocomplete="off"
                    class="w-full px-6 py-4 text-lg rounded-2xl bg-white border border-gray-200 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-300 focus:border-primary-300 shadow-sm transition"
                >
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-primary-500 hover:bg-primary-600 p-3 rounded-xl transition">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </form>
            
            <div id="search-suggestions" class="search-dropdown absolute w-full mt-2 bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden z-50">
            </div>
        </div>
    </div>

    @if(isset($error))
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl p-6 text-center shadow-sm border border-gray-100">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-gray-700 text-lg">{{ $error }}</p>
            </div>
        </div>
    @endif

    @if($weather)
        <div class="grid md:grid-cols-3 gap-6">
            <div class="md:col-span-2 bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800">{{ $weather['city'] }}, {{ $weather['country'] }}</h2>
                        <p class="text-gray-500 mt-1">{{ now()->utc()->addSeconds($weather['timezone'])->format('l, F j, Y') }}</p>
                    </div>
                    
                    <form action="{{ route('favorites.store') }}" method="POST" id="favorite-form">
                        @csrf
                        <input type="hidden" name="city_name" value="{{ $weather['city'] }}">
                        <input type="hidden" name="country_code" value="{{ $weather['country'] }}">
                        <input type="hidden" name="latitude" value="{{ $weather['lat'] }}">
                        <input type="hidden" name="longitude" value="{{ $weather['lon'] }}">
                        <button type="submit" class="p-3 rounded-xl bg-primary-50 hover:bg-primary-100 transition group" title="Add to favorites">
                            <svg class="w-6 h-6 text-primary-400 group-hover:text-yellow-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                        </button>
                    </form>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <img src="https://openweathermap.org/img/wn/{{ $weather['icon'] }}@4x.png" alt="{{ $weather['description'] }}" class="w-32 h-32">
                        <div>
                            <div class="text-7xl font-light text-gray-800">{{ $weather['temperature'] }}°</div>
                            <p class="text-xl text-gray-600 capitalize">{{ $weather['description'] }}</p>
                        </div>
                    </div>
                    
                    <div class="text-right space-y-2">
                        <p class="text-gray-500">Feels like <span class="text-gray-800 font-semibold">{{ $weather['feels_like'] }}°C</span></p>
                        <p class="text-gray-500">H: {{ $weather['temp_max'] }}° L: {{ $weather['temp_min'] }}°</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">Weather Details</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
                            </svg>
                            Humidity
                        </span>
                        <span class="font-semibold text-gray-800">{{ $weather['humidity'] }}%</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                            Wind Speed
                        </span>
                        <span class="font-semibold text-gray-800">{{ $weather['wind_speed'] }} km/h</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            Pressure
                        </span>
                        <span class="font-semibold text-gray-800">{{ $weather['pressure'] }} hPa</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Visibility
                        </span>
                        <span class="font-semibold text-gray-800">{{ $weather['visibility'] ?? 'N/A' }} km</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
                            </svg>
                            Cloudiness
                        </span>
                        <span class="font-semibold text-gray-800">{{ $weather['clouds'] }}%</span>
                    </div>
                </div>
                
                @if($weather['sunrise'] && $weather['sunset'])
                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <div class="flex justify-between">
                            <div class="text-center">
                                <svg class="w-8 h-8 text-yellow-400 mx-auto mb-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"/>
                                </svg>
                                <p class="text-sm text-gray-500">Sunrise</p>
                                <p class="font-semibold text-gray-800">{{ date('H:i', $weather['sunrise'] + $weather['timezone']) }}</p>
                            </div>
                            <div class="text-center">
                                <svg class="w-8 h-8 text-orange-400 mx-auto mb-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                                </svg>
                                <p class="text-sm text-gray-500">Sunset</p>
                                <p class="font-semibold text-gray-800">{{ date('H:i', $weather['sunset'] + $weather['timezone']) }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if($forecast)
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-xl font-semibold mb-4 text-gray-800">Hourly Forecast</h3>
                <div class="flex overflow-x-auto space-x-4 pb-2">
                    @foreach($forecast['hourly'] as $hour)
                        <div class="flex-shrink-0 text-center p-4 rounded-2xl bg-primary-50 min-w-[100px]">
                            <p class="text-gray-500 text-sm">{{ date('H:i', $hour['datetime']) }}</p>
                            <img src="https://openweathermap.org/img/wn/{{ $hour['icon'] }}@2x.png" alt="{{ $hour['description'] }}" class="w-12 h-12 mx-auto">
                            <p class="font-semibold text-lg text-gray-800">{{ $hour['temperature'] }}°</p>
                            <p class="text-xs text-primary-500">{{ $hour['pop'] }}% rain</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-xl font-semibold mb-4 text-gray-800">5-Day Forecast</h3>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    @foreach($forecast['daily'] as $day)
                        <div class="text-center p-4 rounded-2xl bg-primary-50">
                            <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($day['date'])->format('D') }}</p>
                            <p class="text-gray-500 text-sm">{{ \Carbon\Carbon::parse($day['date'])->format('M j') }}</p>
                            <img src="https://openweathermap.org/img/wn/{{ $day['icon'] }}@2x.png" alt="{{ $day['description'] }}" class="w-16 h-16 mx-auto">
                            <p class="capitalize text-sm text-gray-600">{{ $day['description'] }}</p>
                            <div class="flex justify-center space-x-2 mt-2">
                                <span class="font-semibold text-gray-800">{{ $day['temp_max'] }}°</span>
                                <span class="text-gray-400">{{ $day['temp_min'] }}°</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif

    @if(count($favorites) > 0)
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">Your Favorite Cities</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($favorites as $favorite)
                    <a href="{{ route('weather.index', ['city' => $favorite->city_name]) }}" class="p-4 rounded-2xl bg-primary-50 hover:bg-primary-100 transition text-center">
                        <p class="font-medium text-gray-800">{{ $favorite->city_name }}</p>
                        <p class="text-gray-500 text-sm">{{ $favorite->country_code }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('city-search');
    const suggestionsDiv = document.getElementById('search-suggestions');
    let debounceTimer;

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = this.value.trim();
        
        if (query.length < 2) {
            suggestionsDiv.classList.remove('active');
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`/weather/search?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(cities => {
                    if (cities.length === 0) {
                        suggestionsDiv.classList.remove('active');
                        return;
                    }

                    suggestionsDiv.innerHTML = cities.map(city => `
                        <div class="suggestion-item px-4 py-3 hover:bg-gray-100 cursor-pointer flex items-center justify-between" 
                             data-city="${city.name}, ${city.country}">
                            <div>
                                <span class="font-medium text-gray-800">${city.name}</span>
                                <span class="text-gray-500">${city.state ? city.state + ', ' : ''}${city.country}</span>
                            </div>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    `).join('');

                    suggestionsDiv.classList.add('active');

                    suggestionsDiv.querySelectorAll('.suggestion-item').forEach(item => {
                        item.addEventListener('click', function() {
                            searchInput.value = this.dataset.city;
                            suggestionsDiv.classList.remove('active');
                            searchInput.closest('form').submit();
                        });
                    });
                });
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !suggestionsDiv.contains(e.target)) {
            suggestionsDiv.classList.remove('active');
        }
    });
});
</script>
@endpush
