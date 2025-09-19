<?php

namespace App\Services;

use Midtrans\Snap;
use App\Models\Booking;
use App\Models\Pricing;
use Midtrans\Notification;
use App\Models\Transaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class PaymentService
{
    protected $midtrans;

    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    public function createPayment(Booking $booking)
    {
        $user = Auth::user();
        
        // simpan ke transaction
        $transaction = Transaction::create([
            'booking_id' => $booking->id,
            'total_amount' => $booking->pricing->price + ($booking->pacar->harga_per_jam * $booking->duration_in_hours),
            'is_paid' => true,
            'paid_at' => null,
            'payment_type' => 'Midtrans',
            'proof' => null,
        ]);

        $booking = $transaction->booking;
        $pricing = $transaction->booking->pricing;
        $pacar = $transaction->booking->pacar;

        $params = [
            'transaction_details' => [
                'order_id' => $transaction->kode_booking,
                'gross_amount' => $transaction->total_amount,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->profile->phone,
            ],
            'item_details' => [[
                'id' => 'PRC-' . $pricing->id,
                'price' => $pricing->price,
                'quantity' => 1,
                'name' => $pricing->name,
            ], [
                'id' => 'HJ-' . $pacar->id,
                'price' => $pacar->harga_per_jam,
                'quantity' => $booking->duration_in_hours,
                'name' => "Sewa per jam",
            ]],
            'custom_field1' => $user->id,
            'custom_field2' => json_encode([
                'pricing_id' => $pricing->id,
                'started_at' => $booking->started_at,
                'ended_at' => $booking->ended_at,
            ])
        ];

        $snapToken = $this->midtrans->createSnapToken($params);

        return [
            'snap_token' => $snapToken,
            'total_amount' => $transaction->total_amount,
            'kode_booking' => $transaction->kode_booking,
        ];
    }

    public function handlePaymentNotification(): void
    {
        $data = $this->midtrans->handleNotification();

        $transaction = Transaction::where('kode_booking', $data['order_id'])->first();

        if (!$transaction) {
            Log::warning('⚠️ Transaction not found for order_id: ' . $data['order_id']);
            return;
        }

        if ($data['custom_field1'] != $transaction->booking->customer_id) {
            Log::warning('Mismatch user ID for order ' . $data['order_id']);
            return;
        }

        if (
            $data['transaction_status'] === 'capture' ||
            $data['transaction_status'] === 'settlement'
        ) {
            $transaction->update([
                'is_paid' => true,
                'paid_at' => now(),
                'payment_type' => $data['custom_field1'] ?? 'unknown', // bisa ganti kalau pakai real payment_type
            ]);

            Log::info("✅ Transaction marked as paid for: " . $transaction->kode_booking);
        } else {
            Log::info("ℹ️ No payment update needed for transaction: " . $transaction->kode_booking);
        }
    }
}