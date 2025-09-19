<?php

namespace App\Livewire\Pacar;

use Livewire\Component;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;

class SchedulePacarShowPage extends Component
{
    public $user;
    public $pacar;
    public $schedule;
    public $pricing;

    public $booking;
    public $transaction_id;
    public $kode_booking;
    public $started_at;
    public $ended_at;
    public $status;
    public $notes;
    public $location;
    public $lat;
    public $lng;

    public $isOnline;
    public $chatSession;

    public function mount($id)
    {
        $this->user = Auth::user();

        $this->pacar = $this->user->pacar;

        $this->schedule = Schedule::with('transaction')
            ->whereHas('transaction.booking', function($query) {
                $query->where('pacar_id', $this->user->pacar->id);
            })
            ->findOrFail($id);

        $pacar = $this->user;
        $booking = $this->schedule->transaction->booking;
        $pricing = $booking->pricing;
        $chatSession = $this->schedule->transaction->booking->chatSession;
        
        $this->chatSession = $chatSession;
        $this->pricing = $pricing;
        $this->booking = $booking;
        $this->transaction_id = $this->schedule->transaction_id;
        $this->kode_booking = $this->schedule->transaction->kode_booking;
        $this->started_at = $booking->started_at;
        $this->ended_at = $booking->ended_at;
        $this->status = $this->schedule->status;
        $this->notes = $this->schedule->notes;
        $this->pacar = $pacar->name;
        $this->location = $booking->location_address;
        $this->lat = $booking->location_lat;
        $this->lng = $booking->location_lng;

        // menampilkan data berbeda pada paket online
        $this->isOnline = strtolower($this->pricing->name) === 'online';
    }

    public function render()
    {
        return view('livewire.pacar.schedule-pacar-show-page')
            ->layout('pacar.layouts.app');
    }
}
