<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyLocationFactory extends Factory
{
    public function definition(): array
    {
        return [
            // المفاتيح هنا يجب أن تكون مطابقة للـ Migration تماماً
            'address_ar' => 'عنوان تجريبي في ' . $this->faker->city(),
            'address_en' => $this->faker->address(),
            'address_tr' => $this->faker->city() . ' bölgesinde adres',
            'lat' => $this->faker->latitude(36, 42), // إحداثيات قريبة من تركيا مثلاً
            'lng' => $this->faker->longitude(26, 45),
        ];
    }
}