<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    //
    protected $fillable = [
        'transaction_id',
        'status',
        'started_at',
        'ended_at',
        'notes',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public const STATUS = [
        'upcoming' => 'Upcoming',
        'in_proggress' => 'In Proggress',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
}
