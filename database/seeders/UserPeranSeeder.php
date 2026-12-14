<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserPeranSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Laboratorium',
                'email' => 'admin@lab.test',
                'password' => Hash::make('password123'),
                'peran' => 'admin',
            ],
            [
                'name' => 'Alphantius Vincent',
                'email' => 'vincent@lab.test',
                'password' => Hash::make('password123'),
                'peran' => 'anggota',
            ],
            [
                'name' => 'Nadia Kusuma',
                'email' => 'nadia@lab.test',
                'password' => Hash::make('password123'),
                'peran' => 'anggota',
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
