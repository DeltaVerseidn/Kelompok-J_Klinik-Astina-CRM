<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin Klinik Astina',
            'username' => 'admin',
            'password' => Hash::make('12345678'),
        ]);
    }
}