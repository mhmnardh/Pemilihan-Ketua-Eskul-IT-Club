<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\ElectionSetting;
use Illuminate\Database\Seeder;

class DemoElectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ElectionSetting::query()->firstOrCreate(
            ['id' => 1],
            ['title' => 'Pemilihan Ketua IT Club', 'is_open' => true],
        );
    }
}
