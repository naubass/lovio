<?php

namespace App\Livewire\Front;

use App\Models\Pacar;
use App\Models\Testimonial;
use App\Services\PacarService;
use Livewire\Component;

class HomePage extends Component
{
    public $pacars;
    public $testimonials;

    public function mount()
    {
        $this->pacars = Pacar::all();
        $this->testimonials = Testimonial::all();
    }

    public function render()
    {
        // @phpstan-ignore-next-line
        // @intelephense-ignore-next-line
        return view('livewire.front.home-page')
            ->layout('front.layouts.app'); // ← layout harus ada
    }


}
