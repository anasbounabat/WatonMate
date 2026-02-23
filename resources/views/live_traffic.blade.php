<x-app-layout>
    <div class="py-6 font-body max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header with Avatar Check -->
        <div class="flex items-center justify-between px-4">
            <div>
                <h2 class="font-display font-bold text-3xl text-wagon-blue">Infos & Météo 🌥️</h2>
                <p class="text-gray-500 font-medium">Prépare ton trajet, {{ Auth::user()->name }}</p>
            </div>
            <!-- User Avatar Display (Fix for "missing avatar") -->
            <div class="h-14 w-14 rounded-full border-4 border-white shadow-lg overflow-hidden relative bg-gray-200">
                <img src="{{ Auth::user()->avatar_url }}" alt="Avatar" class="w-full h-full object-cover">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 px-2">
            
            <!-- LEFT: Weather Widget (OpenMeteo) -->
            <div class="col-span-12 md:col-span-5 space-y-6">
                <div id="weather-card" class="bg-gradient-to-br from-[#3B82F6] to-[#2563EB] rounded-[35px] shadow-xl p-8 text-white relative overflow-hidden min-h-[300px] flex flex-col justify-between">
                    <!-- Default State / Loading -->
                    <div id="weather-loading">
                        <div class="animate-pulse space-y-4">
                            <div class="h-8 bg-white/20 rounded-full w-1/2"></div>
                            <div class="h-20 bg-white/20 rounded-3xl w-full"></div>
                        </div>
                    </div>

                    <!-- Content (Filled by JS) -->
                    <div id="weather-content" class="hidden relative z-10 h-full flex flex-col justify-between">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-bold text-white/90 text-lg flex items-center gap-2">
                                    <span class="text-2xl">📍</span> Paris, Île-de-France
                                </h3>
                                <p class="text-sm text-blue-100 mt-1" id="weather-desc">Chargement...</p>
                            </div>
                            <div class="bg-white/20 backdrop-blur-md rounded-2xl p-3 text-center min-w-[80px]">
                                <div class="text-xs font-bold uppercase tracking-wider text-blue-100">Ciel</div>
                                <div id="weather-icon" class="text-3xl mt-1">🌤️</div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <span id="weather-temp" class="font-display font-black text-7xl tracking-tight">--°</span>
                            <div class="flex gap-4 mt-4 text-sm font-bold text-blue-100">
                                <span class="flex items-center gap-1">💧 <span id="weather-rain">0mm</span></span>
                                <span class="flex items-center gap-1">💨 <span id="weather-wind">0km/h</span></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- decorative circles -->
                    <div class="absolute top-[-50px] right-[-50px] w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                </div>

                <!-- Pollution / Quality Air -->
                <div class="bg-white rounded-[30px] shadow-sm p-6 border-2 border-gray-50 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="bg-green-100 text-green-600 w-12 h-12 rounded-2xl flex items-center justify-center text-xl">🍃</div>
                        <div>
                            <h4 class="font-bold text-gray-800">Qualité de l'air</h4>
                            <p class="text-sm text-gray-500">Bonne (AQI 35)</p>
                        </div>
                    </div>
                    <span class="text-green-500 font-bold text-lg">9.8/10</span>
                </div>
            </div>

            <!-- RIGHT: Traffic Info -->
            <div class="col-span-12 md:col-span-7 space-y-8">
                @php
                    $totalAlerts = count($grouped_alerts['RER'] ?? []) + count($grouped_alerts['Transilien'] ?? []) + count($grouped_alerts['Tramway'] ?? []) + count($grouped_alerts['Autre'] ?? []);
                @endphp

                <h3 class="font-bold text-xl text-gray-800 px-2 flex items-center gap-2">
                    Actus Lignes Île-de-France
                    @if($totalAlerts > 0)
                        <span class="bg-orange-500 text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wide">{{ $totalAlerts }} Incidents</span>
                    @else
                        <span class="bg-green-500 text-white text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wide">Trafic Fluide</span>
                    @endif
                </h3>

                @if($totalAlerts === 0)
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-[32px] p-8 shadow-sm text-center text-green-700 border border-green-100">
                        <div class="text-4xl mb-3">✅</div>
                        <p class="font-bold">Aucun incident majeur sur le réseau SNCF Île-de-France.</p>
                        <p class="text-sm opacity-80 mt-1">Vos lignes RER et Transilien semblent fluides.</p>
                    </div>
                @else
                    @foreach(['RER', 'Transilien', 'Tramway', 'Autre'] as $type)
                        @if(!empty($grouped_alerts[$type]))
                            <div class="mb-6">
                                <h4 class="font-bold text-gray-400 text-sm uppercase tracking-wider mb-3 px-2 flex items-center gap-2">
                                    @if($type === 'RER') 🚇 @elseif($type === 'Transilien') 🚆 @elseif($type === 'Tramway') 🚋 @else ℹ️ @endif
                                    {{ $type }}
                                </h4>
                                
                                @foreach($grouped_alerts[$type] as $alert)
                                    <div class="bg-white rounded-[32px] p-6 shadow-soft border-l-8 @if($type === 'RER') border-blue-500 @elseif($type === 'Transilien') border-green-600 @else border-gray-400 @endif hover:shadow-lg transition-all group mb-4">
                                        <div class="flex items-start justify-between">
                                            <div class="flex items-center gap-4">
                                                <div class="bg-gray-50 text-gray-600 font-display font-bold text-2xl w-14 h-14 rounded-2xl flex items-center justify-center">
                                                    ⚠️
                                                </div>
                                                <div>
                                                    <div class="flex flex-wrap gap-2 mb-1">
                                                        @if(empty($alert['lines']))
                                                            <span class="bg-gray-800 text-white text-xs font-bold px-2 py-1 rounded">Info</span>
                                                        @else
                                                            @foreach($alert['lines'] as $line)
                                                                <span class="bg-gray-800 text-white text-xs font-bold px-2 py-1 rounded shadow-sm">{{ $line }}</span>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                    <h4 class="font-bold text-gray-900 text-lg leading-tight">{{ $alert['header'] }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-4 bg-gray-50 rounded-2xl p-4 text-sm text-gray-700 leading-relaxed group-hover:bg-white border border-gray-100 transition-colors">
                                            {!! $alert['description'] !!}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
             // Open-Meteo API Fetch for Paris (Lat: 48.8566, Lng: 2.3522)
             const url = "https://api.open-meteo.com/v1/forecast?latitude=48.8566&longitude=2.3522&current=temperature_2m,precipitation,weather_code,wind_speed_10m&timezone=Europe%2FParis";

             fetch(url)
                .then(response => response.json())
                .then(data => {
                    const current = data.current;
                    const temp = Math.round(current.temperature_2m);
                    const wind = Math.round(current.wind_speed_10m);
                    const rain = current.precipitation;
                    const code = current.weather_code;

                    // Update DOM
                    document.getElementById('weather-temp').innerText = `${temp}°`;
                    document.getElementById('weather-wind').innerText = `${wind}km/h`;
                    document.getElementById('weather-rain').innerText = `${rain}mm`;

                    // Weather Code Mapping
                    // 0: Clear, 1-3: Cloudy, 51-67: Rain, 71-77: Snow, 95-99: Storm
                    let desc = "Clair";
                    let icon = "☀️";

                    if(code > 0 && code <= 3) { desc = "Nuageux"; icon = "☁️"; }
                    else if(code >= 51 && code <= 67) { desc = "Pluvieux"; icon = "🌧️"; }
                    else if(code >= 71) { desc = "Neige"; icon = "❄️"; }
                    else if(code >= 95) { desc = "Orage"; icon = "⛈️"; }

                    document.getElementById('weather-desc').innerText = desc;
                    document.getElementById('weather-icon').innerText = icon;

                    // Show Content
                    document.getElementById('weather-loading').classList.add('hidden');
                    document.getElementById('weather-content').classList.remove('hidden');
                })
                .catch(err => {
                    console.error("Météo Error:", err);
                    document.getElementById('weather-desc').innerText = "Indisponible";
                });
        });
    </script>
</x-app-layout>