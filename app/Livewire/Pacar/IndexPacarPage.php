<?php

namespace App\Livewire\Pacar;

use App\Models\Booking;
use App\Models\Comment;
use App\Models\Pacar;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class IndexPacarPage extends Component
{
    public $user;
    public $pacar;
    public $customer;

    public $jadwal = [];
    public $comment;

    public function mount()
    {
        $this->user = Auth::user();

        if (!$this->user->hasRole('pacar')) {
            abort(403, 'Unauthorized');
        }

        $pacar = $this->user->pacar;

        if (!$pacar) {
            abort(403, 'Data pacar tidak ditemukan');
        }

        $this->pacar = $pacar;

        $this->jadwal = Booking::with(['pacar', 'user'])
            ->where('pacar_id', $this->pacar->id)
            ->latest()
            ->take(5)
            ->get();

        $this->comment = Comment::with(['pacar', 'user'])
            ->where('pacar_id', $this->pacar->id)
            ->latest()
            ->take(5)
            ->get();
    }
    public function render()
    {
        return view('livewire.pacar.index-pacar-page', [
            'jadwal' => $this->jadwal,
            'comment' => $this->comment,
        ])->layout('pacar.layouts.app');
    }
}
