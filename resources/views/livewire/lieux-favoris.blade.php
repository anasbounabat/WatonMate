<div class="card-warm mb-6">
    <h2 class="font-bubble text-wagon-blue text-2xl mb-4">Mes Lieux</h2>
    
    <div class="space-y-4">
        <!-- MAISON -->
        <label class="block text-gray-500 font-bold mb-1">🏠 Maison</label>
        <div class="flex space-x-2">
            <input type="text" 
                   id="address_home_input"
                   wire:model="address_home" 
                   onchange="geocodeAddress('home')"
                   class="flex-1 p-4 rounded-2xl border-2 border-[#F8FAFC] font-outfit focus:border-wagon-blue focus:ring-wagon-blue input-bubble"
                   placeholder="Ton adresse précise...">
            
            <button onclick="geocodeAddress('home')" class="bg-gray-100 text-gray-600 p-4 rounded-2xl font-bold hover:bg-gray-200 transition">
                🔍
            </button>
        </div>

        <!-- TRAVAIL -->
        <label class="block text-gray-500 font-bold mb-1 mt-4">💼 Travail</label>
        <div class="flex space-x-2">
            <input type="text" 
                   id="address_work_input"
                   wire:model="work_address" 
                   onchange="geocodeAddress('work')"
                   class="flex-1 p-4 rounded-2xl border-2 border-[#F8FAFC] font-outfit focus:border-wagon-blue focus:ring-wagon-blue input-bubble"
                   placeholder="Lieu de travail...">
            
            <button onclick="geocodeAddress('work')" class="bg-gray-100 text-gray-600 p-4 rounded-2xl font-bold hover:bg-gray-200 transition">
                🔍
            </button>
        </div>

        <button wire:click="save" class="btn-propose w-full justify-center mt-6">
            ENREGISTRER
        </button>
    </div>

    @if (session()->has('message'))
        <div class="mt-4 p-3 bg-green-100 text-wagon-green font-bold rounded-xl text-center">
            {{ session('message') }}
        </div>
    @endif

    <script>
        function geocodeAddress(type) {
            // type peut être 'home' ou 'work'
            let inputId = '';
            if (type === 'home') {
                inputId = 'address_home_input';
            } else if (type === 'work') {
                inputId = 'address_work_input';
            }

            const address = document.getElementById(inputId).value;
            const geocoder = new google.maps.Geocoder();

            geocoder.geocode({ address: address }, (results, status) => {
                if (status === "OK") {
                    const lat = results[0].geometry.location.lat();
                    const lng = results[0].geometry.location.lng();
                    const formattedAddress = results[0].formatted_address;

                    if (type === 'home') {
                        @this.set('lat_home', lat);
                        @this.set('lng_home', lng);
                        @this.set('address_home', formattedAddress);
                    } else if (type === 'work') {
                        @this.set('work_lat', lat);
                        @this.set('work_lng', lng);
                        @this.set('work_address', formattedAddress);
                    }
                    
                    console.log(`Données ${type} envoyées à Livewire : `, lat, lng);
                } else {
                    alert("Erreur Google Maps : " + status);
                }
            });
        }
    </script>
</div>
