<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;
    //
    protected $fillable = [
        'kode_booking', 
        'booking_id',
        'payment_type',
        'is_paid',
        'total_amount',
        'proof',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'is_paid' => 'boolean',
        'total_amount' => 'integer',
    ];

    // protected static function booted()
    // {
    //     static::saving(function ($transaction) {
    //         $booking = Booking::with('pacar')->find($transaction->booking_id);

    //         if ($booking && $booking->pacar && $booking->duration_in_hours) {
    //             $transaction->total_amount = $booking->pacar->harga_per_jam * $booking->duration_in_hours;            }
    //     });
    // }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
