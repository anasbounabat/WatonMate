<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ChatBox extends Component
{
    public $receiver;
    public $body = '';

    // Écoute l'événement JS pour ouvrir un chat spécifique
    protected $listeners = [
        'openChat' => 'loadChat',
        'startCollaboration' => 'startCollaboration'
    ];

    public function loadChat($userId)
    {
        $this->receiver = User::find($userId);
        $this->dispatch('scroll-bottom'); // Pour descendre en bas du chat
    }

    public function startCollaboration($userId, $text)
    {
        $this->loadChat($userId); // Ouvre la fenêtre
        $this->body = $text;      // Remplit le message
        $this->sendMessage();     // L'envoie directement
    }

    public function sendMessage()
    {
        // Security: Validate message body
        $this->validate([
            'body' => 'required|string|max:1000'
        ]);

        if (empty($this->body)) return;

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $this->receiver->id,
            'body' => $this->body,
        ]);

        $this->body = '';
        // Optionnel : Diffuser via Reverb ici pour le temps réel
    }

    public function render()
    {
        $messages = $this->receiver 
            ? Message::where(function($q) {
                $q->where('sender_id', Auth::id())->where('receiver_id', $this->receiver->id);
            })->orWhere(function($q) {
                $q->where('sender_id', $this->receiver->id)->where('receiver_id', Auth::id());
            })->orderBy('created_at', 'asc')->get()
            : [];

        return view('livewire.chat-box', compact('messages'));
    }
}
