<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@posapp.com',
                'password' => Hash::make('password'),
                'phone' => '081234567890',
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'Cashier User',
                'email' => 'cashier@posapp.com',
                'password' => Hash::make('password'),
                'phone' => '081234567891',
                'role' => 'cashier',
                'is_active' => true,
            ],
            [
                'name' => 'Manager User',
                'email' => 'manager@posapp.com',
                'password' => Hash::make('password'),
                'phone' => '081234567892',
                'role' => 'manager',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
