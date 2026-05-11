<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        // CHW Users
        User::create([
            'name' => 'Alemu Bekele',
            'email' => 'chw@praedixia.com',
            'password' => Hash::make('password'),
            'role' => 'chw',
        ]);

        User::create([
            'name' => 'Fatima Hussein',
            'email' => 'fatima@praedixia.com',
            'password' => Hash::make('password'),
            'role' => 'chw',
        ]);

        // Official Users
        User::create([
            'name' => 'Hana Wolde',
            'email' => 'official@praedixia.com',
            'password' => Hash::make('password'),
            'role' => 'official',
        ]);

        User::create([
            'name' => 'Tsegaye Mulugeta',
            'email' => 'tsegaye@praedixia.com',
            'password' => Hash::make('password'),
            'role' => 'official',
        ]);

        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@praedixia.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}
