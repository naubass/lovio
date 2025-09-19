<?php

namespace App\Livewire\Post;

use Carbon\Carbon;
use App\Models\Pacar;
use App\Models\Pricing;
use Livewire\Component;
use App\Models\ChatSession;
use Illuminate\Support\Facades\Auth;

class BookingRiviewPage extends Component
{
    public $pricing;
    public $pacar;
    public $booking;
    public $user;

    public $pricing_id;
    public $customer_id;
    public $pacar_id;
    public $started_at;
    public $ended_at;
    public $status;
    public $duration_in_hours;
    public $location_address;
    public $location_lat;
    public $location_lng;

    public $total_amount;
    
    public function mount()
    {
        // Request dari halaman form booking
        $this->pricing_id = request()->query('pricing_id');
        $this->customer_id = request()->query('customer_id');
        $this->pacar_id = request()->query('pacar_id');
        $this->started_at = request()->query('started_at');
        $this->ended_at =request()->query('ended_at');
        $this->status = request()->query('status');
        $this->duration_in_hours = request()->query('duration_in_hours');
        $this->location_address = request()->query('location_address');
        $this->location_lat = request()->query('location_lat');
        $this->location_lng = request()->query('location_lng');

        // Menampilkan nama pacar dan nama pricing di blade
        $this->pricing = Pricing::find($this->pricing_id);
        $this->pacar = Pacar::find($this->pacar_id);
        $this->user = Auth::user();

        // Hitung total_amount
        if ($this->pricing && $this->duration_in_hours) {
            $this->total_amount = $this->pricing->price + ($this->pacar->harga_per_jam * (int)$this->duration_in_hours);
        }
    }

    public function confirmBooking()
    {
        $rules = [
            'pricing_id' => 'required|exists:pricings,id',
            'customer_id' => 'required|exists:users,id',
            'pacar_id' => 'required|exists:pacars,id',
            'started_at' => 'required|date',
            'ended_at' => 'required|date',
            'status' => 'required|string',
            'duration_in_hours' => 'required|int|min:1|max:24',
        ];

        if (strtolower($this->pricing->name) !== 'online') {
            $rules = array_merge($rules, [
                'location_address' => 'required|string',
                'location_lat' => 'required',
                'location_lng' => 'required',
            ]);
        }
 
        $validated = $this->validate($rules);

        $validated['ended_at'] = Carbon::parse($validated['started_at'])->addHours((int)$validated['duration_in_hours'])->format('Y-m-d H:i:s');

        $user = Auth::user();

        $booking = $user->bookings()->create([
            'pricing_id' => $this->pricing_id,
            'customer_id' => $this->customer_id,
            'pacar_id' => $this->pacar_id,
            'started_at' => $this->started_at,
            'ended_at' => $this->ended_at,
            'status' => $this->status,
            'duration_in_hours' => $this->duration_in_hours,
            'location_address' => $this->location_address,
            'location_lat' => $this->location_lat,
            'location_lng' => $this->location_lng,
        ]);

        // BUAT CHAT SESSION DI SINI
        if (strtolower($this->pricing->name) === 'online') {
            ChatSession::firstOrCreate(
                ['booking_id' => $booking->id],
                [
                    'customer_id' => $booking->customer_id,
                    'pacar_id' => $booking->pacar_id,
                ]
            );
        }

        session()->flash('success', 'Data booking berhasil di submit');
        return redirect()->route('dashboard.booking.success', ['booking_id' => $booking->id]);
    }

    public function render()
    {
        return view('livewire.post.booking-riview-page')
            ->layout('post.layouts.app');
    }
}
