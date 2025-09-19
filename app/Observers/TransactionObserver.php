<?php

namespace App\Observers;

use App\Helpers\TransactionHelper;
use App\Models\Schedule;
use App\Models\Transaction;

class TransactionObserver
{
    public function creating($transaction) 
    {
        $transaction->kode_booking = TransactionHelper::generateUniqueTrxId();
    }
    /**
     * Handle the Transaction "created" event.
     */
    public function created(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "updated" event.
     */
    public function updated(Transaction $transaction)
    {
        // Gunakan isDirty agar mendeteksi perubahan dari Filament juga
        if ($transaction->is_paid && $transaction->isDirty('is_paid')) {
            $booking = $transaction->booking;
            if (!$booking) return;

            if ($transaction->is_paid && $transaction->booking && $transaction->booking->status !== 'completed') {
                $transaction->booking->status = 'completed';
                $transaction->booking->save();
            }

            if (!Schedule::where('transaction_id', $transaction->id)->exists()) {
                Schedule::create([
                    'transaction_id' => $transaction->id,
                    'status' => 'upcoming',
                    'started_at' => $booking->started_at,
                    'ended_at' => $booking->ended_at,
                    'notes' => '-',
                ]);
            }
        }
    }

    /**
     * Handle the Transaction "deleted" event.
     */
    public function deleted(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "restored" event.
     */
    public function restored(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "force deleted" event.
     */
    public function forceDeleted(Transaction $transaction): void
    {
        //
    }
}
