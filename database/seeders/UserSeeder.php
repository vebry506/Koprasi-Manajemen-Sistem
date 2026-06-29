<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Endang',
            'email'    => 'admin@koperasi.id',
            'password' => Hash::make('admin123'),
        ]);

        User::create([
            'name'     => 'M Azriel',
            'email'    => 'kasir@koperasi.id',
            'password' => Hash::make('kasir123'),
        ]);
    }
}