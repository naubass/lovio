<?php

namespace App\Livewire\Post;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class CheckoutListPage extends Component
{
    public $user;

    public $pricing_id;
    public $pacar_id;
    public $status;
    public $started_at;
    public $ended_at;
    public $location;
    public $location_lat;
    public $location_lng;
    public $duration_in_hours;

    public $searchTerm = '';

    protected $updatesQueryString = ['searchTerm'];

    use WithPagination;

    public function applySearch()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->user = Auth::user();
    }

    public function setDataAndCheckout($id)
    {
        $booking = Booking::with('user', 'pacar', 'pricing')->findOrFail($id);

        session([
            'checkout_data' => [
                'pricing_id' => $booking->pricing_id,
                'pacar_id' => $booking->pacar_id,
                'status' => $booking->status,
                'started_at' => $booking->started_at,
                'ended_at' => $booking->ended_at,
                'location_address' => $booking->location_address,
                'location_lat' => $booking->location_lat,
                'location_lng' => $booking->location_lng,
                'duration_in_hours' => $booking->duration_in_hours,
            ]
        ]);

        return redirect()->route('dashboard.checkout');
    }


    public function render()
    {
        $user = Auth::user();
        $bookings = Booking::with('user', 'pacar', 'pricing')
            ->where('customer_id', $user->id)
            ->where('status', 'approve')
            ->when($this->searchTerm, function($query) {
                $query->whereHas('pacar', function($q) {
                    $q->where('name', 'like', '%' . $this->searchTerm . '%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.post.checkout-list-page', ['booking' => $bookings])
            ->layout('post.layouts.app');
    }
}
