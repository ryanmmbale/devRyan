<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company(),
            'summary' => fake()->sentence(10),
            'stack' => fake()->randomElement(['Laravel · MySQL', 'Flutter · Dart', 'Web', 'Cross-platform']),
            'url' => null,
            'published_at' => now(),
        ];
    }

    /**
     * Indicate that the project is hidden from the site.
     */
    public function hidden(): static
    {
        return $this->state(fn (array $attributes): array => [
            'published_at' => null,
        ]);
    }
}
