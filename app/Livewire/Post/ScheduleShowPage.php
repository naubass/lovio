<?php

namespace App\Livewire\Post;

use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ScheduleShowPage extends Component
{
    public $user;
    public $pacar;
    public $schedule;
    public $booking;
    public $pricing;

    public $transaction_id;
    public $started_at;
    public $ended_at;
    public $status;
    public $notes;
    public $location;
    public $lat;
    public $lng;
    public $kode_booking;

    public $isOnline;
    public $chatSession;

    public function mount($id)
    {
        $this->user = Auth::user();

        $schedule = Schedule::with('transaction')
            ->whereHas('transaction.booking', function($query) {
                $query->where('customer_id', $this->user->id);
            })
            ->findOrFail($id);
 
        $booking = $schedule->transaction->booking;
        $transaction = $schedule->transaction;
        $pricing = $booking->pricing;
        $chatSession = $schedule->transaction->booking->chatSession;
        
        $this->chatSession = $chatSession;
        $this->pricing = $pricing;
        $this->booking = $booking;
        $this->schedule = $schedule;
        $this->pacar = $booking->pacar;
        $this->transaction_id = $schedule->transaction_id;
        $this->kode_booking = $transaction->kode_booking;
        $this->started_at = $booking->started_at;
        $this->ended_at = $booking->ended_at;
        $this->status = $schedule->status;
        $this->notes = $schedule->notes;
        $this->lat = $booking->location_lat;
        $this->lng = $booking->location_lng;
        $this->location = $booking->location_address;

        // menampilkan perbedaan data yg memilih paket onlne;
        $this->isOnline = strtolower($this->pricing->name) === 'online';
    }

    public function cancelledStatus($id, $status)
    {
        $user = Auth::user();
        $schedule = Schedule::with('transaction')
            ->findOrFail($id);

        $booking = $schedule->transaction->booking;

        if ($user->hasRole('customer') && $booking->customer_id == $user->id) {
            
            if(!in_array($status, ['upcoming', 'in_proggress', 'completed', 'cancelled'])) {
                session()->flash('error', 'Status tidak valid.');
            }

            if ($schedule && $schedule->status == 'upcoming') {
                $schedule->status = $status;
                $schedule->save();

                session()->flash('success', 'Status berhasil di cancelled');

                return redirect()->route('dashboard.schedule');
            } else {    

                session()->flash('error', 'Status gagal di cancelled');

                return redirect()->route('dashboard.schedule');
            }
        }
        abort(403, 'Unauthorized action');
    }

    public function createNotes()
    {
        $this->user = Auth::user();

        $this->validate([
            'notes' => 'required|string|max:255',
        ]);

        $this->schedule = Schedule::create([
            'notes' => $this->notes,
        ]);

        return redirect()->route('dashboard.show.date');
    }

    public function updateNotes()
    {
        $this->validate([
            'notes' => 'required|string|max:255',
        ]);

        $schedule = Schedule::with('transaction')
            ->whereHas('transaction.booking', function ($query) {
                $query->where('customer_id', $this->user->id);
            })
            ->findOrFail($this->schedule->id);

        $schedule->notes = $this->notes;
        $schedule->save();

        session()->flash('message', 'Catatan berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.post.schedule-show-page')
            ->layout('post.layouts.app');
    }
}
