<?php

namespace App\Livewire\Post;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class BookingListPage extends Component
{
    public $user;

    public $statusFilter = 'all';
    public $searchTerm = '';

    protected $updatesQueryString = ['statusFilter', 'searchTerm'];

    use WithPagination;

    public function applyFilter() 
    {
        $this->resetPage();
    }

    public function updatingStatus()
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

    public function cancelledStatus($id, $status)
    {
        $user = Auth::user();
        $booking = Booking::findOrFail($id);

        if ($user->hasRole('customer') && $booking->customer_id == $user->id) {

            if (!in_array($status, ['approve', 'pending', 'rejected', 'completed', 'cancelled'])) {
                session()->flash('error', 'Tidak ada status yang valid');
            }

            if ($booking && $booking->status == 'pending') {
                $booking->status = $status;
                $booking->save();

                session()->flash('success', 'Status berhasil Di Cancelled.');
                
                return redirect()->route('dashboard.list.booking');
            } else {
                session()->flash('error', 'Status Gagal Di cancelled');

                return redirect()->route('dashboard.list.booking');
            }
        }
        abort(403, 'Unauthorized Action');
    }

    public function delete($id)
    {
        $user = Auth::user();

        $deletedBooking = Booking::where('id', $id)
            ->where('customer_id', $user->id)
            ->first();

        if ($deletedBooking) {
            $deletedBooking->delete();

            session()->flash('success', 'data berhasil dihapus');
            return redirect()->route('dashboard.list.booking');
        } else {
            session()->flash('error', 'data gagal dihapus');
            return redirect()->route('dashboard.list.booking');
        }
    }

    public function render()
    {
        $user = Auth::user();

        $bookings = Booking::with('user', 'pacar', 'pricing')
            ->where('customer_id', $user->id)
            ->when($this->statusFilter !== 'all', function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->searchTerm, function($query) {
                $query->whereHas('pacar', function($q) {
                    $q->where('name', 'like', '%' . $this->searchTerm . '%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.post.booking-list-page', ['booking' => $bookings])
            ->layout('post.layouts.app');
    }
}
