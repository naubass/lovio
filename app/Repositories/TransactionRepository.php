<?php

namespace App\Repositories;

use App\Models\Transaction;
use App\Repositories\TransactionRepositoryInterface;
use Illuminate\Support\Collection;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function findByBookingId(string $bookingId): ?Transaction
    {
        return Transaction::where('kode_booking', $bookingId)->first();
    }

    public function create(array $data): Transaction
    {
        return Transaction::create($data);
    }

    public function getUserTransactions(int $userId): Collection
    {
        return Transaction::with('booking')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
