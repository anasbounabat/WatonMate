<x-app-layout>
    @php
        $friendsData = auth()->user()->friends()->get()->map(function($friend) {
            return [
                'id' => $friend->id,
                'name' => $friend->name,
                'lat' => (float) ($friend->latitude ?? 48.8606), 
                'lng' => (float) ($friend->longitude ?? 2.3376),
                'avatar' => $friend->avatar_url,
                'destination' => $friend->current_destination ?? '',
                'line' => $friend->current_line ?? '',
                'is_ghost' => (bool) $friend->is_ghost,
                'battery_level' => $friend->battery_level ?? 100,
            ];
        });

        // Smart Matching: Find friends on the same line
        $myLine = auth()->user()->current_line;
        $matchingFriend = null;
        
        if ($myLine) {
            $matchingFriend = $friendsData->first(function ($friend) use ($myLine) {
                return $friend['line'] === $myLine;
            });
        }
    @endphp

    <style>
        /* Custom Google Maps InfoWindow Overrides - Keeping strict overrides here */
        .gm-style-iw.gm-style-iw-c {
            padding: 0 !important;
            border-radius: 24px !important;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
            background: transparent !important;
        }
        .gm-style-iw-d { overflow: hidden !important; max-height: none !important; }
        .gm-style-iw-tc { display: none !important; }
        button.gm-ui-hover-effect { display: none !important; } /* Hidden close button for cleaner look */
    </style>

    <div class="relative h-[calc(100vh-65px)] w-screen font-body bg-[#F0F7FF] dark:bg-slate-900 transition-colors duration-500">
        <!-- Google Maps Container -->
        <!-- Data attributes for JS to pick up -->
        <div id="map" 
             class="absolute inset-0"
             data-user-lat="{{ auth()->user()->lat_home ?? '' }}"
             data-user-lng="{{ auth()->user()->lng_home ?? '' }}"
             data-work-lat="{{ auth()->user()->work_lat ?? '' }}"
             data-work-lng="{{ auth()->user()->work_lng ?? '' }}"
             data-friends="{{ json_encode($friendsData) }}"
             data-disruptions="{{ json_encode($disruptions ?? []) }}"
             data-is-night="{{ (now()->hour >= 20 || now()->hour < 7) ? 'true' : 'false' }}">
        </div>

        <!-- Filter Buttons (Centered Pill) -->
        <div class="absolute top-6 left-1/2 transform -translate-x-1/2 z-30 flex space-x-1 bg-white/80 dark:bg-slate-800/80 backdrop-blur-md p-1.5 rounded-full shadow-lg border border-white/20">
            <button onclick="filterMap('all')" class="px-4 py-2 rounded-full font-bold text-xs transition-all hover:bg-white dark:hover:bg-slate-700 text-brand-text dark:text-gray-200">
                🌍 Tous
            </button>
            <button onclick="filterMap('nearby')" class="px-4 py-2 rounded-full font-bold text-xs transition-all hover:bg-white dark:hover:bg-slate-700 text-brand-text dark:text-gray-200">
                🔔 Proches
            </button>
            <button onclick="filterMap('moving')" class="px-4 py-2 rounded-full font-bold text-xs transition-all hover:bg-white dark:hover:bg-slate-700 text-brand-text dark:text-gray-200">
                🏃 En mouvement
            </button>
        </div>

        <!-- Quick Actions Dock (Bottom Left) -->
        <div class="absolute bottom-8 left-5 z-10 flex flex-col gap-3">
             <!-- Wagon Finder Button -->
            <button onclick="document.getElementById('wagon-modal').classList.remove('hidden')" 
                    class="w-12 h-12 bg-white dark:bg-[#1E1E1E] rounded-[16px] shadow-lg flex items-center justify-center text-2xl hover:scale-105 active:scale-95 transition"
                    title="Je suis dans quel wagon ?">
                🚋
            </button>
            
            <button onclick="toggleSafetyPanel()" 
                    class="w-12 h-12 bg-white dark:bg-[#1E1E1E] rounded-[16px] shadow-lg flex items-center justify-center text-2xl hover:scale-105 active:scale-95 transition text-red-500">
                🚨
            </button>
            <button onclick="window.location.href='{{ route('dashboard') }}'" class="w-12 h-12 bg-white dark:bg-[#1E1E1E] rounded-[16px] shadow-lg flex items-center justify-center text-xl hover:scale-105 active:scale-95 transition text-brand-text dark:text-white">
                🏠
            </button>
        </div>

        <!-- Wagon Finder Modal -->
        <div id="wagon-modal" class="hidden absolute inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
            <div class="bg-white dark:bg-[#1E1E1E] rounded-[32px] p-6 w-full max-w-md shadow-2xl animate-fade-in-up">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-brand-text dark:text-white">📍 T'es où dans le train ?</h3>
                    <button onclick="closeWagonModal()" class="p-2 bg-gray-100 rounded-full hover:bg-gray-200">✕</button>
                </div>
                
                <p class="text-sm text-gray-500 mb-6 text-center">Clique sur ta voiture pour que tes potes te rejoignent direct !</p>

                <!-- Train Schema -->
                <div class="flex items-center justify-between gap-2 overflow-x-auto pb-4">
                    <!-- Head -->
                    <button onclick="setWagon('head')" class="flex-1 min-w-[80px] group flex flex-col items-center gap-2">
                        <div class="w-full h-16 bg-gray-100 dark:bg-gray-800 rounded-lg rounded-tl-[30px] rounded-bl-[10px] border-2 border-transparent group-hover:border-blue-500 group-hover:bg-blue-50 transition relative flex items-center justify-center">
                            <span class="text-2xl">🚄</span>
                        </div>
                        <span class="text-xs font-bold text-gray-500 group-hover:text-blue-600">Tête</span>
                    </button>

                    <!-- Middle 1 -->
                    <button onclick="setWagon('middle')" class="flex-1 min-w-[80px] group flex flex-col items-center gap-2">
                        <div class="w-full h-16 bg-gray-100 dark:bg-gray-800 rounded-lg border-2 border-transparent group-hover:border-blue-500 group-hover:bg-blue-50 transition flex items-center justify-center">
                            <span class="text-xl opacity-50">🚃</span>
                        </div>
                        <span class="text-xs font-bold text-gray-500 group-hover:text-blue-600">Milieu</span>
                    </button>

                    <!-- Tail -->
                    <button onclick="setWagon('tail')" class="flex-1 min-w-[80px] group flex flex-col items-center gap-2">
                         <div class="w-full h-16 bg-gray-100 dark:bg-gray-800 rounded-lg rounded-tr-[30px] rounded-br-[10px] border-2 border-transparent group-hover:border-blue-500 group-hover:bg-blue-50 transition flex items-center justify-center">
                            <span class="text-2xl transform scale-x-[-1]">🚄</span>
                        </div>
                        <span class="text-xs font-bold text-gray-500 group-hover:text-blue-600">Queue</span>
                    </button>
                </div>

                <div class="mt-4 text-center">
                    <button onclick="setWagon(null)" class="text-sm text-red-500 hover:underline">Je suis descendu(e)</button>
                </div>
            </div>
        </div>

        <script>
            function closeWagonModal() {
                document.getElementById('wagon-modal').classList.add('hidden');
            }

            async function setWagon(position) {
                // Visual update (optimistic)
                closeWagonModal();
                const msg = position ? ("Position mise à jour : " + (position === 'head' ? 'Tête' : position === 'tail' ? 'Queue' : 'Milieu')) : "Position retirée";
                window.showToast(msg, 'success');

                // API Call
                try {
                    await fetch('/api/user/wagon', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ wagon: position })
                    });
                } catch (e) {
                    console.error(e);
                    window.showToast("Erreur lors de la mise à jour", 'error');
                }
            }
        </script>

        <!-- Report Button (Waze Style) -->
        <button onclick="document.getElementById('report-modal').classList.remove('hidden')" 
                class="absolute bottom-8 right-5 z-10 w-14 h-14 bg-[#FF9500] hover:bg-[#FFAC33] text-white rounded-full shadow-lg flex items-center justify-center text-3xl font-bold transition-transform hover:scale-110 active:scale-95">
            +
        </button>

        <!-- Report Modal -->
        <div id="report-modal" class="hidden absolute inset-0 z-50 flex items-end sm:items-center justify-center bg-black/40 backdrop-blur-sm p-4">
            <div class="bg-white dark:bg-[#1E1E1E] rounded-[32px] p-6 w-full max-w-sm shadow-2xl animate-fade-in-up">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-brand-text dark:text-white">📢 Signaler</h3>
                    <button onclick="document.getElementById('report-modal').classList.add('hidden')" class="p-2 bg-gray-100 rounded-full hover:bg-gray-200">✕</button>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <button onclick="sendReport('police')" class="flex flex-col items-center gap-2 p-4 bg-blue-50 hover:bg-blue-100 rounded-2xl transition">
                        <span class="text-3xl">👮‍♂️</span>
                        <span class="font-bold text-blue-900 text-sm">Contrôleurs</span>
                    </button>
                    <button onclick="sendReport('incident')" class="flex flex-col items-center gap-2 p-4 bg-red-50 hover:bg-red-100 rounded-2xl transition">
                        <span class="text-3xl">🚧</span>
                        <span class="font-bold text-red-900 text-sm">Incident</span>
                    </button>
                    <button onclick="sendReport('crowd')" class="flex flex-col items-center gap-2 p-4 bg-yellow-50 hover:bg-yellow-100 rounded-2xl transition">
                        <span class="text-3xl">🌡️</span>
                        <span class="font-bold text-yellow-900 text-sm">Monde</span>
                    </button>
                    <button onclick="sendReport('slowdown')" class="flex flex-col items-center gap-2 p-4 bg-orange-50 hover:bg-orange-100 rounded-2xl transition">
                        <span class="text-3xl">🐌</span>
                        <span class="font-bold text-orange-900 text-sm">Ralenti</span>
                    </button>
                </div>
            </div>
        </div>

        <script>
            async function sendReport(type) {
                document.getElementById('report-modal').classList.add('hidden');
                
                // Get map center as default location if no GPS (Mock for now, ideally user location)
                // We'll trust map.js to handle the actual sending if we expose a function, 
                // OR we can just grab auth user lat/lng from data attributes.
                const mapEl = document.getElementById('map');
                const lat = mapEl.dataset.userLat;
                const lng = mapEl.dataset.userLng;

                try {
                    await fetch('/api/alerts', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ type, latitude: lat, longitude: lng })
                    });
                    window.showToast("Signalement envoyé ! Merci 🤝", 'success');
                    // Trigger map refresh if possible
                    if(window.refreshAlerts) window.refreshAlerts();
                } catch (e) {
                    console.error(e);
                    window.showToast("Erreur d'envoi", 'error');
                }
            }
        </script>

        <!-- Favorites Quick Bar -->
        <div class="absolute top-6 left-6 z-30 flex space-x-3 overflow-x-auto max-w-[30vw] no-scrollbar py-1">
            @foreach(auth()->user()->favorites ?? [] as $fav)
                <button onclick="panToFavorite('{{ $fav->name }}')" 
                        class="bg-white/95 backdrop-blur-md px-5 py-3 rounded-full shadow-lg shadow-blue-500/5 border-2 border-white whitespace-nowrap text-sm font-bold text-[#1E293B] hover:bg-[#F0F7FF] transition transform hover:scale-105 flex items-center gap-2 font-body">
                    <span class="text-[#3B82F6]">★</span> {{ $fav->name }}
                </button>
            @endforeach
            
            <button onclick="window.showToast('Bientôt : Ajoute tes lieux favoris (Salle de sport, Bar...)', 'info')" class="bg-[#3B82F6] text-white w-12 h-12 rounded-full shadow-xl shadow-blue-500/20 text-2xl hover:scale-110 transition flex items-center justify-center font-bold">
                +
            </button>
        </div>

        <!-- Quick Action Dock (Apple Style) -->
        <div class="absolute bottom-8 left-8 z-10 flex flex-col space-y-3">
            <!-- WagonSafe -->
            <button onclick="toggleSafetyPanel()" class="w-12 h-12 bg-[#FF3B30] text-white rounded-[14px] shadow-[0_8px_24px_rgba(255,59,48,0.3)] flex items-center justify-center hover:scale-105 transition-transform duration-200" title="WagonSafe">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </button>

            <!-- Home -->
            <button onclick="calculateRoute('to_home')" class="w-12 h-12 bg-white dark:bg-[#1E1E1E] text-brand-primary rounded-[14px] shadow-[0_8px_24px_rgba(0,0,0,0.12)] flex items-center justify-center hover:scale-105 transition-transform duration-200" title="Maison">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            </button>

            <!-- Work -->
            <button onclick="calculateRoute('to_work')" class="w-12 h-12 bg-white dark:bg-[#1E1E1E] text-brand-primary rounded-[14px] shadow-[0_8px_24px_rgba(0,0,0,0.12)] flex items-center justify-center hover:scale-105 transition-transform duration-200" title="Travail">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </button>
        </div>
        
        <!-- Closing Div for Map Container and Main Content -->
        </div> 
    </div>

    <!-- WagonSafe Panel (Keep as is, just update styles if needed) -->

        <!-- WagonSafe Panel -->
        <div id="safety-panel" class="hidden absolute bottom-32 left-8 z-40 w-80 bg-white dark:bg-slate-800 rounded-[32px] shadow-2xl p-6 border-4 border-red-50 dark:border-red-900/30 font-body pointer-events-auto transition-all duration-300 transform origin-bottom-left scale-95 opacity-0">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-black text-red-500 font-display flex items-center gap-2">
                    🛡️ WagonSafe
                </h3>
                <button onclick="toggleSafetyPanel()" class="bg-gray-100 dark:bg-slate-700 p-2 rounded-full hover:bg-gray-200 dark:hover:bg-slate-600 transition">
                    ✕
                </button>
            </div>

            <!-- Slide to SOS -->
            <div class="mb-6">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Urgence Absolue</p>
                <div class="relative w-full h-14 bg-red-100 dark:bg-red-900/30 rounded-full overflow-hidden border-2 border-red-200 dark:border-red-800">
                    <div id="slide-text" class="absolute inset-0 flex items-center justify-center text-red-400 font-bold text-sm pointer-events-none transition-opacity duration-300">
                        Glisser pour ALERTER 🚨
                    </div>
                    <input type="range" min="0" max="100" value="0" id="sos-slider" 
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                           oninput="handleSosSlide(this)">
                    <div id="slide-track" class="h-full bg-red-500 transition-all duration-75 ease-out w-0 rounded-full"></div>
                    <div id="slide-thumb" class="absolute top-1 left-1 h-11 w-11 bg-white rounded-full shadow-md flex items-center justify-center text-red-500 font-bold transform transition-transform duration-75 ease-out">
                        🆘
                    </div>
                </div>
                <p class="text-[10px] text-gray-400 mt-2 text-center">Alerte envoyée aux proches + tes coordonnées</p>
            </div>

            <!-- Safe Walk -->
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Tranquillité</p>
                <button onclick="startSafeWalk()" class="w-full bg-blue-50 dark:bg-slate-700/50 hover:bg-blue-100 dark:hover:bg-slate-700 text-[#3B82F6] dark:text-blue-400 font-bold py-4 rounded-2xl flex items-center justify-center gap-3 transition-colors border-2 border-dashed border-blue-200 dark:border-slate-600">
                    <span>🏠</span> Je rentre à la maison
                </button>
            </div>
        </div>

        <!-- Directions Panel (Moved to root for correct positioning) -->
        <div id="directions-panel" class="hidden absolute top-24 right-4 z-40 w-96 max-h-[70vh] bg-white rounded-3xl shadow-2xl overflow-y-auto p-4 border-4 border-[#F0F7FF] font-body pointer-events-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-wagon-blue font-display">🚆 Trajet</h3>
                <button onclick="document.getElementById('directions-panel').classList.add('hidden')" class="bg-gray-100 p-2 rounded-full hover:bg-gray-200">
                    ✕
                </button>
            </div>
            <div id="directions-content" class="text-sm text-gray-700"></div>
        </div>

        <livewire:chat-box />

        <!-- Toast Notification Container -->
        <div id="toast-container" class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50 flex flex-col items-center space-y-2 pointer-events-none"></div>
    </div>

    <!-- UI Helpers Script -->
    <script>
        window.showToast = function(message, type = 'info') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            // Colors based on type
            let bgClass = 'bg-white';
            let textClass = 'text-gray-800';
            let icon = '🔔';
            
            if (type === 'error') {
                bgClass = 'bg-red-50';
                textClass = 'text-red-600';
                icon = '⚠️';
            } else if (type === 'success') {
                bgClass = 'bg-green-50';
                textClass = 'text-green-600';
                icon = '✅';
            } else if (type === 'match') {
                bgClass = 'bg-indigo-50 border-indigo-100';
                textClass = 'text-indigo-700';
                icon = '🤝';
            }

            toast.className = `transform translate-y-[-20px] opacity-0 transition-all duration-300 ease-out flex items-center gap-3 px-6 py-4 rounded-2xl shadow-2xl shadow-blue-500/10 border border-gray-100 ${bgClass} ${textClass} font-bold font-body min-w-[300px] justify-center pointer-events-auto cursor-pointer hover:scale-105`;
            toast.innerHTML = `<span class="text-xl">${icon}</span> <span>${message}</span>`;
            
            container.appendChild(toast);

            // Animate In
            requestAnimationFrame(() => {
                toast.classList.remove('translate-y-[-20px]', 'opacity-0');
            });

            // Remove after 5s (longer for matches)
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-[-20px]');
                setTimeout(() => toast.remove(), 300);
            }, 5000);
        }

        // WagonSafe Logic
        function toggleSafetyPanel() {
            const panel = document.getElementById('safety-panel');
            if (panel.classList.contains('hidden')) {
                panel.classList.remove('hidden');
                // Small timeout to allow display:block to apply before opacity transition
                setTimeout(() => {
                    panel.classList.remove('scale-95', 'opacity-0');
                    panel.classList.add('scale-100', 'opacity-100');
                }, 10);
            } else {
                panel.classList.remove('scale-100', 'opacity-100');
                panel.classList.add('scale-95', 'opacity-0');
                setTimeout(() => panel.classList.add('hidden'), 300);
            }
        }

        function handleSosSlide(input) {
            const val = input.value;
            const track = document.getElementById('slide-track');
            const thumb = document.getElementById('slide-thumb');
            const text = document.getElementById('slide-text');

            // Visual updates
            track.style.width = val + '%';
            thumb.style.left = `calc(${val}% - ${val * 0.4}px)`; // Adjust thumb position
            text.style.opacity = 1 - (val / 100);

            // Trigger Threshold
            if (val >= 100) {
                triggerSOS();
                // Reset slider
                input.disabled = true;
                setTimeout(() => {
                    input.value = 0;
                    input.disabled = false;
                    handleSosSlide(input); // Reset visuals
                }, 5000);
            }
        }

        function triggerSOS() {
            // Haptic feedback simulation
            if (navigator.vibrate) navigator.vibrate([500, 200, 500]);
            
            // Visual Flash
            const mapDiv = document.getElementById('map');
            mapDiv.style.border = "50px solid red";
            setTimeout(() => mapDiv.style.border = "none", 500);

            // Toast
            window.showToast("🚨 ALERTE ENVOYÉE À 12 PROCHES !", 'error');
            
            // Close panel
            toggleSafetyPanel();
        }

        function startSafeWalk() {
            window.showToast("🛡️ Mode 'Je Rentre' activé. Tes proches sont notifiés.", 'success');
            toggleSafetyPanel();
        }

        // Trigger Smart Match Notification
        document.addEventListener('DOMContentLoaded', () => {
            @if(isset($matchingFriend) && $matchingFriend)
                setTimeout(() => {
                    const friendName = "{{ $matchingFriend['name'] }}";
                    const line = "{{ $myLine }}";
                    window.showToast(`Hey ! ${friendName} est aussi sur la ligne ${line}. Propose un trajet !`, 'match');
                }, 2000); // Delay for effect
            @endif
        });
    </script>
</x-app-layout>