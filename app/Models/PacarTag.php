<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PacarTag extends Model
{
    use SoftDeletes;
    // 
    protected $fillable = [
        'pacar_id',
        'tag_id',
    ];

    public function pacar(): BelongsTo
    {
        return $this->belongsTo(Pacar::class, 'pacar_id');
    }

    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class, 'tag_id');
    }
}
