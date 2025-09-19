<?php

namespace App\Livewire\Pacar;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class BookingPacarShowPage extends Component
{
    public $user;
    public $pacar;
    public $booking;
    public $pricing;
    public $started_at;
    public $ended_at;
    public $location;
    public $status;
    public $duration;
    public $lat;
    public $lng;

    public $bookingId;
    public $pacar_id;

    public $total_harga;

    public function mount($id)
    {
        $this->user = Auth::user();

        if (!$this->user->hasRole('pacar')) {
            abort(403, 'Unauthorized');
        }

        $pacar = $this->user->pacar;

        $this->pacar = $pacar;

        $this->booking = Booking::with(['pacar', 'user', 'pricing', 'transaction'])
            ->where('pacar_id', $this->user->pacar->id)
            ->findOrFail($id);

        $booking = $this->booking;

        $this->pacar_id = $booking->pacar_id;
        $this->pricing = $booking->pricing_id;
        $this->duration = $booking->duration_in_hours;
        $this->location = $booking->location_address;
        $this->status = $booking->status;
        $this->started_at = $booking->started_at;
        $this->ended_at = $booking->ended_at;
        $this->lat = $booking->location_lat;
        $this->lng = $booking->location_lng;

        $this->total_harga = $booking->pacar->harga_per_jam + ($booking->pricing->price * $this->duration);

    }

    public function render()
    {
        return view('livewire.pacar.booking-pacar-show-page')
            ->layout('pacar.layouts.app');
    }
}
