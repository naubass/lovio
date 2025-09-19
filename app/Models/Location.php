<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Location extends Model
{
    use SoftDeletes;
    //
    protected $fillable = [
        'city',
        'province',
    ];

    public function profile(): HasMany
    {
        return $this->hasMany(Profile::class, 'location_id');
    }

    public function getFullLocationAttribute(): string
    {
        return "{$this->city}, {$this->province}";
    }

}
