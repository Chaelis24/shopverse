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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => 'admin',
            'is_admin' => 'admin'
        ]);

        User::factory()->create([
            'name' => 'Erica Bianca Opena',
            'email' => 'mira.erica08@gmail.com',
            'password' => 'erica',
            'is_admin' => 'user',
            'phone' => '09623694113',
            'address' => 'Bangad, Cabanatuan City, Nueva Ecija',
            'postal_code' => '3100'
        ]);

        // $this->call([
        //     CategorySeeder::class,
        //     ProductSeeder::class,
        // ]);
    }
}
