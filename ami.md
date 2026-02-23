# Prompt: Fonctionnalité Sociale & Chat Géolocalisé pour WagonMate

**Objectif** : Implémenter un système permettant aux utilisateurs (amis) de se voir sur la carte en temps réel et de discuter via une interface de chat superposée.

---

## 1. Description du Besoin

Dans l'application WagonMate, la page **SnapMap** affiche actuellement les trains. Nous voulons enrichir cette carte pour afficher également :
*   📍 **Les Amis** : Afficher l'avatar des amis connectés à leur position géographique actuelle.
*   💬 **Le Chat** : Un système de messagerie instantanée (pop-up ou drawer) pour discuter avec un ami sélectionné sur la carte.

## 2. Structure de Données (Backend)

### Table `users` (Existante)
*   Doit inclure un champ `avatar_url` (ou utiliser Gravatar).

### Table `messages` (Existante)
*   `sender_id` (FK User)
*   `receiver_id` (FK User)
*   `body` (Text)
*   `is_read` (Boolean)
*   `created_at`

### Table `friendships` (À créer)
Pour gérer les relations amis :
```php
Schema::create('friendships', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('friend_id')->constrained('users')->cascadeOnDelete();
    $table->string('status')->default('pending'); // pending, accepted, blocked
    $table->timestamps();
});
```

## 3. Intégration dans SnapMap (Frontend)

Il faut modifier `snapmap.blade.php` pour ajouter une couche "Amis" en plus de la couche "Trains".

### Code pour les Marqueurs Amis (Google Maps AdvancedMarkerElement)

Voici la logique à ajouter dans le script JS de la carte :

```javascript
/* Données Mockées pour les Amis (En attendant l'API) */
const mockFriends = [
    { id: 1, name: "Julie", lat: 48.8606, lng: 2.3376, avatar: "https://i.pravatar.cc/150?u=a042581f4e29026704d" },
    { id: 2, name: "Thomas", lat: 48.8530, lng: 2.3499, avatar: "https://i.pravatar.cc/150?u=a042581f4e29026024d" }
];

/* Fonction pour charger les amis sur la carte */
function loadFriendMarkers(AdvancedMarkerElement) {
    mockFriends.forEach(friend => {
        // 1. Création de l'élément DOM pour l'avatar (Rond, avec image)
        const avatarPin = document.createElement('div');
        avatarPin.className = 'friend-marker';
        avatarPin.style.backgroundImage = `url(${friend.avatar})`;
        avatarPin.style.width = '40px';
        avatarPin.style.height = '40px';
        avatarPin.style.backgroundSize = 'cover';
        avatarPin.style.borderRadius = '50%';
        avatarPin.style.border = '3px solid #6366f1'; // Bordure Indigo
        avatarPin.style.boxShadow = '0 4px 6px rgba(0,0,0,0.3)';
        avatarPin.style.cursor = 'pointer';

        // 2. Création du marqueur sur la carte
        const marker = new AdvancedMarkerElement({
            map: map,
            position: { lat: friend.lat, lng: friend.lng },
            content: avatarPin,
            title: friend.name,
        });

        // 3. Interaction : Ouvrir le chat au clic
        marker.element.addEventListener('click', () => {
            openChatWith(friend);
        });
    });
}

function openChatWith(friend) {
    console.log("Ouverture du chat avec " + friend.name);
    // Ici, afficher la div du chat (Livewire component ou JS pur)
    document.getElementById('chat-window').classList.remove('hidden');
    document.getElementById('chat-title').innerText = friend.name;
}
```

## 4. Interface du Chat (Overlay)

Ajouter cette structure HTML dans `snapmap.blade.php` (par-dessus la carte) :

```html
<!-- Fenêtre de Chat Flottante (simulée) -->
<div id="chat-window" class="hidden absolute bottom-24 right-8 w-80 bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col z-50">
    <!-- Header -->
    <div class="bg-indigo-600 p-4 text-white flex justify-between items-center">
        <h3 id="chat-title" class="font-bold text-lg">Ami</h3>
        <button onclick="document.getElementById('chat-window').classList.add('hidden')" class="text-white hover:text-gray-200">✕</button>
    </div>
    
    <!-- Messages Area -->
    <div class="flex-1 p-4 bg-gray-50 h-64 overflow-y-auto">
        <div class="flex justify-end mb-2">
            <div class="bg-indigo-500 text-white rounded-lg py-2 px-4 max-w-xs">Salut ! T'es où ?</div>
        </div>
        <div class="flex justify-start mb-2">
            <div class="bg-gray-300 text-gray-800 rounded-lg py-2 px-4 max-w-xs">J'arrive à Châtelet dans 5 min !</div>
        </div>
    </div>

    <!-- Input Area -->
    <div class="p-3 border-t bg-white flex">
        <input type="text" placeholder="Écrire un message..." class="flex-1 border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:border-indigo-500">
        <button class="ml-2 bg-indigo-600 text-white rounded-full p-2 w-10 h-10 flex items-center justify-center">➤</button>
    </div>
</div>
```

## 5. Prochaines Étapes Techniques (Réel)

1.  **Backend** : Créer le modèle `Friendship` et les relations Eloquent.
2.  **Livewire** : Créer un composant `ChatBox` pour gérer l'envoi de messages sans recharger la page.
3.  **Broadcasting (Reverb/Pusher)** :
    *   Écouter le channel `presence-chat` pour mettre à jour la position des amis en temps réel sur la carte.
    *   Écouter le channel `private-messages.{id}` pour recevoir les messages instantanément.
