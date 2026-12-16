<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->jobTitle();

        return [
            'name' => $name,
            'slug' => fake()->unique()->slug(3),
            'degree' => fake()->randomElement(['D3', 'D4']),
            'accreditation' => fake()->randomElement(['A', 'B', 'Baik']),
            'description' => fake()->paragraph(),
            'image' => fake()->imageUrl(1200, 675, 'education'),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}
