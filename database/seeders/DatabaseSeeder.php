<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Kalau mau bikin user dummy dari factory (opsional)
        // User::factory(10)->create();

        // Panggil seeder lain
        $this->call([
            UserSeeder::class,
            ItemSeeder::class,
        ]);
    }
}
