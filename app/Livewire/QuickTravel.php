<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class QuickTravel extends Component
{
    public $destination = '';
    public $line = '';
    public $wagon_position = ''; // head, middle, tail
    public $showPanel = true;

    // Liste des lignes pour le menu déroulant
    public $lines = [
        'RER A', 'RER B', 'RER C', 'RER D', 'RER E',
        'Métro 1', 'Métro 4', 'Métro 14',
        'Ligne L', 'Ligne J', 'Ligne N'
    ];

    public function setTravel()
    {
        // Validation simple
        if (empty($this->line) || empty($this->destination)) {
            return;
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update([
            'current_destination' => $this->destination,
            'current_line' => $this->line,
            'wagon_position' => $this->wagon_position,
            'travel_started_at' => now(),
        ]);

        // On émet un événement pour que la carte Google Maps se mette à jour
        $this->dispatch('travel-updated', [
            'line' => $this->line,
            'destination' => $this->destination,
            'wagon_position' => $this->wagon_position
        ]);

        $this->showPanel = false; // On réduit le panneau après validation
    }

    public function toggleGhostMode()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update(['is_ghost' => !$user->is_ghost]);
        
        // On informe le JS pour qu'il retire notre marqueur de la carte locale si besoin
        $this->dispatch('ghost-mode-toggled', ['isGhost' => $user->is_ghost]);
    }

    public function render()
    {
        return view('livewire.quick-travel');
    }
}
