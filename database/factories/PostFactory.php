<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $title = rtrim($this->faker->sentence(6), '.');

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.$this->faker->unique()->numberBetween(1, 99999),
            'content' => '<p>'.$this->faker->paragraph(20).'</p>',
            'status' => 'published',
            'published_at' => now()->subDays($this->faker->numberBetween(1, 60)),
            'views' => $this->faker->numberBetween(0, 500),
            'index_follow' => true,
            'twitter_card' => 'summary_large_image',
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'draft', 'published_at' => null]);
    }
}
