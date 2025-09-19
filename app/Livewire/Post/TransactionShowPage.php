<?php

namespace App\Livewire\Post;

use App\Models\Pacar;
use App\Models\Pricing;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TransactionShowPage extends Component
{
    public $user;
    public $transaction;
    public $booking;

    public $transaction_id;
    public $kodeBooking;
    public $booking_id;
    public $payment_type;
    public $total_amount;
    public $is_paid;
    public $proof;
    public $paid_at;

    public $pacar;
    public $pacar_id;
    public $pricing;

    public function mount($id)
    {
        $this->user = Auth::user();

        $this->transaction = Transaction::with('booking.user', 'booking.pricing', 'booking.pacar.user')
            ->whereHas('booking', function($query){
                $query->where('customer_id', $this->user->id);
            })
            ->findOrFail($id);

        $transaction = $this->transaction;

        $this->booking_id = $transaction->booking_id;
        $this->kodeBooking = $transaction->kodeBooking;
        $this->payment_type = $transaction->payment_type;
        $this->total_amount = $transaction->total_amount;
        $this->is_paid = $transaction->is_paid;
        $this->proof = $transaction->proof;
        $this->paid_at = $transaction->paid_at;

        $this->pacar = $this->transaction->booking->pacar;
        $this->pricing = $this->transaction->booking->pricing;
    }

    public function render()
    {
        return view('livewire.post.transaction-show-page')
            ->layout('post.layouts.app');
    }
}
