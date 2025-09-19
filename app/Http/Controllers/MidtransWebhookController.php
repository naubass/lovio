<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    protected $paymentService;
    //
    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function handle(Request $request)
    {
        try {
            $this->paymentService->handlePaymentNotification();
            return response()->json(['message' => 'Transaction Processed'], 200);
        } catch (\Exception $e) {
            Log::error("WebHook error " . $e->getMessage());
            return response()->json(['message' => 'Internal Server Error'], 500);
        }
    }
}
