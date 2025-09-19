<?php

namespace App\Livewire\Post;

use App\Models\Profile;
use Livewire\Component;
use Illuminate\Http\Request;
use App\Services\ProfileService;
use Illuminate\Support\Facades\Auth;

class ProfilePage extends Component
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
        return view('livewire.post.profile-page')
            ->layout('post.layouts.app');
    }
}
