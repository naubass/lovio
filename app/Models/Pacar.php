<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pacar extends Model
{
    use SoftDeletes;
    // 
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'harga_per_jam',
        'status',
        'rating',
    ];

    protected $casts = [
    'rating' => 'float',
    'harga_per_jam' => 'integer',
    ];

    public const STATUS = [
    'available' => 'Available',
    'busy' => 'Busy',
    'offline' => 'Offline',
    ];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }
    

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'pacar_tags', 'pacar_id', 'tag_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'pacar_categories', 'pacar_id', 'category_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'pacar_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'pacar_id');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class, 'pacar_id');
    }
}
