<?php

namespace App\Livewire\Pacar;

use Livewire\Component;
use App\Models\Schedule;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class SchedulePacarPage extends Component
{
    use WithPagination;

    public $user;
    public $statusFilter = 'all';
    public $searchTerm = '';

    protected $updatesQueryString = ['statusFilter', 'searchTerm'];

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

        if (!$this->user->hasRole('pacar')) {
            abort(403, 'Unauthorized');
        }
    }

    public function render()
    {
        $this->user = Auth::user()->pacar;

        $schedules = Schedule::with('transaction')
            ->whereHas('transaction.booking', function($query) {
                $query->where('pacar_id', $this->user->id);
            })
            ->when($this->statusFilter !== 'all', function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->searchTerm, function($query) {
                $query->whereHas('transaction.booking.user', function($q) {
                    $q->where('name', 'like', '%' . $this->searchTerm . '%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.pacar.schedule-pacar-page', ['schedule' => $schedules])
            ->layout('pacar.layouts.app');
    }
}
