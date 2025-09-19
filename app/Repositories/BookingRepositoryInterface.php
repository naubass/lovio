<?php

namespace App\Repositories;

use App\Models\Booking;
use Illuminate\Support\Collection;

interface BookingRepositoryInterface
{
    public function getAll(): Collection;
    public function find(int $id): ?Booking;
    public function findWithRelations(int $id): ?Booking;
    public function findByUser(int $userId): Collection;

    public function filterByDateRange(string $startDate, string $endDate): Collection;
    public function filterByStatus(string $status): Collection;
    public function filterByPacar(int $pacarId): Collection;
    public function filterByPricing(int $pricingId): Collection;

    public function create(array $data): Booking;
    public function update(Booking $booking, array $data): Booking;
    public function delete(Booking $booking): bool;
}
