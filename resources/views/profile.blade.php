<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-bold text-3xl text-brand-text leading-tight drop-shadow-sm">
            {{ __('Mon Profil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="p-8 bg-white shadow-soft rounded-[45px] border-4 border-gray-50">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <!-- Wagon Wrapped Stats (New) -->
            <div class="p-8 bg-gradient-to-br from-[#0071e3] to-[#2563EB] shadow-lg rounded-[45px] text-white overflow-hidden relative group">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl group-hover:bg-white/20 transition duration-700"></div>
                
                <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                    <span class="text-3xl">🏆</span> Wagon Wrapped (Cette Semaine)
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative z-10">
                    <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/20">
                        <p class="text-sm opacity-80 uppercase tracking-widest mb-1">Trajets</p>
                        <p class="text-4xl font-black font-display">{{ auth()->user()->trips_count ?? 12 }}</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/20">
                        <p class="text-sm opacity-80 uppercase tracking-widest mb-1">Distance</p>
                        <p class="text-4xl font-black font-display">{{ auth()->user()->weekly_km ?? 42 }} <span class="text-lg">km</span></p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/20">
                        <p class="text-sm opacity-80 uppercase tracking-widest mb-1">Mood</p>
                        <p class="text-4xl font-black">{{ auth()->user()->current_mood ? ucfirst(auth()->user()->current_mood) : 'Chill' }}</p>
                    </div>
                </div>
            </div>

            <!-- Privacy & Mood (Smart Ghost Mode) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                 <div class="p-8 bg-white shadow-soft rounded-[45px] border-4 border-gray-50">
                    <h3 class="text-xl font-bold text-brand-text mb-6">👻 Mode Fantôme Intelligent</h3>
                    <div class="space-y-3">
                        <button class="w-full flex items-center justify-between p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition group">
                            <span class="font-bold text-gray-600">Invisible pour 1 heure</span>
                            <span class="bg-white text-gray-400 px-3 py-1 rounded-full text-xs font-bold group-hover:text-blue-500 shadow-sm border">Go</span>
                        </button>
                         <button class="w-full flex items-center justify-between p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition group">
                            <span class="font-bold text-gray-600">Jusqu'à ce soir (8h)</span>
                            <span class="bg-white text-gray-400 px-3 py-1 rounded-full text-xs font-bold group-hover:text-blue-500 shadow-sm border">Go</span>
                        </button>
                    </div>
                </div>

                <div class="p-8 bg-white shadow-soft rounded-[45px] border-4 border-gray-50">
                    <h3 class="text-xl font-bold text-brand-text mb-6">🎧 Ton Mood Actuel</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <button class="p-4 rounded-2xl bg-blue-50 hover:bg-blue-100 text-blue-600 font-bold transition flex flex-col items-center">
                            <span class="text-2xl mb-1">🗣️</span> Papoteur
                        </button>
                         <button class="p-4 rounded-2xl bg-purple-50 hover:bg-purple-100 text-purple-600 font-bold transition flex flex-col items-center">
                            <span class="text-2xl mb-1">🎧</span> Musique
                        </button>
                         <button class="p-4 rounded-2xl bg-yellow-50 hover:bg-yellow-100 text-yellow-600 font-bold transition flex flex-col items-center">
                            <span class="text-2xl mb-1">📚</span> Focus
                        </button>
                         <button class="p-4 rounded-2xl bg-gray-50 hover:bg-gray-100 text-gray-600 font-bold transition flex flex-col items-center">
                            <span class="text-2xl mb-1">😴</span> HS
                        </button>
                    </div>
                </div>
            </div>

            <div class="p-8 bg-white shadow-soft rounded-[45px] border-4 border-gray-50">
                <div class="max-w-xl">
                    <livewire:lieux-favoris />
                </div>
            </div>

            <div class="p-8 bg-white shadow-soft rounded-[45px] border-4 border-gray-50">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <div class="p-8 bg-white shadow-soft rounded-[45px] border-4 border-gray-50">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
