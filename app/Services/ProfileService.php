<?php

namespace App\Services;

use App\Repositories\ProfileRepositoryInterface;

class ProfileService
{
    protected $profileRepository;

    public function __construct(ProfileRepositoryInterface $profileRepository)
    {
        $this->profileRepository = $profileRepository;
    }

    public function getProfiles(int $userId)
    {
       return $this->profileRepository->getProfile($userId);
    }

    public function getAllGenders()
    {
        return $this->profileRepository->getAllGender();
    }
}