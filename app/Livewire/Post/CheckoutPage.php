<?php

namespace App\Livewire\Post;

use App\Models\Booking;
use App\Models\Pacar;
use App\Models\Pricing;
use App\Services\BookingService;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CheckoutPage extends Component
{
    public $user;
    public $checkoutData; 
    public $pacar;
    public $pricing;

    public $total_bayar;
    public $snapToken;

    public function mount(PaymentService $paymentService)
    {
        $this->user = Auth::user();
        $this->checkoutData = session('checkout_data'); 

        if (!$this->checkoutData || !isset($this->checkoutData['pacar_id']) || !isset($this->checkoutData['pricing_id'])) {
            return redirect()->route('dashboard.list.checkout')->with('error', 'Data checkout tidak ditemukan.');
        }

        $this->pacar = Pacar::with('user')->find($this->checkoutData['pacar_id']);
        $this->pricing = Pricing::find($this->checkoutData['pricing_id']);

        $this->total_bayar = $this->pricing->price + ($this->pacar->harga_per_jam * $this->checkoutData['duration_in_hours']);

        
    }

    public function initPayment(PaymentService $paymentService)
    {
        $booking = Booking::where([
            ['pacar_id', $this->checkoutData['pacar_id']],
            ['customer_id', $this->user->id],
            ['status', 'approve'],
        ])->latest()->first();
        
        $response = app(PaymentService::class)->createPayment($booking);
        $this->dispatch('payWithMidtrans', token: $response['snap_token']);
    }

    public function render()
    {
        return view('livewire.post.checkout-page', [
            'checkoutData' => $this->checkoutData,
        ])->layout('post.layouts.app');
    }

}
