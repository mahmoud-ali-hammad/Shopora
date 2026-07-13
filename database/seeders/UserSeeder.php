<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@shopora.test'],
            [
                'name' => 'Super Admin',
                'password' => 'password',
                'role' => UserRole::SuperAdmin,
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@shopora.test'],
            [
                'name' => 'Store Admin',
                'password' => 'password',
                'role' => UserRole::Admin,
            ]
        );

        User::updateOrCreate(
            ['email' => 'client@shopora.test'],
            [
                'name' => 'Demo Client',
                'password' => 'password',
                'role' => UserRole::Client,
            ]
        );
    }
}
