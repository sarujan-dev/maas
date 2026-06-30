<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'business_name',
        'phone',
        'vehicle_number',
        'description',
        'image',
        'status',
        'is_online',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function location()
    {
        return $this->hasOne(Location::class);
    }

    public function vehicle()
    {
        return $this->hasOne(Vehicle::class);
    }

    public function ratings()
{
    return $this->hasMany(Rating::class);
}

public function averageRating(): float
{
    return round($this->ratings()->avg('rating') ?? 0, 1);
}

public function totalRatings(): int
{
    return $this->ratings()->count();
}
}
