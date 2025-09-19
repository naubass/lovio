<?php

namespace App\Services;

use App\Models\Pricing;
use Illuminate\Support\Collection;
use App\Repositories\PricingRepositoryInterface;

class PricingService
{
    protected $pricingRepository;

    public function __construct(PricingRepositoryInterface $pricingRepository)
    {
        $this->pricingRepository = $pricingRepository;
    }

    public function findById(int $id): ?Pricing
    {
        return $this->pricingRepository->findById($id);
    }

    public function getAll(): Collection
    {
        return $this->pricingRepository->getAll();
    }
}