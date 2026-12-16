<?php

namespace Database\Factories;

use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gallery>
 */
class GalleryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'slug' => fake()->unique()->slug(3),
            'category' => fake()->randomElement(['Kegiatan', 'Prestasi', 'Kemitraan', 'Praktik']),
            'description' => fake()->sentence(12),
            'image' => fake()->imageUrl(900, 675, 'education'),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}
