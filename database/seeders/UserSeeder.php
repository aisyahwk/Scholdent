<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // buat admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // cek kalau sudah ada, jangan duplicate
            [
                'name' => 'Administrator',
                'password' => Hash::make('adminID'), // ganti sesuai password
                'role' => 'admin',
            ]
        );
    }
}
