<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model implements TranslatableContract
{
 use Translatable, HasFactory;
    public $translatedAttributes = ['name']; // الحقول المترجمة
    protected $fillable = ['slug']; // الحقول القابلة للتعبئة
    public function properties()
    {
        return $this->hasMany(Property::class);
    }
}
// موديل الترجمة التابع له (CategoryTranslation.php)
class CategoryTranslation extends Model
{
    public $timestamps = false;
    protected $fillable = ['name'];
}
