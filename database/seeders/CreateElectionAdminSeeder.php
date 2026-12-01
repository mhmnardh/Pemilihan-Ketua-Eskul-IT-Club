<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CreateElectionAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nis = config('app.election_admin.nis');
        $password = config('app.election_admin.password');

        if (! $nis || ! $password) {
            return;
        }

        User::query()->updateOrCreate(
            ['nis' => $nis],
            [
                'name' => config('app.election_admin.name'),
                'email' => $nis . '@admins.com',
                'password' => $password,
                'is_admin' => true,
            ],
        );
    }
}
