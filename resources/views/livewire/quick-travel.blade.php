<div class="fixed top-20 left-4 z-40 w-72">
    <button x-show="!$wire.showPanel" @click="$wire.showPanel = true" 
            class="bg-indigo-600 text-white p-3 rounded-full shadow-2xl hover:scale-110 transition flex items-center justify-center w-12 h-12">
        📍
    </button>

    <div x-show="$wire.showPanel" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-x-10"
         class="bg-white/90 backdrop-blur-md p-5 rounded-3xl shadow-2xl border border-white/20"
         x-cloak>
        
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-indigo-900 font-extrabold text-lg">WagonMate Trip</h3>
            <button @click="$wire.showPanel = false" class="text-gray-400 hover:text-gray-600">✕</button>
        </div>

        <div class="space-y-4">
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase ml-1">Ligne</label>
                <select wire:model="line" class="w-full border-none bg-gray-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 mt-1 p-3">
                    <option value="">Sélectionner une ligne</option>
                    @foreach($lines as $l)
                        <option value="{{ $l }}">{{ $l }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-xs font-bold text-gray-500 uppercase ml-1">Destination</label>
                <input wire:model="destination" type="text" placeholder="Gare d'arrivée..." 
                       class="w-full border-none bg-gray-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 mt-1 p-3">
            </div>

            <div>
                <label class="text-xs font-bold text-gray-500 uppercase ml-1">Position dans le train</label>
                <div class="flex space-x-2 mt-1">
                    <button wire:click="$set('wagon_position', 'head')"
                            class="flex-1 py-2 rounded-lg text-xs font-bold border-2 transition {{ $wagon_position === 'head' ? 'border-indigo-600 bg-indigo-50 text-indigo-700' : 'border-gray-200 text-gray-500 hover:border-gray-300' }}">
                        ⬆️ Tête
                    </button>
                    <button wire:click="$set('wagon_position', 'middle')"
                            class="flex-1 py-2 rounded-lg text-xs font-bold border-2 transition {{ $wagon_position === 'middle' ? 'border-indigo-600 bg-indigo-50 text-indigo-700' : 'border-gray-200 text-gray-500 hover:border-gray-300' }}">
                        ⏹️ Milieu
                    </button>
                    <button wire:click="$set('wagon_position', 'tail')"
                            class="flex-1 py-2 rounded-lg text-xs font-bold border-2 transition {{ $wagon_position === 'tail' ? 'border-indigo-600 bg-indigo-50 text-indigo-700' : 'border-gray-200 text-gray-500 hover:border-gray-300' }}">
                        ⬇️ Queue
                    </button>
                </div>
            </div>

            <button wire:click="setTravel" 
                    class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 active:scale-95 transition">
                C'est parti ! 🚀
            </button>
        </div>

        <div class="flex items-center justify-between p-2 bg-gray-100 rounded-xl mt-4">
            <span class="text-xs font-bold text-gray-600 flex items-center">
                <span class="mr-2">👻</span> Mode Fantôme
            </span>
            <button wire:click="toggleGhostMode" 
                    class="relative inline-flex h-6 w-11 items-center rounded-full transition {{ auth()->user()->is_ghost ? 'bg-indigo-600' : 'bg-gray-300' }}">
                <span class="inline-block h-4 w-4 transform rounded-full bg-white transition {{ auth()->user()->is_ghost ? 'translate-x-6' : 'translate-x-1' }}"></span>
            </button>
        </div>
    </div>
</div>
