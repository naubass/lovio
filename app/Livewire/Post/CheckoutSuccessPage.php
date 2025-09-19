<?php

namespace App\Livewire\Post;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
 
class CheckoutSuccessPage extends Component
{
    public $booking;
    public $user;

    public $pacar;
    public $kode_booking;
    public $pricing;
    public $package;
    public $location;
    
    public function mount()
    {
        $this->user = Auth::user();
        $this->booking = Booking::with('pacar', 'user', 'pricing', 'transaction')
            ->where('customer_id', $this->user->id)
            ->latest()
            ->first(); // ambil satu booking terakhir
        
        $transaction = $this->booking->transaction;

        if ($this->booking) {
            $this->pacar = $this->booking->pacar->name ?? '-';
            $this->pricing = $this->booking->pricing->price ?? 0;
            $this->package = $this->booking->pricing->name ?? '-';
            $this->location = $this->booking->location_address ?? '-';
            $this->kode_booking = $transaction->kode_booking ?? '-';
        }
    }


    public function render()
    {
        return view('livewire.post.checkout-success-page')
            ->layout('post.layouts.app');
    }
}

