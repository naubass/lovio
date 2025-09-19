<?php

namespace App\Livewire\Pacar;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class BookingPacarPage extends Component
{
    public $user;
    public $pacar;

    public $statusFilter = 'all';
    public $searchTerm = '';

    use WithPagination;

    // Agar reset halaman saat filter/search berubah
    protected $updatesQueryString = ['statusFilter', 'searchTerm'];

    public function applyFilter()
    {
        $this->resetPage(); // reset pagination ke halaman 1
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

        $pacar = $this->user->pacar;

        if (!$pacar) {
            abort(403, 'Tidak ada data pacar');
        }

    }

    public function status($id, $status)
    {
        $user = Auth::user();
        $booking = Booking::findOrFail($id);

        if ($user->hasRole('pacar') && $booking->pacar_id == $user->pacar->id) {

            if (!in_array($status, ['approve', 'pending', 'rejected', 'completed', 'cancelled'])) {
                session()->flash('error', 'Status tidak valid.');
            }
            
            if ($booking && $booking->status == 'pending') {
                $booking->status = $status;
                $booking->save();
                
                session()->flash('success', 'Status berhasil diperbarui.');
                
                return redirect()->route('pacar.booking.index');

            } else {

                session()->flash('error', 'Status yg sudah di Approve / Rejected tidak dpt diubah.');
                
                return redirect()->route('pacar.booking.index');

            }

        }
        abort(403, 'Unauthorized Action');

    }


    public function delete($id)
    {
        $pacar = Auth::user()->pacar;

        $deletedBooking = Booking::where('id', $id)
            ->where('pacar_id', $pacar->id)
            ->first();

        if ($deletedBooking) {
            $deletedBooking->delete();
            
            session()->flash('success', 'Data booking berhasil dihapus');
            return redirect()->route('pacar.booking.index');
        } else {
            session()->flash('error', 'Data booking gagal dihapus');
            return redirect()->route('pacar.booking.index');
        }
    }


    public function render()
    {
        $pacar = Auth::user()->pacar;

        $bookings = Booking::with('pacar', 'user', 'pricing', 'transaction')
        ->where('pacar_id', $pacar->id)
        ->when($this->statusFilter !== 'all', function ($query) {
            $query->where('status', $this->statusFilter);
        })
        ->when($this->searchTerm, function ($query) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . $this->searchTerm . '%');
            });
        })
        ->latest()
        ->paginate(10);

        return view('livewire.pacar.booking-pacar-page', ['booking' => $bookings])
            ->layout('pacar.layouts.app');
    }
}
