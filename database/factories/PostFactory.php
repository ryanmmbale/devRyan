<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'title' => rtrim($title, '.'),
            'excerpt' => fake()->sentence(12),
            'body' => collect(fake()->paragraphs(4))
                ->map(fn (string $paragraph): string => '<p>'.$paragraph.'</p>')
                ->implode(''),
            'published_at' => fake()->dateTimeBetween('-1 year'),
        ];
    }

    /**
     * Indicate that the post has not been published.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'published_at' => null,
        ]);
    }
}
