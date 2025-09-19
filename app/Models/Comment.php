<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    //
    protected $fillable = [
        'customer_id', 
        'pacar_id',
        'comment',
        'parent_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function pacar(): BelongsTo
    {
        return $this->belongsTo(Pacar::class, 'pacar_id');
    }

    public function replies(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }
}
