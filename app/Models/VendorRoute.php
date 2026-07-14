<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorRoute extends Model
{
    protected $fillable = [
        'vendor_id',
        'route_coordinates',
        'route_name',
        'total_distance',
        'is_active',
    ];

    protected $casts = [
    'route_coordinates' => 'array',
    'is_active'         => 'boolean',
];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
