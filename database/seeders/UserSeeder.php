<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // Admin User
            [
                'first_name' => 'Admin',
                'last_name'  => 'User',
                'email'      => 'admin@gmail.com',
                'phone'      => '01712345678',
                'password'   => Hash::make('12345678'),
                'role'       => 'admin',
                'is_active'  => true,
                'email_verified_at' => now(),
                'term_accept' => true,
            ],

            // Normal User
            [
                'first_name' => 'User',
                'last_name'  => 'Demo',
                'email'      => 'user@gmail.com',
                'phone'      => '01712345679',
                'password'   => Hash::make('12345678'),
                'role'       => 'user',
                'is_active'  => true,
                'email_verified_at' => now(),
                'term_accept' => true,
            ],

            [
                'first_name' => 'Alamin',
                'last_name'  => null,
                'email'      => 'alamin@gmail.com',
                'phone'      => '01712345680',
                'password'   => Hash::make('12345678'),
                'role'       => 'user',
                'is_active'  => true,
                'email_verified_at' => now(),
                'term_accept' => true,
            ],

            [
                'first_name' => 'Rahat',
                'last_name'  => 'Hasan',
                'email'      => 'rahatul.ice.09.pust@gmail.com',
                'phone'      => '01712345681',
                'password'   => Hash::make('12345678'),
                'role'       => 'user',
                'is_active'  => true,
                'email_verified_at' => now(),
                'term_accept' => true,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
