<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SocialPage extends Component
{
    public $search = '';
    public $searchResults = [];

    public function updatedSearch()
    {
        if (strlen($this->search) < 2) {
            $this->searchResults = [];
            return;
        }

        $userId = Auth::id();
        
        $this->searchResults = User::where('name', 'like', '%' . $this->search . '%')
            ->where('id', '!=', $userId)
            ->whereDoesntHave('friends', function($q) use ($userId) {
                $q->where('user_id', $userId)->orWhere('friend_id', $userId);
            })
            // Exclude also pending requests sent
             ->whereDoesntHave('receivedFriendRequests', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            // Exclude pending requests received (already managed in another list)
             ->whereDoesntHave('sentFriendRequests', function($q) use ($userId) {
                $q->where('friend_id', $userId);
            })
            ->take(5)
            ->get();
    }

    public function sendRequest($friendId)
    {
        $exists = DB::table('friendships')
            ->where('user_id', Auth::id())
            ->where('friend_id', $friendId)
            ->exists();

        if (!$exists) {
            DB::table('friendships')->insert([
                'user_id' => Auth::id(),
                'friend_id' => $friendId,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            session()->flash('message', 'Demande envoyée !');
            $this->search = '';
            $this->searchResults = [];
        }
    }

    public function acceptRequest($senderId)
    {
        // Update the received request to accepted
        DB::table('friendships')
            ->where('user_id', $senderId)
            ->where('friend_id', Auth::id())
            ->where('status', 'pending')
            ->update(['status' => 'accepted', 'updated_at' => now()]);

        // Create the reverse relationship immediately
        DB::table('friendships')->insert([
            'user_id' => Auth::id(),
            'friend_id' => $senderId,
            'status' => 'accepted',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        session()->flash('message', 'Ami accepté !');
    }

    public function render()
    {
        $user = Auth::user();
        
        return view('livewire.social-page', [
            'receivedRequests' => $user->receivedFriendRequests()->get(),
            'friends' => $user->friends()->get()
        ]);
    }
}
