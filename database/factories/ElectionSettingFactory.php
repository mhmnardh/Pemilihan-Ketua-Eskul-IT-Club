<?php

namespace Database\Factories;

use App\Models\ElectionSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ElectionSetting>
 */
class ElectionSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'Pemilihan Ketua IT Club',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'is_open' => true,
        ];
    }
}
