<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Transaction;
use App\Repositories\BookingRepositoryInterface;
use App\Repositories\PricingRepositoryInterface;
use App\Repositories\TransactionRepositoryInterface;

class TransactionService
{
    protected $transactionRepository;
    protected $bookingRepository;
    protected $pricingRepository;

    public function __construct(
        TransactionRepositoryInterface $transactionRepository) 
    { 
        $this->transactionRepository = $transactionRepository;
    }

    
    public function createAndPrepareChekout(array $data): Transaction
    {
        $booking = Booking::with('pacar')->find($data['booking_id']);

        if (! $booking) {
            throw new \Exception("Booking not found.");
        }

        $pacar = $booking->pacar;

        if (! $pacar) {
            throw new \Exception("Pacar not found for the booking.");
        }

        $totalAmount = $pacar->harga_per_jam * $booking->duration_in_hours;

        $transactionData = [
            'kode_booking'  => $data['kode_booking'] ?? 'TRX-' . now()->format('YmdHis'),
            'booking_id'    => $booking->id,
            'payment_type'  => $data['payment_type'] ?? 'manual',
            'is_paid'       => false,
            'total_amount'  => $totalAmount,
            'proof'         => $data['proof'] ?? null,
            'paid_at'       => null,
        ];

        return $this->transactionRepository->create($transactionData);

    }
}