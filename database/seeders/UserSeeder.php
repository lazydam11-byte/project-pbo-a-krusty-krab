<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['Adam', 'manager@krustykrab.com', UserRole::MANAGER],
            ['Kevin', 'cashier@krustykrab.com', UserRole::CASHIER],
            ['Arunika', 'cashier1@krustykrab.com', UserRole::CASHIER],
            ['Dita', 'customer@krustykrab.com', UserRole::CUSTOMER],
            ['Sandikala', 'customer1@krustykrab.com', UserRole::CUSTOMER],
        ];

        foreach ($users as [$name, $email, $role]) {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => 'password123',
                'role' => $role,
            ]);
        }
    }
}
