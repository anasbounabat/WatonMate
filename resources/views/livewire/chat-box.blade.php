<div x-data="{ open: @entangle('receiver') }" 
     x-show="open" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-10 scale-95"
     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
     class="fixed bottom-24 right-8 w-96 bg-white/95 backdrop-blur-xl rounded-[32px] shadow-2xl shadow-blue-500/20 z-50 overflow-hidden border-4 border-[#F0F7FF] font-body" 
     x-cloak>
    
    @if($receiver)
        <!-- Header -->
        <div class="bg-gradient-to-r from-[#3B82F6] to-[#2563EB] p-5 text-white flex justify-between items-center shadow-lg relative z-10">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <img src="{{ $receiver->avatar_url }}" class="w-10 h-10 rounded-full border-2 border-white/30 shadow-sm">
                    <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 rounded-full border-2 border-[#3B82F6]"></div>
                </div>
                <div>
                    <h3 class="font-bold font-display text-lg leading-none">{{ $receiver->name }}</h3>
                    <span class="text-blue-100 text-xs text-opacity-80">En ligne</span>
                </div>
            </div>
            <button @click="open = false" class="bg-white/20 p-2 rounded-full hover:bg-white/30 transition text-sm">✕</button>
        </div>
        
        <!-- Messages Area -->
        <div class="h-80 overflow-y-auto p-4 bg-[#F8FAFC] flex flex-col space-y-4" id="chat-messages">
            @foreach($messages as $msg)
                @php
                    $isMe = $msg->sender_id === auth()->id();
                    $isInvite = Str::contains($msg->body, ['on fait le trajet ensemble', 'Invitation Trajet']);
                @endphp

                <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                    <div class="{{ $isMe ? 'bg-gradient-to-br from-[#3B82F6] to-[#2563EB] text-white rounded-tr-none' : 'bg-white text-gray-700 shadow-sm border border-gray-100 rounded-tl-none' }} 
                                rounded-[24px] py-3 px-5 max-w-[85%] break-words relative group cursor-default transition hover:scale-[1.02]">
                        
                        @if($isInvite)
                            <!-- TRAVEL REQUEST CARD -->
                            <div class="bg-white/10 rounded-xl p-3 mb-2 border border-white/20 backdrop-blur-sm">
                                <div class="flex items-center gap-2 mb-2 border-b border-white/20 pb-2">
                                    <span class="text-2xl">🎟️</span>
                                    <span class="font-bold text-sm uppercase tracking-wide opacity-90">Invitation Trajet</span>
                                </div>
                                <div class="text-sm opacity-95 mb-3">
                                    {{ $msg->body }}
                                </div>
                                @if(!$isMe)
                                    <div class="flex gap-2">
                                        <button class="flex-1 bg-white text-[#3B82F6] py-1.5 rounded-lg text-xs font-bold hover:bg-gray-100 transition shadow-sm">
                                            Accepter
                                        </button>
                                        <button class="flex-1 bg-black/20 text-white py-1.5 rounded-lg text-xs font-bold hover:bg-black/30 transition">
                                            Refuser
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @else
                            <!-- STANDARD MESSAGE -->
                            {{ $msg->body }}
                        @endif

                        <span class="text-[10px] opacity-50 absolute bottom-1 {{ $isMe ? 'left-2' : 'right-2' }}">
                            {{ $msg->created_at->format('H:i') }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Input Area -->
        <form wire:submit.prevent="sendMessage" class="p-3 bg-white border-t border-gray-100 flex items-center gap-2">
            <input wire:model="body" type="text" placeholder="Écris un message..." 
                   class="flex-1 bg-gray-50 border-none rounded-full px-5 py-3 focus:ring-2 focus:ring-blue-100 focus:bg-white transition text-gray-700 placeholder-gray-400 font-medium">
            
            <button type="submit" class="bg-[#3B82F6] text-white rounded-full p-3 shadow-lg shadow-blue-500/30 hover:scale-110 hover:rotate-12 transition duration-300 flex items-center justify-center">
                <svg class="w-5 h-5 translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
            </button>
        </form>

        <script>
            // Scroll to bottom on load and update
            document.addEventListener('livewire:initialized', () => {
                const chatContainer = document.getElementById('chat-messages');
                const scrollToBottom = () => chatContainer.scrollTop = chatContainer.scrollHeight;
                
                scrollToBottom();
                Livewire.on('scroll-bottom', scrollToBottom);
            });
        </script>
    @endif
</div>
