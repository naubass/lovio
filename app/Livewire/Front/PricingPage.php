<?php

namespace App\Livewire\Front;

use App\Services\PricingService;
use Livewire\Component;

class PricingPage extends Component
{
    public $pricings;

    public function mount(PricingService $pricingService)
    {
        $this->pricings = $pricingService->getAll();
    }

    public function render()
    {
        return view('livewire.front.pricing-page')
            ->layout('front.layouts.app');
    }
}
