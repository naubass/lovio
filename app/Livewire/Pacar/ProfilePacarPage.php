<?php

namespace App\Livewire\Pacar;

use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProfilePacarPage extends Component
{
    public $profile;

    public function mount() 
    {
        $this->profile = Profile::with(['gender', 'location'])
            ->where('user_id', Auth::id())
            ->first();
    }

    public function render()
    {
        return view('livewire.pacar.profile-pacar-page')
            ->layout('pacar.layouts.app');
    }
}
