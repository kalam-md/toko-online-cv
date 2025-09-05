<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'admin',
            'email' => 'admin@centralindopower.com',
            'whatsapp' => '081234567890',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // Customer User
        User::create([
            'name' => 'customer',
            'email' => 'customer@example.com',
            'whatsapp' => '087654321098',
            'role' => 'customer',
            'password' => Hash::make('customer123'),
        ]);
    }
}