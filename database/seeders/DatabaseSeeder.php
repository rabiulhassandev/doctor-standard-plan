<?php

namespace Database\Seeders;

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
        if (! app()->environment('local', 'testing')) {
            return;
        }

        User::query()->firstOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Demo Admin',
            'password' => 'password',
            'is_admin' => true,
        ]);

        $this->call([MiltonSeeder::class, DemoMediaSeeder::class]);
    }
}
