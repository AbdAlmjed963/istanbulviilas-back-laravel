<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyMedia extends Model
{
    protected $fillable = ['property_id', 'file_path', 'type','category', 'order'];
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
