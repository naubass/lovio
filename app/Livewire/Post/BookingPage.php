<?php

namespace App\Livewire\Post;

use Carbon\Carbon;
use App\Models\Pacar;
use App\Models\Pricing;
use Livewire\Component;
use App\Services\PacarService;
use Illuminate\Support\Facades\Auth;

class BookingPage extends Component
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

    public $isOnline = false;

    public function mount(Pacar $pacar, Pricing $pricing)
    {
        $this->user = Auth::user();
        $this->customer_id = $this->user->id; // <-- penting!

        $this->pacar = $pacar;
        $this->pacar_id = $pacar->id;

        $this->pricing = $pricing;
        $this->pricing_id = $pricing->id;

        $this->status = 'pending';

        $this->isOnline = strtolower($this->pricing->name) === 'online';

    }

    public function save()
    {
        $rules = [
            'pricing_id' => 'required|exists:pricings,id',
            'customer_id' => 'required|exists:users,id',
            'pacar_id' => 'required|exists:pacars,id',
            'started_at' => 'required|date',
            'duration_in_hours' => 'required|int|min:1|max:24',
        ];

        if (!$this->isOnline) {
            $rules = array_merge($rules, [
                'location_address' => 'required|string',
                'location_lat' => 'required',
                'location_lng' => 'required',
            ]);
        }

        $validated = $this->validate($rules);


        $endedAt = Carbon::parse($validated['started_at'])
        ->addHours((int) $validated['duration_in_hours'])
        ->format('Y-m-d H:i:s');

        return redirect()->route('dashboard.riview.booking', [
            'pricing_id' => $this->pricing_id,
            'customer_id' => $this->customer_id,
            'pacar_id' => $this->pacar_id,
            'started_at' => $this->started_at,
            'ended_at' => $endedAt,
            'status' => $this->status,
            'duration_in_hours' => $this->duration_in_hours,
            'location_address' => $this->location_address,
            'location_lat' => $this->location_lat,
            'location_lng' => $this->location_lng,
        ]);
    }

    public function render()
    {
        return view('livewire.post.booking-page')
            ->layout('post.layouts.app');
    }
}
