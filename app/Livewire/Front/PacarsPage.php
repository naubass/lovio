<?php

namespace App\Livewire\Front;

use App\Services\PacarService;
use Livewire\Component;

class PacarsPage extends Component
{
    public $pacars;

    public function mount(PacarService $pacarService)
    {
        $this->pacars = $pacarService->getAllPacars();
    }

    public function render()
    {
        return view('livewire.front.pacars-page')
            ->layout('front.layouts.app');
    }
}
