<?php

namespace App\Livewire\Post;

use Carbon\Carbon;
use App\Models\Gender;
use Livewire\Component;
use App\Models\Location;
use Illuminate\Support\Facades\Auth;

class ProfileCompletionForm extends Component
{
    public $genders;
    public $gender_id;

    public $phone;
    public $birth_date;
    public $bio;

    public $locations;
    public $location_id;

    public function mount()
    {
        $user = Auth::user();

        // Pastikan profile user dibuat jika belum ada
        if (!$user->profile) {
            $user->profile()->create([
                'gender_id' => Gender::first()?->id,
                'location_id' => Location::first()?->id,
                'birth_date' => now()->subYears(18),
                'phone' => '-',
                'bio' => '-',
            ]);
            $user->refresh();
        }

        // Ambil data untuk form
        $this->genders = Gender::all();
        $this->locations = Location::all();

        $profile = $user->profile;
        $this->gender_id = $profile->gender_id ?? Gender::first()?->id;
        $this->location_id = $profile->location_id ?? Location::first()?->id;
        $this->birth_date = optional($profile->birth_date)->format('Y-m-d') ?? now()->subYears(18)->format('Y-m-d');
        $this->phone = $profile->phone ?? '';
        $this->bio = $profile->bio ?? '';
    }

    public function submit()
    {
        $this->validate([
            'gender_id' => 'required|exists:genders,id',
            'location_id' => 'required|exists:locations,id',
            'birth_date' => [
                'required',
                'date',
                'before_or_equal:' . Carbon::now()->subYears(18)->format('Y-m-d'),
                'after_or_equal:' . Carbon::now()->subYears(30)->format('Y-m-d'),
            ],
            'phone' => 'required|string|min:10|max:15',
            'bio' => 'required|string|max:500',
        ]);

        $profile = Auth::user()->profile;
        $profile->gender_id = $this->gender_id;
        $profile->location_id = $this->location_id;
        $profile->birth_date = Carbon::parse($this->birth_date);
        $profile->phone = $this->phone;
        $profile->bio = $this->bio;
        $profile->save();

        session()->flash('success', 'Profil berhasil disimpan.');

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.post.profile-completion-form')
            ->layout('form.layouts.app');
    }
}
