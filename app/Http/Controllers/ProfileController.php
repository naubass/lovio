<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use App\Services\ProfileService;

class ProfileController extends Controller
{
    protected $profileService;
    //
    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }

    public function show($userId)
    {
        $profiles = $this->profileService->getProfiles($userId);

        return view('profile.show', compact('profiles'));
    }

    public function getData(Request $request)
    {
        $validated = $request->validate([
            'gender_id' => 'required|exists:genders,id',
            'location_id' => 'required|exists:locations,id',
            'phone' => 'required',
        ]);

        return view('input.profile', $validated);
    }
}
