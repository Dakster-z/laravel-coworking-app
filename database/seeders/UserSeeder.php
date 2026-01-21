<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('role', 'member')->count() === 0) {
            User::factory()->count(20)->create(['role' => 'member']);
        }
        User::firstOrCreate(
            ['email' => 'admin@coworkflow.local'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'member@coworkflow.local'],
            [
                'name' => 'Member User',
                'password' => Hash::make('password'),
                'role' => 'member',
            ]
        );
    }
}
