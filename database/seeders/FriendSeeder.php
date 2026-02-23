<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Badge;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FriendSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Get Main User (Connected User)
        $mainUser = User::first();

        if (!$mainUser) {
            $this->command->error("Aucun utilisateur trouvé. Créez d'abord un compte.");
            return;
        }

        $this->command->info("Ajout d'amis pour : " . $mainUser->name);

        // 2a. Create Badges
        $badges = [
            ['name' => 'Écolo 🌱', 'icon' => '🌱', 'description' => '100km en transports'],
            ['name' => 'Explorateur 🌍', 'icon' => '🌍', 'description' => 'A visité 5 lignes'],
            ['name' => 'Social 🤝', 'icon' => '🤝', 'description' => '10 trajets partagés'],
            ['name' => 'Noctambule 🌙', 'icon' => '🌙', 'description' => 'Rentre après minuit'],
            ['name' => 'Vétéran 🎖️', 'icon' => '🎖️', 'description' => 'Inscrit depuis 1 an'],
        ];

        foreach ($badges as $b) {
            Badge::firstOrCreate(['name' => $b['name']], $b);
        }

        $allBadges = Badge::all();

        // 2b. Mock Data for Friends (Realistic Paris Locations)
        $mockFriends = [
            ['name' => 'Sophie Martin', 'lat' => 48.8566, 'lng' => 2.3522, 'dest' => 'Châtelet', 'line' => 'RER A'], // Center
            ['name' => 'Thomas Lucas', 'lat' => 48.8897, 'lng' => 2.2418, 'dest' => 'La Défense', 'line' => 'RER A'], // La Défense
            ['name' => 'Emma Petit', 'lat' => 48.8443, 'lng' => 2.3744, 'dest' => 'Gare de Lyon', 'line' => 'RER A'], // Gare de Lyon
            ['name' => 'Lucas Bernard', 'lat' => 48.9333, 'lng' => 2.5000, 'dest' => 'Aulnay-sous-Bois', 'line' => 'RER B'], // Aulnay
            ['name' => 'Léa Dubois', 'lat' => 48.7262, 'lng' => 2.2678, 'dest' => 'Massy-Palaiseau', 'line' => 'RER B'], // Massy
            ['name' => 'Hugo Moreau', 'lat' => 48.8738, 'lng' => 2.2950, 'dest' => 'Arc de Triomphe', 'line' => 'Métro 1'], // Etoile
            ['name' => 'Chloé Garcia', 'lat' => 48.8283, 'lng' => 2.3683, 'dest' => 'Bibliothèque F. Mitterrand', 'line' => 'Métro 14'], // BNF
            ['name' => 'Nathan Roux', 'lat' => 48.8580, 'lng' => 2.2946, 'dest' => 'Tour Eiffel', 'line' => 'Walk'], // Eiffel
        ];

        foreach ($mockFriends as $friendData) {
            // Create Friend User
            $friend = User::create([
                'name' => $friendData['name'],
                'email' => Str::slug($friendData['name']) . '@example.com',
                'password' => Hash::make('password'),
                'latitude' => $friendData['lat'],
                'longitude' => $friendData['lng'],
                'current_destination' => $friendData['dest'],
                'current_line' => $friendData['line'],
                'avatar_path' => 'https://ui-avatars.com/api/?name=' . urlencode($friendData['name']) . '&background=random&color=fff',
                'is_ghost' => false,
                'battery_level' => rand(10, 100), // Random Battery Level
            ]);

            // Create Friendship (Bi-directional if needed, but mostly Main -> Friend is enough for display)
            // Assuming 'friendships' table with 'user_id', 'friend_id', 'status'
            
            // Check if friendship exists
            $exists = DB::table('friendships')
                ->where('user_id', $mainUser->id)
                ->where('friend_id', $friend->id)
                ->exists();

            if (!$exists) {
                // Main User -> Friend
                DB::table('friendships')->insert([
                    'user_id' => $mainUser->id,
                    'friend_id' => $friend->id,
                    'status' => 'accepted',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Friend -> Main User (Reciprocal)
                 DB::table('friendships')->insert([
                    'user_id' => $friend->id,
                    'friend_id' => $mainUser->id,
                    'status' => 'accepted',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            
            // Assign Random Badges
            if ($friend->badges()->count() == 0) {
                $friend->badges()->attach($allBadges->random(rand(1, 3)));
            }
        }

        $this->command->info(count($mockFriends) . " amis ajoutés avec succès ! 🚀");
    }
}
