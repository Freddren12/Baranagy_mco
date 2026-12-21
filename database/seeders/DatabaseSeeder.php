<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $username = config('barangay.captain.username');
        $password = config('barangay.captain.password');

        if (! is_string($username) || $username === '' || ! is_string($password) || $password === '') {
            return;
        }

        User::firstOrCreate(
            ['username' => strtolower($username)],
            [
                'name' => 'Barangay Captain',
                'email' => strtolower($username).'@barangay.local',
                'password' => $password,
                'role' => 'official',
                'position' => 'Barangay Captain',
            ],
        );
    }
}
