<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'visitor_name',
        'stars',
        'comment',
        'is_visible'
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}