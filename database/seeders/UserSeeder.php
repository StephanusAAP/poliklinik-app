<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin'),
                'role' => 'admin'
            ],
            [
                'nama' => 'Dokter',
                'email' => 'dokter1@gmail.com',
                'password' => Hash::make('dokter'),
                'role' => 'dokter'
            ],
            [
                'nama' => 'Pasien',
                'email' => 'pasien1@gmail.com',
                'password' => Hash::make('pasien'),
                'role' => 'pasien'
            ],
            [
                'nama' => 'Dokter',
                'email' => 'dokter2@gmail.com',
                'password' => Hash::make('dokter'),
                'role' => 'dokter'
            ],
            [
                'nama' => 'Pasien',
                'email' => 'pasien2@gmail.com',
                'password' => Hash::make('pasien'),
                'role' => 'pasien'
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
