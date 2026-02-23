<div class="flex h-full bg-white font-sans">
    <!-- Sidebar: Friend List -->
    <div class="w-1/3 border-r border-[#d2d2d7]/30 bg-[#F5F5F7] flex flex-col">
        <!-- Sidebar Header -->
        <div class="px-5 py-4 border-b border-[#d2d2d7]/30 flex justify-between items-center bg-[#F5F5F7]">
            <h2 class="font-bold text-2xl tracking-tight text-brand-text">Messages</h2>
            <button class="text-brand-primary p-2 rounded-full hover:bg-[#E5E5EA] transition" title="Nouveau message">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            </button>
        </div>

        <!-- Search Bar -->
        <div class="px-4 py-3 bg-[#F5F5F7]">
            <div class="relative">
                <input type="text" placeholder="Rechercher" class="w-full bg-[#E5E5EA] border-none rounded-[10px] py-1.5 pl-9 pr-4 text-[15px] text-brand-text placeholder-[#8E8E93] focus:ring-0">
                <svg class="w-4 h-4 text-[#8E8E93] absolute left-2.5 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>

        <!-- List -->
        <div class="flex-1 overflow-y-auto px-3 space-y-1 py-2">
            @forelse($friends as $friend)
                <button wire:click="selectFriend({{ $friend->id }})" 
                        class="w-full text-left p-3 flex items-center gap-3 rounded-[12px] transition-all duration-200 group relative
                        {{ $selectedFriendId === $friend->id ? 'bg-[#0071e3] text-white shadow-md' : 'hover:bg-[#E5E5EA] text-brand-text' }}">
                    
                    <!-- Avatar -->
                    <div class="relative flex-shrink-0">
                         <img src="{{ $friend->avatar_url }}" class="w-12 h-12 rounded-full object-cover border border-black/5 bg-white">
                         <!-- Online Dot -->
                         <div class="absolute bottom-0 right-0 w-3 h-3 bg-[#34C759] rounded-full border-2 border-white {{ $selectedFriendId === $friend->id ? 'border-[#0071e3]' : '' }}"></div>
                    </div>
                    
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-baseline mb-0.5">
                            <h3 class="font-semibold text-[16px] truncate leading-tight">
                                {{ $friend->name }}
                            </h3>
                            @if($friend->last_message_at)
                                <span class="text-[13px] font-normal {{ $selectedFriendId === $friend->id ? 'text-blue-100' : 'text-[#8E8E93]' }} flex-shrink-0 ml-2">
                                    {{ \Carbon\Carbon::parse($friend->last_message_at)->format('H:i') }}
                                </span>
                            @endif
                        </div>
                        <p class="text-[14px] truncate leading-tight {{ $selectedFriendId === $friend->id ? 'text-blue-50' : 'text-[#8E8E93] line-clamp-2' }}">
                           {{ $friend->last_message_at ? 'Clique pour lire...' : 'Nouvelle discussion' }}
                        </p>
                    </div>

                    <!-- Chevron (Active only) -->
                    @if($selectedFriendId === $friend->id)
                        <svg class="w-5 h-5 text-white/50 absolute right-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    @endif
                </button>
            @empty
                <div class="p-8 text-center text-gray-400 font-body">
                    <p>Aucun ami pour le moment.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Main Chat Area -->
    <div class="flex-1 flex flex-col bg-white relative">
        @if($currentFriend)
            <!-- Chat Header (Blurry) -->
            <div class="px-6 py-3 border-b border-[#d2d2d7]/30 flex items-center justify-between bg-white/80 backdrop-blur-xl z-20 sticky top-0">
                <div class="flex items-center space-x-3">
                    <img src="{{ $currentFriend->avatar_url }}" class="w-9 h-9 rounded-full border border-black/5">
                    <div class="flex flex-col">
                        <h2 class="font-semibold text-[16px] text-brand-text leading-tight">{{ $currentFriend->name }}</h2>
                        <span class="text-[12px] text-[#8E8E93]">En ligne maintentant</span>
                    </div>
                </div>
                <button class="text-brand-primary font-medium text-sm hover:underline bg-[#F5F5F7] px-3 py-1 rounded-full">Détails</button>
            </div>

            <!-- Messages List -->
            <div class="flex-1 overflow-y-auto p-4 space-y-2 z-0 bg-white" id="messages-container">
                @forelse($messages as $msg)
                    @php $isMe = $msg->sender_id === auth()->id(); @endphp
                    <div class="flex w-full {{ $isMe ? 'justify-end' : 'justify-start' }} group items-end gap-2 animate-fade-in-up">
                        
                        @if(!$isMe)
                            <img src="{{ $currentFriend->avatar_url }}" class="w-7 h-7 rounded-full border border-black/5 bg-gray-100 flex-shrink-0 mb-1">
                        @endif

                        <div class="max-w-[70%] flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}">
                            <!-- Bubble -->
                            <div class="px-4 py-2 text-[16px] leading-relaxed relative shadow-sm
                                {{ $isMe 
                                    ? 'bg-blue-600 text-white rounded-[20px] rounded-br-[4px]' 
                                    : 'bg-gray-200 text-gray-900 rounded-[20px] rounded-bl-[4px]' }}">
                                {{ $msg->body }}
                            </div>
                            
                            <!-- Timestamp -->
                            <div class="text-[10px] text-[#8E8E93] mt-1 px-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                {{ $msg->created_at->format('H:i') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Empty State -->
                    <div class="h-full flex flex-col items-center justify-center text-center opacity-50">
                        <img src="{{ $currentFriend->avatar_url }}" class="w-20 h-20 rounded-full mb-4 grayscale opacity-50">
                        <p class="text-sm text-gray-500">Aucun message avec {{ $currentFriend->name }}</p>
                        <p class="text-xs text-gray-400">Envoyez un message pour commencer !</p>
                    </div>
                @endforelse
            </div>

            <!-- Input Area -->
            <div class="p-4 bg-white border-t border-[#d2d2d7]/30 z-20 pb-6">
                <form wire:submit.prevent="sendMessage" class="flex items-end gap-3 relative">
                    <button type="button" class="text-[#8E8E93] hover:text-brand-primary transition p-2 mb-0.5">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </button>
                    
                    <div class="flex-1 relative">
                        <input wire:model="body" type="text" 
                               placeholder="iMessage" 
                               class="w-full bg-white border border-[#d2d2d7] rounded-[20px] py-2.5 px-4 focus:ring-2 focus:ring-[#0071e3]/20 focus:border-[#0071e3] transition text-[16px] text-brand-text placeholder-[#8E8E93]">
                    </div>
                    
                    <button type="submit" 
                            class="bg-[#0071e3] text-white w-9 h-9 rounded-full hover:bg-[#0077ED] transition shadow-md flex items-center justify-center flex-shrink-0 mb-0.5">
                        <svg class="w-5 h-5 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14M12 5l7 7-7 7"></path></svg>
                    </button>
                </form>
            </div>
        @else
            <!-- No Conversation Selected -->
            <div class="flex-1 flex items-center justify-center flex-col text-center p-8 bg-[#F5F5F7]/50">
                <div class="bg-white p-6 rounded-[24px] shadow-sm mb-4">
                    <span class="text-4xl">💬</span>
                </div>
                <h3 class="font-semibold text-xl text-brand-text mb-2">Vos messages</h3>
                <p class="text-[#8E8E93] max-w-xs text-sm">Sélectionnez une discussion pour afficher les messages et répondre.</p>
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('livewire:initialized', () => {
         const container = document.getElementById('messages-container');
         const scroll = () => { if(container) container.scrollTop = container.scrollHeight; };
         
         scroll();
         Livewire.on('message-sent', () => setTimeout(scroll, 50));
    });
</script>
