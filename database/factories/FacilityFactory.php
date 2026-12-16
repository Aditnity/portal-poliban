<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Fasilitas '.fake()->words(2, true),
            'slug' => fake()->unique()->slug(3),
            'description' => fake()->paragraph(),
            'image' => fake()->imageUrl(1200, 675, 'education'),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}
