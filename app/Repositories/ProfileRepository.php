<?php

namespace App\Repositories;

use App\Models\Profile;
use Illuminate\Support\Collection;

class ProfileRepository implements ProfileRepositoryInterface
{
    public function getProfile(int $userId): ?Profile
    {
        return Profile::with('user')->where('user_id', $userId)->first();
    }

    public function getAllGender(): Collection
    {
        return Profile::with('gender')->get();
    }

    public function getLocation(): Collection
    {
        return Profile::with('location')->get();
    }
}