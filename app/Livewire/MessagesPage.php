<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class MessagesPage extends Component
{
    public $selectedFriendId = null;
    public $body = '';

    public function mount()
    {
        $friendId = request()->query('friend');
        
        if ($friendId) {
            $this->selectFriend($friendId);
            return;
        }

        $firstFriend = Auth::user()->friends()->first();
        if ($firstFriend) {
            $this->selectFriend($firstFriend->id);
        }
    }

    public function selectFriend($friendId)
    {
        $this->selectedFriendId = $friendId;
    }

    public function sendMessage()
    {
        if (empty($this->body) || !$this->selectedFriendId) return;

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $this->selectedFriendId,
            'body' => $this->body,
        ]);

        $this->body = '';
    }



    public function render()
    {
        $userId = Auth::id();

        // 1. Get friends purely as a User collection (solving UNION SQL error)
        // The friends() relationship uses UNION which breaks when we try to addSelect() 
        // on the result because column counts don't match.
        // Easiest fix: Get all friends -> Attach last_message_at -> Sort by Collection.
        
        $friends = Auth::user()->friends()->get();

        // 2. Attach last_message_at manually
        $friends->transform(function ($friend) use ($userId) {
            $friend->last_message_at = Message::where(function($q) use ($userId, $friend) {
                $q->where('sender_id', $userId)->where('receiver_id', $friend->id);
            })->orWhere(function($q) use ($userId, $friend) {
                $q->where('sender_id', $friend->id)->where('receiver_id', $userId);
            })->max('created_at'); // Get just the timestamp

            return $friend;
        });

        // 3. Sort by Recency (Recent first)
        $friends = $friends->sortByDesc('last_message_at')->values();

        
        $messages = [];
        $currentFriend = null;

        if ($this->selectedFriendId) {
            $currentFriend = User::find($this->selectedFriendId);
            $messages = Message::where(function($q) {
                $q->where('sender_id', Auth::id())->where('receiver_id', $this->selectedFriendId);
            })->orWhere(function($q) {
                $q->where('sender_id', $this->selectedFriendId)->where('receiver_id', Auth::id());
            })->orderBy('created_at', 'asc')->get();
        }

        return view('livewire.messages-page', [
            'friends' => $friends,
            'messages' => $messages,
            'currentFriend' => $currentFriend
        ]);
    }
}
