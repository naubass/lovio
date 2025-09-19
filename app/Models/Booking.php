<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use PhpParser\Node\Stmt\Static_;

class Booking extends Model
{
    use SoftDeletes;
    //
    protected $fillable = [
        'customer_id',
        'pacar_id',
        'pricing_id',
        'started_at', 
        'ended_at',
        'duration_in_hours',
        'status',
        'location_address',
        'location_lat',
        'location_lng',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

//     protected static function booted()
// {
//     static::saving(function ($booking) {
//         if ($booking->started_at && $booking->ended_at) {
//             $start = \Carbon\Carbon::parse($booking->started_at);
//             $end = \Carbon\Carbon::parse($booking->ended_at);
//             $booking->duration_in_hours = max($end->diffInHours($start), 0);
//         }
//     });
// }


    public const STATUS = [
    'pending' => 'Pending',
    'approve' => 'Approved',
    'rejected' => 'Rejected',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled',
    ];

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class, 'booking_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function pacar(): BelongsTo
    {
        return $this->belongsTo(Pacar::class, 'pacar_id');
    }

    public function pricing(): BelongsTo
    {
        return $this->belongsTo(Pricing::class, 'pricing_id');
    }

    // (Opsional) Jika kamu ingin tahu sesi chat dari booking ini
    public function chatSession()
    {
        return $this->hasOne(ChatSession::class, 'booking_id');
    }
}
