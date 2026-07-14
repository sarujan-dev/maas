<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
  protected $fillable = [
    'vendor_id',
    'name',
    'price',
    'unit',
    'stock_quantity',
    'note',
    'is_available',
    'description',
    'product_image', 
];

protected $casts = [
    'is_available'   => 'boolean',
    'stock_quantity' => 'integer',
    'price'          => 'decimal:2',
];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
