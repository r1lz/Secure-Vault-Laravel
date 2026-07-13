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
        // Default Admin User (5GB limit)
        User::firstOrCreate(
            ['email' => 'admin@vault.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('admin12345'),
                'role' => 'admin',
                'storage_limit' => 5368709120, // 5GB
            ]
        );

        // Default Regular User (1GB limit)
        User::firstOrCreate(
            ['email' => 'sxc@gmail.com'],
            [
                'name' => 'rilz',
                'password' => bcrypt('password123'),
                'role' => 'user',
                'storage_limit' => 1073741824, // 1GB
            ]
        );
    }
}

