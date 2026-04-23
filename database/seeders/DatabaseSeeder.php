<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Memanggil UserSeeder
        $this->call([
            UserSeeder::class,
        ]);
        
        // Kamu bisa menambah seeder lain di sini, misal:
        // PostSeeder::class,
    }
}