<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class Property
 * يمثل الموديل الأساسي للعقارات، يدعم اللغات المتعددة، والفلترة المتقدمة.
 */
class Property extends Model implements TranslatableContract
{
    use Translatable, HasFactory;

    public array $translatedAttributes = ['title', 'description'];

    protected $fillable = [
        'user_id', 'category_id', 'contact_info', 'additional_features',
        'price_daily', 'price_monthly', 'price_yearly', 'average_rating', 'is_active'
    ];

    protected $casts = [
        'additional_features' => 'array',
        'is_active' => 'boolean',
        'price_daily' => 'decimal:2',
        'price_monthly' => 'decimal:2',
        'price_yearly' => 'decimal:2',
    ];

    /**
     * Scope لجلب العقارات النشطة فقط.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Scope شامل للفلترة والبحث.
     * يجمع منطق البحث في مكان واحد لسهولة الصيانة.
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
        // الفلترة حسب التصنيف
        $query->when($filters['category_id'] ?? null, fn($q, $id) => $q->where('category_id', $id));

        // الفلترة حسب السعر (يتحقق من السعر اليومي أو الشهري)
        $query->when($filters['min_price'] ?? null, function ($q, $min) {
            $q->where(fn($sub) => $sub->where('price_daily', '>=', $min)->orWhere('price_monthly', '>=', $min));
        });

        $query->when($filters['max_price'] ?? null, function ($q, $max) {
            $q->where(fn($sub) => $sub->where('price_daily', '<=', $max)->orWhere('price_monthly', '<=', $max));
        });

        // البحث في الموقع (عبر العلاقة)
        $query->when($filters['location'] ?? null, function ($q, $loc) {
            $q->whereHas('location', function ($sub) use ($loc) {
                $search = "%{$loc}%";
                $sub->where('address_ar', 'like', $search)
                    ->orWhere('address_en', 'like', $search)
                    ->orWhere('address_tr', 'like', $search);
            });
        });

        // البحث النصي في الحقول المترجمة
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $term = "%{$search}%";
            $q->whereTranslationLike('title', $term)
              ->orWhereTranslationLike('description', $term);
        });
    }

    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function media() { return $this->hasMany(PropertyMedia::class); }
    public function reviews() { return $this->hasMany(Rating::class); }
    public function location() { return $this->hasOne(PropertyLocation::class); }
}