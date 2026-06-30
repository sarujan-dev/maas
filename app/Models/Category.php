<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'emoji',
        'color',
    ];

    public function vendors()
    {
        return $this->hasMany(Vendor::class);
    }
}
