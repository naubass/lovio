<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pricing extends Model
{
    use SoftDeletes;
    //
    protected $fillable = [
        'name',
        'price',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'pricing_id');
    }
}
