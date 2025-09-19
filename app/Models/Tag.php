<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tag extends Model
{
    use SoftDeletes;
    //
    protected $fillable = [
        'name',
    ];

    public function pacars(): BelongsToMany
    {
        return $this->belongsToMany(Pacar::class, 'pacar_tags' ,'tag_id', 'pacar_id');
    }
}
