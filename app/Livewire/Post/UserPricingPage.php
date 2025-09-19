<?php

namespace App\Livewire\Post;

use App\Models\Pacar;
use Livewire\Component;
use App\Services\PricingService;
use Illuminate\Support\Facades\Auth;

class UserPricingPage extends Component
{

    public $pricings;
    public $user;
    public $pacar;
    public $pacar_id;

    public function mount(Pacar $pacar, PricingService $pricingService)
    {
        $this->pricings = $pricingService->getAll();
        $this->pacar = $pacar;
        $this->pacar_id = $pacar->id;
        $this->user = Auth::user();
    }


    public function render()
    {
        return view('livewire.post.user-pricing-page')
            ->layout('post.layouts.app');
    }
}
