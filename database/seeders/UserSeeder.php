<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@simdo.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => UserRole::Administrator,
                'is_active' => true,
            ],
        );

        User::updateOrCreate(
            ['email' => 'operator@simdo.test'],
            [
                'name' => 'Operator',
                'password' => Hash::make('password'),
                'role' => UserRole::Operator,
                'is_active' => true,
            ],
        );
    }
}
