<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'address_ar',
        'address_en',
        'address_tr',
        'lat',
        'lng',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}