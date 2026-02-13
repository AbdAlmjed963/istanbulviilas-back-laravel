<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    public function definition(): array
    {
        return [
            // جلب ID المالك أو إنشاء واحد جديد
            'user_id' => User::where('role', 'owner')->inRandomOrder()->first()?->id ?? User::factory(),
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            
            'price_daily' => $this->faker->numberBetween(50, 200),
            'price_monthly' => $this->faker->numberBetween(1000, 5000),
            'price_yearly' => $this->faker->numberBetween(12000, 50000),
            'contact_info' => $this->faker->phoneNumber,
            
            'is_active' => true,
            'average_rating' => 0,
            'total_reviews' => 0,

            // المعلومات الإضافية (JSON) - تعمل بشكل صحيح مع $casts في الموديل
            'additional_features' => [
                'rooms' => $this->faker->numberBetween(1, 6),
                'bathrooms' => $this->faker->numberBetween(1, 3),
                'area' => $this->faker->numberBetween(80, 500),
                'has_pool' => $this->faker->boolean,
                'has_parking' => $this->faker->boolean,
                'floor' => $this->faker->numberBetween(0, 15),
            ],
            // تم حذف 'ar', 'en', 'tr' من هنا لمنع خطأ Array to string
        ];
    }
}