<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyMediaFactory extends Factory
{
    public function definition(): array
    {
        $types = ['image', 'video'];
        $type = $this->faker->randomElement($types);

        // روابط صور وفيديوهات من الإنترنت
        $imageUrl = "https://picsum.photos/seed/" . rand(1, 1000) . "/800/600";
        $videoUrl = "https://www.w3schools.com/html/mov_bbb.mp4"; // فيديو تجريبي ثابت

        return [
            'file_path' => ($type == 'image') ? $imageUrl : $videoUrl,
            'type' => $type,
            'order' => 1,
        ];
    }
}