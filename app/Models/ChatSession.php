<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChatSession extends Model
{
    use SoftDeletes;
    //
    protected $fillable = [ 
        'booking_id',
        'customer_id',
        'pacar_id',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function pacar(): BelongsTo
    {
        return $this->belongsTo(Pacar::class, 'pacar_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'chat_session_id');
    }
}
