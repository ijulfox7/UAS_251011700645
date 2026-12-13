<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['username' => 'admin'], ['password' => 'admin123', 'role' => 'admin']);

        User::updateOrCreate(
            ['username' => 'user'],
            ['email' => 'ijul@example.com', 'password' => 'user123', 'role' => 'user']
        );
    }
}