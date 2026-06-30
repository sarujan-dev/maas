<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'vendor_id',
        'vehicle_number',
        'vehicle_type',
        'model',
        'color',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
