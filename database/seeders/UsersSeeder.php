<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Klinik',
                'email' => 'admin@klinik.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
        User::updateOrCreate(
            ['username' => 'user'],
            [
                'name' => 'Regular User',
                'email' => 'user@klinik.com',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );
    }
}
