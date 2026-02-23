<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'latitude',
        'longitude',
        'avatar_path',
        'phone_number',
        'battery_level',
        'is_ghost',
        'current_destination',
        'current_line',
        'travel_started_at',
        'home_lat',
        'home_lng',
        'work_lat',
        'work_lng',
        'wagon_position',
        'home_address',
        'work_address',
        'address_home',
        'lat_home',
        'lng_home',
        'ghost_expires_at',
        'current_mood',
        'weekly_km',
        'trips_count',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function locations()
    {
        return $this->hasMany(UserLocation::class);
    }

    public function favorites()
    {
        return $this->hasMany(\App\Models\Favorite::class);
    }

    public function friends()
    {
        // On force la sélection des colonnes pivot sur la deuxième requête pour matcher la première
        // La première requête (user_id -> friend_id) ajoute automatiquement pivot_user_id et pivot_friend_id
        return $this->belongsToMany(User::class, 'friendships', 'user_id', 'friend_id')
                    ->wherePivot('status', 'accepted')
                    ->withPivot('status')
                    ->union(
                        $this->belongsToMany(User::class, 'friendships', 'friend_id', 'user_id')
                            ->wherePivot('status', 'accepted')
                            ->withPivot('status')
                            ->select('users.*') // Select user columns
                            ->selectRaw('friendships.friend_id as pivot_user_id, friendships.user_id as pivot_friend_id, friendships.status as pivot_status') // Explicitly add pivots to match first query
                    );
    }

    // Demandes reçues (Quelqu'un m'a ajouté)
    public function receivedFriendRequests()
    {
        return $this->belongsToMany(User::class, 'friendships', 'friend_id', 'user_id')
                    ->wherePivot('status', 'pending')
                    ->withPivot('status');
    }

    // Demandes envoyées (J'ai ajouté quelqu'un)
    public function sentFriendRequests()
    {
        return $this->belongsToMany(User::class, 'friendships', 'user_id', 'friend_id')
                    ->wherePivot('status', 'pending')
                    ->withPivot('status');
    }

    public function badges()
    {
        return $this->belongsToMany(Badge::class);
    }

    /**
     * Get the user's avatar URL.
     * Use this instead of manually constructing the UI-Avatars URL in views.
     */
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar_path) {
            // Check if it's already a full URL (ex: from Seeder)
            if (filter_var($this->avatar_path, FILTER_VALIDATE_URL)) {
                return $this->avatar_path;
            }
            // Otherwise assume storage path
            return asset('storage/' . $this->avatar_path);
        }

        // Fallback to UI Avatars
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=3B82F6&color=fff";
    }
}

