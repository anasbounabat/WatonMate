<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class UpdateHomeWorkForm extends Component
{
    public $home_lat;
    public $home_lng;
    public $work_lat;
    public $work_lng;
    public $home_address;
    public $work_address;

    public function mount()
    {
        $user = Auth::user();
        $this->home_lat = $user->home_lat;
        $this->home_lng = $user->home_lng;
        $this->work_lat = $user->work_lat;
        $this->work_lng = $user->work_lng;
        $this->home_address = $user->home_address;
        $this->work_address = $user->work_address;
    }

    public function updateHomeWork()
    {
        $user = Auth::user();

        $user->forceFill([
            'home_lat' => $this->home_lat,
            'home_lng' => $this->home_lng,
            'work_lat' => $this->work_lat,
            'work_lng' => $this->work_lng,
            'home_address' => $this->home_address,
            'work_address' => $this->work_address,
        ])->save();

        $this->dispatch('profile-updated', name: 'home-work-updated');
    }

    public function render()
    {
        return view('livewire.profile.update-home-work-form');
    }
}
