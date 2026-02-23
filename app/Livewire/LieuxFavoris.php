<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class LieuxFavoris extends Component
{
    public $address_home;
    public $lat_home;
    public $lng_home;

    public $work_address;
    public $work_lat;
    public $work_lng;

    public function mount()
    {
        $user = Auth::user();
        // dd($user); // Décommente ça pour voir qui est connecté si ça bug encore
        $this->address_home = $user->address_home;
        $this->lat_home = $user->lat_home;
        $this->lng_home = $user->lng_home;

        $this->work_address = $user->work_address;
        $this->work_lat = $user->work_lat;
        $this->work_lng = $user->work_lng;
    }

    public function save()
    {
        // Security: Validate inputs before saving
        $this->validate([
            'address_home' => 'nullable|string|max:255',
            'lat_home' => 'nullable|numeric|between:-90,90',
            'lng_home' => 'nullable|numeric|between:-180,180',
            'work_address' => 'nullable|string|max:255',
            'work_lat' => 'nullable|numeric|between:-90,90',
            'work_lng' => 'nullable|numeric|between:-180,180',
        ]);

        \Log::info('Tentative de sauvegarde pour : ' . $this->address_home . ' | Lat: ' . $this->lat_home . ' | Lng: ' . $this->lng_home);
        \Log::info('Tentative de sauvegarde travail pour : ' . $this->work_address . ' | Lat: ' . $this->work_lat . ' | Lng: ' . $this->work_lng);

        $user = Auth::user();
        $user->update([
            'address_home' => $this->address_home,
            'lat_home' => $this->lat_home,
            'lng_home' => $this->lng_home,
            'work_address' => $this->work_address,
            'work_lat' => $this->work_lat,
            'work_lng' => $this->work_lng,
        ]);

        session()->flash('message', '🏠 Lieux enregistrés avec succès !');
        $this->dispatch('saved'); // Pour prévenir le JS que c'est bon
    }

    public function render()
    {
        return view('livewire.lieux-favoris');
    }
}
