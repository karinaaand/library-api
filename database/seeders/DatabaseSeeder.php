<?php

namespace Database\Seeders;

use App\Models\FineSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@library.test',
            'password' => 'password',
        ]);

        FineSetting::query()->firstOrCreate([
            'is_active' => true,
        ], [
            'max_loan_days' => 7,
            'grace_period_days' => 2,
            'fine_per_day' => 2000,
        ]);
    }
}
