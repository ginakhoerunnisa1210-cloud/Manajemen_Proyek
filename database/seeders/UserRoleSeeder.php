<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /**
     * Membuat 1 akun demo untuk tiap role (Tahap 8).
     * Jalankan: php artisan db:seed --class=UserRoleSeeder
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@tukangaja.test'],
            ['name' => 'Owner Demo', 'password' => Hash::make('password'), 'role' => 'owner']
        );

        User::updateOrCreate(
            ['email' => 'pm@tukangaja.test'],
            ['name' => 'Project Manager Demo', 'password' => Hash::make('password'), 'role' => 'project_manager']
        );

        User::updateOrCreate(
            ['email' => 'admin@tukangaja.test'],
            ['name' => 'Admin Demo', 'password' => Hash::make('password'), 'role' => 'admin']
        );
    }
}
