<section>
    <header>
        <h2 class="text-xl font-bold font-display text-brand-text">
            {{ __('Lieux Favoris') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 font-body">
            {{ __("Définissez vos lieux pour utiliser les boutons rapides sur la carte.") }}
        </p>
    </header>

    <form wire:submit="updateHomeWork" class="mt-6 space-y-6">
        
        <!-- Maison -->
        <div wire:ignore>
            <x-input-label for="home_address" :value="__('Adresse Maison')" />
            <input id="home_address" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Rechercher votre adresse..." onfocus="initAutocomplete('home')" value="{{ $home_address }}">
            
            <!-- Hidden inputs for coordinates -->
            <input type="hidden" wire:model="home_lat" id="home_lat">
            <input type="hidden" wire:model="home_lng" id="home_lng">
            <input type="hidden" wire:model="home_address" id="home_address_text">
        </div>
        
        <div class="mt-2 text-xs text-gray-500">
            Lat: <span x-text="$wire.home_lat ?? '...'"></span> / Lng: <span x-text="$wire.home_lng ?? '...'"></span>
        </div>

        <!-- Travail -->
        <div wire:ignore class="mt-4">
            <x-input-label for="work_address" :value="__('Adresse Travail')" />
            <input id="work_address" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Rechercher votre adresse..." onfocus="initAutocomplete('work')" value="{{ $work_address }}">
            
            <!-- Hidden inputs for coordinates -->
            <input type="hidden" wire:model="work_lat" id="work_lat">
            <input type="hidden" wire:model="work_lng" id="work_lng">
            <input type="hidden" wire:model="work_address" id="work_address_text">
        </div>
        
        <div class="mt-2 text-xs text-gray-500">
            Lat: <span x-text="$wire.work_lat ?? '...'"></span> / Lng: <span x-text="$wire.work_lng ?? '...'"></span>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Sauvegarder') }}</x-primary-button>

            <x-action-message class="me-3" on="profile-updated">
                {{ __('Sauvegardé.') }}
            </x-action-message>
        </div>
    </form>
    
    
    <script>
        async function initAutocomplete(type) {
            const input = document.getElementById(type + '_address');
            if (input.dataset.initialized) return;

            // Wait for API to load
            await google.maps.importLibrary("places");

            const autocomplete = new google.maps.places.Autocomplete(input, {
                fields: ["geometry", "name", "formatted_address"],
                types: ["geocode", "establishment"]
            });

            autocomplete.addListener("place_changed", () => {
                const place = autocomplete.getPlace();
                if (!place.geometry || !place.geometry.location) {
                     window.alert("Adresse non trouvée : '" + place.name + "'");
                     return;
                }

                const lat = place.geometry.location.lat();
                const lng = place.geometry.location.lng();
                const address = place.name + (place.formatted_address ? ', ' + place.formatted_address : '');

                // Update Livewire properties manually
                @this.set(type + '_lat', lat);
                @this.set(type + '_lng', lng);
                @this.set(type + '_address', address);
            });
            
            input.dataset.initialized = "true";
        }
    </script>
</section>
