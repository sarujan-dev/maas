<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'vendor_id',
        'lat',
        'lng',
        'updated_at',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
    ];

    public $timestamps = false;

    const UPDATED_AT = 'updated_at';

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
