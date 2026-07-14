<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'order_number',
    'user_id',
    'vendor_id',
    'total_amount',
    'status',
    'delivery_address',
    'notes',
    'delivery_lat',
    'delivery_lng',
    'delivery_otp',
    'delivery_otp_expires_at',
    'delivery_otp_sent_at',
    'nearby_notified',
    'contact_number',
];

protected $casts = [
    'delivery_otp_expires_at' => 'datetime',
    'delivery_otp_sent_at'    => 'datetime',
];

public function isOtpExpired(): bool
{
    if (!$this->delivery_otp_expires_at) return true;
    return now()->isAfter($this->delivery_otp_expires_at);
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function rating()
{
    return $this->hasOne(Rating::class);
}
}
