<?php

namespace App\Livewire\Post;

use App\Models\Gender;
use App\Models\Location;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class EditProfilePage extends Component
{
    public $profile;
    public $phone;
    public $user;
    public $bio;

    public $gender;
    public $location;

    public function mount()
    {
        $this->user = Auth::user();

        $this->profile = Profile::with(['gender', 'location'])->where('user_id', $this->user->id)->first();
        $this->phone = $this->profile->phone ?? null;
        $this->bio = $this->profile->bio ?? null;
        $this->gender = $this->profile->gender_id ?? null;
        $this->location = $this->profile->location_id ?? null;
    }

    public function updateProfile()
    {
        $this->validate([
            'phone' => 'nullable|string|min:10|max:15',
            'bio' => 'nullable|string|max:500',
            'gender' => 'required|exists:genders,id',
            'location' => 'required|exists:locations,id',
        ]);

        $profile = Auth::user()->profile;
        // $this->gender = $profile->gender_id;
        // $this->location = $profile->location_id;

        $profile->update([
            'phone' => $this->phone,
            'bio' => $this->bio,
            'gender_id' => $this->gender,
            'location_id' => $this->location,
        ]);

        session()->flash('message', 'Profile updated successfully!');
    }

    public function render()
    {
        return view('livewire.post.edit-profile-page', [
            'genders' => Gender::all(),
            'locations' => Location::all(),
        ]);
    }
}
