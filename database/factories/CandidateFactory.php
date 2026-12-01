<?php

namespace Database\Factories;

use App\Models\Candidate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Candidate>
 */
class CandidateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'candidate_number' => fake()->unique()->numberBetween(1, 999),
            'name' => fake()->name(),
            'class_name' => fake()->randomElement(['XI IPA 1', 'XI IPA 2', 'XI IPS 1']),
            'motto' => fake()->sentence(6),
            'vision' => fake()->paragraph(),
            'missions' => [fake()->sentence(), fake()->sentence()],
            'accent' => fake()->randomElement(['orange', 'blue']),
            'is_active' => true,
        ];
    }
}
