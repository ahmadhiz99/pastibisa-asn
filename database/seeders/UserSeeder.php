<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@catcpns.test'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@catcpns.test',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        // Akun User biasa untuk testing
        User::updateOrCreate(
            ['email' => 'peserta@catcpns.test'],
            [
                'name'     => 'Peserta Demo',
                'email'    => 'peserta@catcpns.test',
                'password' => Hash::make('password'),
                'role'     => 'user',
            ]
        );
    }
}