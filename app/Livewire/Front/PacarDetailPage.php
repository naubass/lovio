<?php

namespace App\Livewire\Front;

use App\Models\Pacar;
use App\Models\Profile;
use Livewire\Component;
use App\Services\PacarService;

class PacarDetailPage extends Component
{
    public $pacar;
    public $testimonials;
    public $hargaPerJam;
    public $bio;

    public function mount(Pacar $pacar, PacarService $pacarService) 
    {
        $this->pacar = $pacar->load('categories');
        $this->pacar = $pacarService->getPacarWithTags($pacar->id);
        $this->testimonials = $pacarService->getTestimonials($pacar);
        $this->hargaPerJam = $pacar->harga_per_jam;

        // Ambil bio manual dari tabel profiles
        $this->bio = Profile::where('user_id', $pacar->user_id)->value('bio') ?? 'Belum ada bio.';
    }

    public function render()
    {
        return view('livewire.front.pacar-detail-page')
            ->layout('front.layouts.app');
    }
}
