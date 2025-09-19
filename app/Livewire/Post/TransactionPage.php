<?php

namespace App\Livewire\Post;

use App\Models\Booking;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class TransactionPage extends Component
{
    use WithPagination;

    public $user;
    public $booking;
    public $searchTerm = '';
    public $searchKd = '';

    protected $updatesQueryString = ['searchTerm', 'searchKd'];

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

        if (!$this->user) {
            abort(403, 'Unauthorized');
        }
    }

    public function markAsPaid($id)
    {
        $transaction = Transaction::with('booking')->findOrFail($id);

        if (!$transaction->is_paid) {
            $transaction->is_paid = true;
            $transaction->save(); // Akan trigger observer & insert ke schedule

            if ($transaction->is_paid && $transaction->booking->status !== 'completed') {
                $transaction->booking->status = 'completed';
                $transaction->booking->save();
            }

            session()->flash('message', 'Transaksi ditandai sebagai lunas, jadwal dibuat otomatis.');
        }
    }

    public function render()
    {
        $this->user = Auth::user();

        $transactions = Transaction::with('booking.user')
            ->whereHas('booking', function($query){
                $query->where('customer_id', $this->user->id);
            })
            ->when($this->searchKd, function($query) {
                $query->whereHas('booking', function($q){
                    $q->where('kode_booking', 'like', '%' . $this->searchKd . '%');
                });
            })
            ->when($this->searchTerm, function($query) {
                $query->whereHas('booking.pacar', function($q){
                    $q->where('name', 'like', '%' . $this->searchTerm . '%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.post.transaction-page', ['transaction' => $transactions])
            ->layout('post.layouts.app');
    }
}
