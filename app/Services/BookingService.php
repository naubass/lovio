<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Pacar;
use App\Models\Pricing;
use Illuminate\Support\Collection;
use App\Repositories\BookingRepositoryInterface;
use App\Repositories\PricingRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingService
{
    protected BookingRepositoryInterface $bookingRepository;
    protected PricingRepositoryInterface $pricingRepository;

    public function __construct(
        BookingRepositoryInterface $bookingRepository,
        PricingRepositoryInterface $pricingRepository
    ) {
        $this->bookingRepository = $bookingRepository;
        $this->pricingRepository = $pricingRepository;
    }

    public function getAllBookings(): Collection
    {
        return $this->bookingRepository->getAll();
    }

    public function getBookingById(int $id): ?Booking
    {
        return $this->bookingRepository->find($id);
    }

    public function getBookingWithRelations(int $id): ?Booking
    {
        return $this->bookingRepository->findWithRelations($id);
    }

    public function getBookingsByUser(int $userId): Collection
    {
        return $this->bookingRepository->findByUser($userId);
    }

    public function filterBookingsByDateRange(string $startDate, string $endDate): Collection
    {
        return $this->bookingRepository->filterByDateRange($startDate, $endDate);
    }

    public function filterBookingsByStatus(string $status): Collection
    {
        return $this->bookingRepository->filterByStatus($status);
    }

    public function filterBookingsByPacar(int $pacarId): Collection
    {
        return $this->bookingRepository->filterByPacar($pacarId);
    }

    public function filterBookingsByPricing(int $pricingId): Collection
    {
        return $this->bookingRepository->filterByPricing($pricingId);
    }

    public function createBooking(array $data): Booking
    {
        if (isset($data['started_at']) && isset($data['duration_in_hours'])) {
            $data['ended_at'] = Carbon::parse($data['started_at'])->addHours((int) $data['duration_in_hours']);
        }

        return $this->bookingRepository->create($data);
    }

    public function updateBooking(Booking $booking, array $data): Booking
    {
        if (isset($data['started_at']) && isset($data['duration_in_hours'])) {
            $data['ended_at'] = Carbon::parse($data['started_at'])->addHours((int) $data['duration_in_hours']);
        }

        return $this->bookingRepository->update($booking, $data);
    }

    public function deleteBooking(Booking $booking): bool
    {
        return $this->bookingRepository->delete($booking);
    }

    public function prepareCheckout(array $data): Booking
    {
        $user = Auth::user();

        if (! $user) {
            throw new \Exception("User not authenticated.");
        }

        $pricing = $this->pricingRepository->findById('pricing_id');
        $pacar = Pacar::findOrFail($data['pacar_id']);
        $duration = Booking::find($data['duration_in_hours']);
        $startedAt = Carbon::now();
        $endedAt = $startedAt->copy()->addMinutes($duration);

        $trxData = [
            'customer_id'        => $user->id,
            'pacar_id'           => $pacar->id,
            'pricing_id'         => $pricing->id,
            'started_at'         => $startedAt,
            'ended_at'           => $endedAt,
            'duration_in_hours'  => $pricing->duration / 60,
            'status'             => 'pending',
        ];

        return $this->bookingRepository->create($trxData);
    }
}
