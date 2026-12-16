<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->editor(),
            'type' => Post::TYPE_BERITA,
            'title' => fake()->sentence(6),
            'slug' => fake()->unique()->slug(4),
            'excerpt' => fake()->sentence(15),
            'content' => fake()->paragraphs(3, true),
            'category' => fake()->randomElement(['Kampus', 'Prestasi', 'Kegiatan', 'Kemitraan']),
            'image' => fake()->imageUrl(1200, 675, 'education'),
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
        ];
    }

    public function berita(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_BERITA,
        ]);
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_PENGUMUMAN,
            'category' => 'Pengumuman',
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);
    }
}
