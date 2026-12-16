<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'eyebrow' => 'Sorotan Kampus',
            'title' => fake()->sentence(6),
            'description' => fake()->sentence(18),
            'image' => fake()->imageUrl(1600, 900, 'education'),
            'button_text' => 'Selengkapnya',
            'button_url' => '#',
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}
