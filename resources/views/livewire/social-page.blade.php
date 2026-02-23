<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-12">
    
    <!-- Notifications -->
    @if (session()->has('message'))
        <div class="bg-brand-success/10 border-l-4 border-brand-success text-brand-success px-6 py-4 rounded-r-xl shadow-sm flex items-center">
            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span class="font-medium font-body">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Barre de Recherche -->
    <div class="space-y-6">
        <h2 class="text-3xl font-display text-brand-text drop-shadow-sm">Rechercher des amis</h2>
        <div class="relative group">
            <input wire:model.live.debounce.300ms="search" type="text" 
                   class="w-full bg-white border-4 border-gray-50 rounded-[28px] shadow-soft focus:ring-0 focus:border-brand-primary/30 p-5 pl-14 text-lg font-body placeholder-gray-400 transition-all duration-300 group-hover:shadow-lg" 
                   placeholder="Rechercher un pseudo...">
            <div class="absolute top-6 left-6 text-gray-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>

        <!-- Résultats de recherche -->
        @if(!empty($searchResults))
            <div class="mt-6 bg-white rounded-[45px] shadow-xl border-4 border-gray-50 overflow-hidden">
                @foreach($searchResults as $result)
                    <div class="flex items-center justify-between p-6 border-b border-gray-50 hover:bg-brand-bg/50 transition duration-300 last:border-0">
                        <div class="flex items-center space-x-4">
                            <img src="{{ $result->avatar_path ?? 'https://i.pravatar.cc/150?u='.$result->id }}" class="w-12 h-12 rounded-full bg-gray-100 object-cover ring-4 ring-white shadow-sm">
                            <span class="font-bold text-brand-text text-lg font-body">{{ $result->name }}</span>
                        </div>
                        <button wire:click="sendRequest({{ $result->id }})" 
                                class="bg-brand-primary text-white px-6 py-3 rounded-2xl text-sm font-bold shadow-lg shadow-brand-primary/30 hover:scale-105 hover:bg-blue-600 transition-transform duration-300 flex items-center gap-2">
                            <span>Ajouter</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </button>
                    </div>
                @endforeach
            </div>
        @elseif(strlen($search) >= 2)
            <div class="mt-4 text-gray-400 text-center font-body italic bg-white/50 py-4 rounded-3xl mx-auto w-fit px-8">Aucun utilisateur trouvé</div>
        @endif
    </div>

    <!-- Demandes en attente -->
    @if($receivedRequests->count() > 0)
        <div class="space-y-6">
            <h2 class="text-2xl font-display text-brand-text flex items-center gap-3">
                Demandes reçues 
                <span class="bg-brand-primary/10 text-brand-primary text-sm font-bold px-3 py-1 rounded-full font-body">{{ $receivedRequests->count() }}</span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($receivedRequests as $request)
                    <div class="bg-white p-6 rounded-[35px] border-4 border-gray-50 shadow-soft hover:shadow-xl transition duration-300 flex items-center justify-between group">
                        <div class="flex items-center space-x-4">
                            <img src="{{ $request->avatar_path ?? 'https://i.pravatar.cc/150?u='.$request->id }}" class="w-14 h-14 rounded-full border-4 border-brand-bg shadow-sm">
                            <div>
                                <h3 class="font-bold text-brand-text text-lg font-display">{{ $request->name }}</h3>
                                <p class="text-sm text-brand-primary font-medium font-body bg-brand-primary/5 px-2 py-0.5 rounded-lg inline-block mt-1">Nouvelle demande</p>
                            </div>
                        </div>
                        <div class="flex space-x-3">
                             <button wire:click="acceptRequest({{ $request->id }})" 
                                     class="bg-brand-success text-white w-10 h-10 rounded-2xl shadow-lg shadow-brand-success/30 hover:scale-110 hover:bg-emerald-500 transition-all flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </button>
                            <button class="bg-white text-gray-300 w-10 h-10 rounded-2xl border-2 border-gray-100 hover:text-red-500 hover:border-red-100 hover:bg-red-50 hover:scale-110 transition-all flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Liste d'amis -->
    <div class="space-y-6">
        <h2 class="text-3xl font-display text-brand-text drop-shadow-sm">Mes Amis <span class="text-gray-300 text-xl font-body ml-2">({{ $friends->count() }})</span></h2>
        
        @if($friends->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($friends as $friend)
                <a href="{{ route('messages', ['friend' => $friend->id]) }}" wire:navigate class="block">
                    <div class="bg-white p-6 rounded-[40px] shadow-soft border-4 border-gray-50 hover:border-brand-primary/10 hover:shadow-xl transition-all duration-300 flex items-center space-x-5 group cursor-pointer">
                        <div class="relative">
                            <img src="{{ $friend->avatar_url }}" class="w-16 h-16 rounded-full ring-4 ring-brand-bg group-hover:scale-105 transition-transform duration-300">
                            @if($friend->current_line)
                                <span class="absolute bottom-0 right-0 w-4 h-4 bg-brand-success border-2 border-white rounded-full"></span>
                            @endif
                        </div>
                        <div>
                            <h3 class="font-bold text-brand-text text-lg font-display mb-1 flex items-center gap-2">
                                {{ $friend->name }}
                                <!-- Badges -->
                                <div class="flex -space-x-2">
                                    @foreach($friend->badges->take(3) as $badge)
                                        <span title="{{ $badge->name }} : {{ $badge->description }}" 
                                              class="w-6 h-6 bg-white rounded-full flex items-center justify-center text-[10px] shadow-sm border border-gray-100 cursor-help transform hover:scale-150 transition-transform z-0 hover:z-10">
                                            {{ $badge->icon }}
                                        </span>
                                    @endforeach
                                </div>
                            </h3>
                            @if($friend->current_line)
                                <div class="flex items-center gap-2 bg-brand-success/10 text-brand-success px-3 py-1 rounded-full w-fit">
                                    <span class="w-1.5 h-1.5 bg-brand-success rounded-full animate-pulse"></span>
                                    <span class="text-xs font-bold font-body">En ligne : {{ $friend->current_line }}</span>
                                </div>
                            @else
                                <p class="text-xs text-gray-400 font-medium font-body bg-gray-50 px-3 py-1 rounded-full w-fit">Hors ligne</p>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        @else
            <div class="text-center py-12">
                <div class="bg-white/50 rounded-[40px] p-8 inline-block shadow-sm">
                    <p class="text-gray-500 font-body text-lg">Vous n'avez pas encore d'amis. Lancez une recherche ! 🚀</p>
                </div>
            </div>
        @endif
    </div>
</div>
