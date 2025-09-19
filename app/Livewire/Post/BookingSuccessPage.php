<?php

namespace App\Livewire\Post;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class BookingSuccessPage extends Component
{
    public $booking;
    public $user;

    public function mount()
    {
        $bookingId = request()->query('booking_id');
        $this->booking = Booking::with(['pacar', 'pricing', 'user'])->findOrFail($bookingId);
    }

    public function render()
    {
        return view('livewire.post.booking-success-page')
            ->layout('post.layouts.app');
    }
}
