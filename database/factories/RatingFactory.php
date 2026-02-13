<?php

namespace Database\Factories;

use App\Models\Rating;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

class RatingFactory extends Factory
{
    protected $model = Rating::class;

    public function definition(): array
    {
        return [
            'property_id' => Property::inRandomOrder()->first()?->id ?? Property::factory(),
            'visitor_name' => $this->faker->name(), // مطابق لـ visitor_name في الـ Migration
            'stars' => $this->faker->numberBetween(1, 5), // مطابق لـ stars في الـ Migration
            'comment' => $this->faker->sentence(),
            'is_visible' => true, // مطابق لـ is_visible في الـ Migration
        ];
    }
}
