<?php

namespace App\Repositories;

use App\Models\Booking;
use Illuminate\Support\Collection;

class BookingRepository implements BookingRepositoryInterface
{
    public function getAll(): Collection
    {
        return Booking::all();
    }

    public function find(int $id): ?Booking
    {
        return Booking::find($id);
    }

    public function findWithRelations(int $id): ?Booking
    {
        return Booking::with(['pacar', 'pricing', 'user'])->find($id);
    }

    public function findByUser(int $userId): Collection
    {
        return Booking::where('user_id', $userId)->get();
    }

    public function filterByDateRange(string $startDate, string $endDate): Collection
    {
        return Booking::whereBetween('started_at', [$startDate, $endDate])->get();
    }

    public function filterByStatus(string $status): Collection
    {
        return Booking::where('status', $status)->get();
    }

    public function filterByPacar(int $pacarId): Collection
    {
        return Booking::where('pacar_id', $pacarId)->get();
    }

    public function filterByPricing(int $pricingId): Collection
    {
        return Booking::where('pricing_id', $pricingId)->get();
    }

    public function create(array $data): Booking
    {
        return Booking::create($data);
    }

    public function update(Booking $booking, array $data): Booking
    {
        $booking->update($data);
        return $booking;
    }

    public function delete(Booking $booking): bool
    {
        return $booking->delete();
    }
}
