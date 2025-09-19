<?php

namespace App\Repositories;

use App\Models\Profile;
use Illuminate\Support\Collection;

interface ProfileRepositoryInterface
{
    public function getProfile(int $userId): ?Profile;

    public function getAllGender(): Collection;

    public function getLocation(): Collection;
}