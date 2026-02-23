
export async function initMap() {
    const mapElement = document.getElementById('map');
    if (!mapElement) return;

    // Retrieve Data from Data Attributes
    const userLat = parseFloat(mapElement.dataset.userLat);
    const userLng = parseFloat(mapElement.dataset.userLng);
    const workLat = parseFloat(mapElement.dataset.workLat);
    const workLng = parseFloat(mapElement.dataset.workLng);
    const friendsData = JSON.parse(mapElement.dataset.friends);
    const disruptionsData = JSON.parse(mapElement.dataset.disruptions || '[]');

    const isNight = mapElement.dataset.isNight === 'true';

    const { Map } = await google.maps.importLibrary("maps");
    const { DirectionsService, DirectionsRenderer } = await google.maps.importLibrary("routes");
    const { AdvancedMarkerElement } = await google.maps.importLibrary("marker");

    const directionsService = new DirectionsService();
    const directionsRenderer = new DirectionsRenderer({
        suppressMarkers: true,
        polylineOptions: {
            strokeColor: isNight ? '#60A5FA' : '#3B82F6', // Lighter blue for night mode
            strokeOpacity: 0.8,
            strokeWeight: 6
        }
    });

    const aulnayCenter = { lat: 48.9333, lng: 2.5 };
    const initialPos = (!isNaN(userLat) && !isNaN(userLng)) ? { lat: userLat, lng: userLng } : aulnayCenter;

    // Dark Mode Style JSON
    const nightStyle = [
        { elementType: "geometry", stylers: [{ color: "#242f3e" }] },
        { elementType: "labels.text.stroke", stylers: [{ color: "#242f3e" }] },
        { elementType: "labels.text.fill", stylers: [{ color: "#746855" }] },
        { featureType: "administrative.locality", elementType: "labels.text.fill", stylers: [{ color: "#d59563" }] },
        { featureType: "poi", elementType: "labels.text.fill", stylers: [{ color: "#d59563" }] },
        { featureType: "poi.park", elementType: "geometry", stylers: [{ color: "#263c3f" }] },
        { featureType: "poi.park", elementType: "labels.text.fill", stylers: [{ color: "#6b9a76" }] },
        { featureType: "road", elementType: "geometry", stylers: [{ color: "#38414e" }] },
        { featureType: "road", elementType: "geometry.stroke", stylers: [{ color: "#212a37" }] },
        { featureType: "road", elementType: "labels.text.fill", stylers: [{ color: "#9ca5b3" }] },
        { featureType: "road.highway", elementType: "geometry", stylers: [{ color: "#746855" }] },
        { featureType: "road.highway", elementType: "geometry.stroke", stylers: [{ color: "#1f2835" }] },
        { featureType: "road.highway", elementType: "labels.text.fill", stylers: [{ color: "#f3d19c" }] },
        { featureType: "transit", elementType: "geometry", stylers: [{ color: "#2f3948" }] },
        { featureType: "transit.station", elementType: "labels.text.fill", stylers: [{ color: "#d59563" }] },
        { featureType: "water", elementType: "geometry", stylers: [{ color: "#17263c" }] },
        { featureType: "water", elementType: "labels.text.fill", stylers: [{ color: "#515c6d" }] },
        { featureType: "water", elementType: "labels.text.stroke", stylers: [{ color: "#17263c" }] }
    ];

    const dayStyle = [
        { "featureType": "landscape", "stylers": [{ "color": "#f0f7ff" }] },
        { "featureType": "water", "stylers": [{ "color": "#bde3f4" }] }
    ];

    const map = new Map(mapElement, {
        center: initialPos,
        zoom: 13,
        mapId: '4504f8b37365c3d0',
        // styles: isNight ? nightStyle : dayStyle, // REMOVED: Styles cannot be set when mapId is present
        disableDefaultUI: true
    });

    // Transit Layer
    const transitLayer = new google.maps.TransitLayer();
    transitLayer.setMap(map);

    // Directions Renderer
    const dirPanel = document.getElementById('directions-content');
    if (dirPanel) {
        directionsRenderer.setPanel(dirPanel);
        directionsRenderer.setMap(map);
    }

    // Utility: Create HTML Marker Content
    const createPin = (iconUrl) => {
        const pin = document.createElement('div');
        pin.innerHTML = `<img src="${iconUrl}" style="width: 40px; height: 40px; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));">`;
        return pin;
    };

    // Home Marker
    if (!isNaN(userLat) && !isNaN(userLng)) {
        new AdvancedMarkerElement({
            map: map,
            position: { lat: userLat, lng: userLng },
            title: "Ma Maison",
            content: createPin("https://maps.google.com/mapfiles/kml/pal2/icon10.png"),
            zIndex: 1000
        });
    }

    // Work Marker
    if (!isNaN(workLat) && !isNaN(workLng)) {
        new AdvancedMarkerElement({
            map: map,
            position: { lat: workLat, lng: workLng },
            title: "Mon Travail",
            content: createPin("https://maps.google.com/mapfiles/kml/pal3/icon21.png"),
            zIndex: 1000
        });
    }

    loadFriendMarkers(map, friendsData, AdvancedMarkerElement);
    loadTrainMarkers(map, AdvancedMarkerElement);
    loadAlerts(map, AdvancedMarkerElement);
    loadTrafficMarkers(map, disruptionsData, AdvancedMarkerElement);

    // Expose calculateRoute to window for buttons
    window.calculateRoute = (direction) => {
        calculateRouteLogic(direction, userLat, userLng, workLat, workLng, directionsService, directionsRenderer);
    };

    window.panToFavorite = (name) => {
        // Logic to find favorite would need DB pass-through or similar.
        window.showToast("Navigation vers " + name, 'success');
    };
}

function calculateRouteLogic(direction, userLat, userLng, workLat, workLng, service, renderer) {
    if (isNaN(userLat) || isNaN(workLat)) {
        window.showToast("Définit tes adresses Domicile et Travail d'abord !", 'error');
        return;
    }

    const panel = document.getElementById('directions-panel');
    panel.classList.remove('hidden');

    let start, end;
    if (direction === 'to_work') {
        start = { lat: userLat, lng: userLng };
        end = { lat: workLat, lng: workLng };
        panel.querySelector('h3').textContent = '🚆 Trajet Domicile ➔ Travail';
    } else {
        start = { lat: workLat, lng: workLng };
        end = { lat: userLat, lng: userLng };
        panel.querySelector('h3').textContent = '🏠 Trajet Travail ➔ Domicile';
    }

    const request = {
        origin: start,
        destination: end,
        travelMode: google.maps.TravelMode.TRANSIT
    };

    service.route(request, function (result, status) {
        if (status == 'OK') {
            renderer.setDirections(result);
        } else {
            window.showToast('Impossible de calculer le trajet', 'error');
            panel.classList.add('hidden');
        }
    });
}




// ALERTS LOGIC (Waze-style)
let alertMarkers = [];

async function loadAlerts(map, AdvancedMarkerElement) {
    if (!AdvancedMarkerElement) return;

    const fetchAndRender = async () => {
        try {
            const response = await fetch('/api/alerts', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!response.ok) {
                if (response.status === 401) console.warn("Unauthorized to fetch alerts");
                return;
            }
            const alerts = await response.json();

            // Clear old markers
            alertMarkers.forEach(m => m.map = null);
            alertMarkers = [];

            alerts.forEach(alert => {
                const markerContainer = document.createElement('div');
                markerContainer.className = 'animate-bounce'; // Simple bounce animation

                let icon = '📢';
                if (alert.type === 'police') icon = '👮‍♂️';
                if (alert.type === 'incident') icon = '🚧';
                if (alert.type === 'crowd') icon = '🌡️';
                if (alert.type === 'slowdown') icon = '🐌';

                markerContainer.innerHTML = `<div style="font-size: 24px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));">${icon}</div>`;

                const marker = new AdvancedMarkerElement({
                    map: map,
                    position: { lat: parseFloat(alert.latitude), lng: parseFloat(alert.longitude) },
                    content: markerContainer,
                    title: alert.type,
                    zIndex: 2000 // Top priority
                });

                alertMarkers.push(marker);
            });
        } catch (e) {
            console.error("Error loading alerts", e);
        }
    };

    // Initial load
    fetchAndRender();

    // Expose for immediate refresh after posting
    window.refreshAlerts = fetchAndRender;

    // Polling every 30s
    setInterval(fetchAndRender, 30000);
}

function loadFriendMarkers(map, friends, AdvancedMarkerElement) {
    // Initial Load
    renderFriendMarkers(map, friends, AdvancedMarkerElement);

    // Real-Time Polling (Every 5s)
    setInterval(async () => {
        try {
            const response = await fetch('/api/friends/locations', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!response.ok) return;

            const newLocations = await response.json();
            updateFriendMarkers(newLocations);
        } catch (error) {
            console.error("Polling error:", error);
        }
    }, 5000);
}

let friendMarkersMap = {}; // Store marker instances by ID

function renderFriendMarkers(map, friends, AdvancedMarkerElement) {
    friends.forEach(friend => {
        createOrUpdateMarker(map, friend, AdvancedMarkerElement);
    });
}

window.filterMap = (type) => {
    Object.values(friendMarkersMap).forEach(marker => {
        // Find friend data associated with this marker
        const friendData = friendsData.find(f => f.name === marker.title); // Note: title property access matches AdvancedMarkerElement
        if (!friendData) return;

        if (type === 'all') {
            marker.map = map;
        } else if (type === 'nearby') {
            const bounds = map.getBounds();
            // AdvancedMarkerElement uses .position (LatLng) directly or check logic
            if (bounds && bounds.contains({ lat: marker.position.lat, lng: marker.position.lng })) {
                marker.map = map;
            } else {
                marker.map = null;
            }
        } else if (type === 'moving') {
            if (friendData.line || friendData.destination) {
                marker.map = map;
            } else {
                marker.map = null;
            }
        }
    });
    window.showToast("Filtre appliqué : " + type.charAt(0).toUpperCase() + type.slice(1), 'info');
};

function updateFriendMarkers(newLocations) {
    newLocations.forEach(data => {
        if (friendMarkersMap[data.id]) {
            // Update existing marker position
            const newPos = { lat: parseFloat(data.lat), lng: parseFloat(data.lng) };
            friendMarkersMap[data.id].position = newPos;
        }
    });
}

function createOrUpdateMarker(map, friend, AdvancedMarkerElement) {
    if (friend.is_ghost) return;

    if (friendMarkersMap[friend.id]) {
        friendMarkersMap[friend.id].position = { lat: parseFloat(friend.lat), lng: parseFloat(friend.lng) };
        return;
    }

    const destText = friend.destination ? `En route vers <b>${friend.destination}</b>` : 'En vadrouille 🚶';
    const lineBadge = friend.line ? `<span style="background:#3B82F6; color:white; padding: 2px 6px; border-radius: 6px; font-size: 10px; font-weight: bold; margin-right: 5px;">${friend.line}</span>` : '';

    // Wagon Badge Logic
    let wagonLabel = '';
    if (friend.wagon === 'head') wagonLabel = 'Tête 🚄';
    else if (friend.wagon === 'middle') wagonLabel = 'Milieu 🚃';
    else if (friend.wagon === 'tail') wagonLabel = 'Queue 🚈';

    const wagonBadge = wagonLabel ? `<span style="background:#8B5CF6; color:white; padding: 2px 6px; border-radius: 6px; font-size: 10px; font-weight: bold; margin-right: 5px;">${wagonLabel}</span>` : '';

    // Battery Logic
    let batColor = '#22C55E';
    if (friend.battery_level < 20) batColor = '#EF4444';
    else if (friend.battery_level < 50) batColor = '#EAB308';

    const batteryBadge = `
        <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 12px; font-weight: bold; color: ${batColor}; background: ${batColor}20; padding: 4px 8px; border-radius: 99px;">
            <span style="font-size: 14px;">🔋</span> ${friend.battery_level}%
        </span>
    `;

    const contentString = `
        <div class="font-body" style="width: 260px; background: white; border-radius: 24px; padding: 0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); overflow: hidden;">
            <div style="height: 60px; background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%); position: relative;">
                    <img src="${friend.avatar}" style="width: 60px; height: 60px; border-radius: 50%; border: 4px solid white; position: absolute; bottom: -30px; left: 20px; object-fit: cover; background: white;">
                    <div style="position: absolute; top: 15px; right: 15px;">
                        ${batteryBadge}
                    </div>
            </div>
            <div style="padding: 35px 20px 20px 20px;">
                <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #1E293B;">${friend.name}</h3>
                <div style="margin-top: 5px; font-size: 13px; color: #64748B;">${lineBadge} ${wagonBadge} ${destText}</div>
                <button onclick="window.proposeTrajet('${friend.name}')" style="margin-top: 15px; width: 100%; background: #FeffF9; color: #334155; border: 2px solid #F1F5F9; padding: 10px; border-radius: 14px; font-weight: 700; cursor: pointer; transition: all 0.2s;">
                    👋 Faire le trajet ensemble
                </button>
                <button onclick="window.meetHalfway(${friend.lat}, ${friend.lng}, '${friend.name}')" style="margin-top: 8px; width: 100%; background: #F0F7FF; color: #3B82F6; border: 2px solid transparent; padding: 10px; border-radius: 14px; font-weight: 700; cursor: pointer; transition: all 0.2s;">
                    📍 On se rejoint à mi-chemin ?
                </button>
            </div>
        </div>
    `;

    // DOM Marker Content
    const markerContainer = document.createElement('div');
    markerContainer.className = 'group relative cursor-pointer transition-transform duration-300 hover:scale-110';

    // Avatar
    const img = document.createElement('img');
    img.src = friend.avatar;
    img.style.width = '55px';
    img.style.height = '55px';
    img.style.objectFit = 'cover';
    img.className = 'rounded-full border-[3px] border-white shadow-lg bg-white';

    markerContainer.appendChild(img);

    // Online Dot (Mock)
    const dot = document.createElement('div');
    dot.className = 'absolute bottom-1 right-1 w-3.5 h-3.5 bg-green-500 rounded-full border-2 border-white';
    markerContainer.appendChild(dot);


    const marker = new AdvancedMarkerElement({
        map: map,
        position: { lat: parseFloat(friend.lat), lng: parseFloat(friend.lng) },
        title: friend.name,
        content: markerContainer,
    });

    // Single InfoWindow Logic
    const infoWindow = new google.maps.InfoWindow({
        content: contentString,
        maxWidth: 300,
        headerDisabled: true // Should look cleaner
    });

    marker.addListener('gmp-click', () => {
        if (window.activeInfoWindow) {
            window.activeInfoWindow.close();
        }
        infoWindow.open(map, marker);
        window.activeInfoWindow = infoWindow;
    });

    // Store reference
    friendMarkersMap[friend.id] = marker;
}

// ... Simulation Code ...
const pathRerA = [{ lat: 48.8738, lng: 2.2950 }, { lat: 48.8482, lng: 2.3959 }];
const pathRerB = [{ lat: 48.8809, lng: 2.3553 }, { lat: 48.8338, lng: 2.3324 }];


// Simulation Paths (Approximate Polyline Coordinates for realistic movement)
const lines = {
    'RER A': {
        color: '#FF0000', // Red
        path: [
            { lat: 48.8919, lng: 2.2379 }, // La Défense
            { lat: 48.8738, lng: 2.2950 }, // Charles de Gaulle - Étoile
            { lat: 48.8616, lng: 2.3471 }, // Châtelet - Les Halles
            { lat: 48.8448, lng: 2.3735 }, // Gare de Lyon
            { lat: 48.8475, lng: 2.3962 }, // Nation
            { lat: 48.8443, lng: 2.4428 }  // Vincennes
        ]
    },
    'RER B': {
        color: '#3B82F6', // Blue
        path: [
            { lat: 48.8809, lng: 2.3553 }, // Gare du Nord
            { lat: 48.8616, lng: 2.3471 }, // Châtelet - Les Halles
            { lat: 48.8534, lng: 2.3444 }, // Saint-Michel
            { lat: 48.8338, lng: 2.3324 }, // Denfert-Rochereau
            { lat: 48.8180, lng: 2.3370 }  // Cité Universitaire
        ]
    },
    'M1': {
        color: '#FFCD00', // Yellow
        path: [
            { lat: 48.8738, lng: 2.2950 }, // Etoile
            { lat: 48.8655, lng: 2.3212 }, // Concorde
            { lat: 48.8596, lng: 2.3471 }, // Chatelet
            { lat: 48.8532, lng: 2.3691 }, // Bastille
            { lat: 48.8448, lng: 2.3735 }  // Gare de Lyon
        ]
    }
};

function loadTrainMarkers(map, AdvancedMarkerElement) {
    if (!AdvancedMarkerElement) return;

    Object.entries(lines).forEach(([name, data], index) => {
        // Create 2 trains per line (one appearing delayed)
        spawnTrain(map, AdvancedMarkerElement, name, data, 0);
        setTimeout(() => spawnTrain(map, AdvancedMarkerElement, name, data, 0, true), 5000 + (index * 2000));
    });
}

function spawnTrain(map, AdvancedMarkerElement, name, data, progress = 0, reverse = false) {
    // DOM Content for Train
    const trainDiv = document.createElement('div');
    trainDiv.className = 'flex items-center gap-1.5 px-2 py-1 bg-white/90 backdrop-blur shadow-md rounded-full border border-gray-200 transform hover:scale-110 transition-transform cursor-pointer';
    trainDiv.innerHTML = `
        <div style="width: 8px; height: 8px; border-radius: 50%; background-color: ${data.color}; box-shadow: 0 0 5px ${data.color};"></div>
        <span class="text-[10px] font-bold text-gray-700 font-sans tracking-tight">${name}</span>
    `;

    const marker = new AdvancedMarkerElement({
        map: map,
        position: data.path[0],
        content: trainDiv,
        title: `Train ${name}`,
        zIndex: 50 // Below user avatars
    });

    animateTrain(marker, data.path, reverse);
}

function animateTrain(marker, path, reverse) {
    let step = 0;
    const totalSteps = 3000; // 60 seconds per segment (More realistic speed)
    let segment = 0;

    // Adjust path direction
    const activePath = reverse ? [...path].reverse() : path;

    const interval = setInterval(() => {
        if (segment >= activePath.length - 1) {
            // Re-loop
            segment = 0;
            step = 0;
            // Optionally reverse again for "ping pong" or just loop
            return;
        }

        const start = activePath[segment];
        const end = activePath[segment + 1];

        // Linear Interpolation
        const lat = start.lat + (end.lat - start.lat) * (step / totalSteps);
        const lng = start.lng + (end.lng - start.lng) * (step / totalSteps);

        marker.position = { lat, lng };

        step++;
        if (step >= totalSteps) {
            step = 0;
            segment++;
        }
    }, 20); // 50fps
}


function loadTrafficMarkers(map, disruptions, AdvancedMarkerElement) {
    if (!AdvancedMarkerElement || !disruptions) return;

    disruptions.forEach(disruption => {
        // Create Marker
        const markerContainer = document.createElement('div');
        markerContainer.className = 'group relative cursor-pointer transform hover:scale-110 transition-transform';
        markerContainer.innerHTML = `
            <div class="bg-yellow-400 text-black rounded-full border-2 border-white shadow-lg w-10 h-10 flex items-center justify-center font-bold text-xl">
                ⚠️
            </div>
            <div class="absolute -bottom-1 -right-1 bg-red-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full border border-white">
                ${disruption.type.substring(0, 1)}
            </div>
        `;

        const marker = new AdvancedMarkerElement({
            map: map,
            position: { lat: parseFloat(disruption.lat), lng: parseFloat(disruption.lng) },
            title: disruption.header,
            content: markerContainer,
            zIndex: 1500
        });

        // Info Window
        const contentString = `
            <div class="p-4 bg-white rounded-xl shadow-lg max-w-sm font-body">
                <div class="flex items-center gap-3 mb-2">
                    <div class="bg-yellow-100 text-yellow-600 p-2 rounded-lg text-xl">⚠️</div>
                    <div>
                        <h4 class="font-bold text-gray-900 leading-tight">${disruption.header}</h4>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">${disruption.type}</span>
                    </div>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed">${disruption.description}</p>
            </div>
        `;

        const infoWindow = new google.maps.InfoWindow({
            content: contentString
        });

        marker.addListener('gmp-click', () => {
            if (window.activeInfoWindow) {
                window.activeInfoWindow.close();
            }
            infoWindow.open(map, marker);
            window.activeInfoWindow = infoWindow;
        });
    });
}

window.proposeTrajet = function (name) {
    window.showToast("Invitation envoyée à " + name + " ! 🚀", 'success');
}

// Meet Me Halfway Logic
const hubs = [
    { name: 'Châtelet - Les Halles', lat: 48.8616, lng: 2.3471 },
    { name: 'Gare du Nord', lat: 48.8809, lng: 2.3553 },
    { name: 'Gare de Lyon', lat: 48.8448, lng: 2.3735 },
    { name: 'Saint-Lazare', lat: 48.8768, lng: 2.3252 },
    { name: 'Montparnasse', lat: 48.8412, lng: 2.3205 },
    { name: 'La Défense', lat: 48.8919, lng: 2.2379 },
    { name: 'Nation', lat: 48.8475, lng: 2.3962 }
];

window.meetHalfway = function (friendLat, friendLng, friendName) {
    const mapEl = document.getElementById('map');
    const userLat = parseFloat(mapEl.dataset.userLat);
    const userLng = parseFloat(mapEl.dataset.userLng);

    if (isNaN(userLat) || isNaN(userLng)) {
        window.showToast("Définit ton adresse Domicile/Travail ou active la géoloc !", 'error');
        return;
    }

    // Midpoint
    const midLat = (userLat + friendLat) / 2;
    const midLng = (userLng + friendLng) / 2;

    // Find closest Hub
    let bestHub = null;
    let minDist = Infinity;

    hubs.forEach(hub => {
        const d = Math.sqrt(Math.pow(hub.lat - midLat, 2) + Math.pow(hub.lng - midLng, 2));
        if (d < minDist) {
            minDist = d;
            bestHub = hub;
        }
    });

    if (bestHub) {
        window.showToast(`📍 Point de rencontre : ${bestHub.name}`, 'match');
        // Ideally we would draw lines here, but basic Toast is good MVP
    }
};
