<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Str;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 5; $i++) {
            User::create([
                'name' => 'User '.Str::random(8),
                'email' => Str::random(12).'@example.com',
                'password' => Hash::make('password'),
            ]);
        }
    }
}
