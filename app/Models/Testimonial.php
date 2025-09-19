<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use SoftDeletes;
    //
    protected $fillable = [
        'pacar_id',
        'name',
        'description',
        'photo',
    ];

    public function pacars(): HasMany
    {
        return $this->hasMany(Pacar::class, 'pacar_id');
    }
}
