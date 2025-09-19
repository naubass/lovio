<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PacarCategory extends Model
{
    use SoftDeletes;
    //
    protected $fillable = [
        'category_id',
        'pacar_id',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function pacar(): BelongsTo
    {
        return $this->belongsTo(Pacar::class, 'pacar_id');
    }
}
