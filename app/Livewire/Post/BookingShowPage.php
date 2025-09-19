<?php

namespace App\Livewire\Post;

use App\Models\Booking;
use App\Models\Pacar;
use App\Models\Pricing;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class BookingShowPage extends Component
{
    public $user;
    public $booking;

    public $pacar_id;
    public $pricing_id;
    public $status;
    public $location;
    public $duration;
    public $started_at;
    public $ended_at;
    public $lat;
    public $lng;

    public $pacarHarga;
    public $pricingPrice;
    public $total_amount;

    public function mount($id)
    {
        $this->user = Auth::user();

        $this->booking = Booking::with('user', 'pacar', 'pricing')
            ->where('customer_id', $this->user->id)
            ->findOrFail($id);

        $booking = $this->booking;

        $this->pacar_id = $booking->pacar_id;
        $this->pricing_id = $booking->pricing_id;
        $this->status = $booking->status;
        $this->location = $booking->location_address;
        $this->duration = $booking->duration_in_hours;
        $this->started_at = $booking->started_at;
        $this->ended_at = $booking->ended_at;
        $this->lat = $booking->location_lat;
        $this->lng = $booking->location_lng;

        $this->pacarHarga = $booking->pacar->harga_per_jam;
        $this->pricingPrice = $booking->pricing->price;

        if ($this->pacarHarga && $this->duration) {
            $this->total_amount = $this->pricingPrice + ($this->pacarHarga * $this->duration);
        }
        
    }

    public function render()
    {
        return view('livewire.post.booking-show-page')
            ->layout('post.layouts.app');
    }
}
