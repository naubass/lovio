<?php

namespace App\Livewire\Post;

use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class SchedulePage extends Component
{
    use WithPagination;

    public $user;
    public $searchTerm = '';
    public $statusFilter = 'all';

    protected $updatesQueryString = ['searchTerm', 'statusFilter'];

    public function applyFilter()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingSearchTerm()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->user = Auth::user();
    }

    public function status()
    {
        $this->user = Auth::user();

        $schedule = Schedule::with('transaction')
            ->whereHas('transaction.booking', function($query) {
                $query->where('customer_id', $this->user->id);
            })
            ->findOrFail($this->schedule->id);

        $booking = $schedule->transaction->booking;

        if (now()->between($booking->started_at, $booking->ended_at)) {
            $booking->status = 'in_proggress';
            $booking->save();
        } elseif (now()->greaterThan($booking->ended_at)) {
            $booking->status = 'completed';
            $booking->save();
        }
    }

    public function render()
    {
        $this->user = Auth::user();

        $schedules = Schedule::with('transaction')
            ->whereHas('transaction.booking', function($query) {
                $query->where('customer_id', $this->user->id);
            })
            ->when($this->statusFilter !=='all', function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->searchTerm, function($query) {
                $query->whereHas('transaction.booking.pacar', function($q) {
                    $q->where('name', 'like', '%' . $this->searchTerm . '%');
                });
            })
            ->latest()
            ->paginate(10); 

            foreach ($schedules as $s) {
                if (now()->between($s->transaction->booking->started_at, $s->transaction->booking->ended_at) && $s->status !== 'in_proggress') {
                    $s->status = 'in_proggress';
                    $s->save();
                } elseif (now()->greaterThan($s->transaction->booking->ended_at) && $s->status !== 'completed') {
                    $s->status = 'completed';
                    $s->save();
                }
            }

        return view('livewire.post.schedule-page', ['schedule' => $schedules])
            ->layout('post.layouts.app');
    }
}
