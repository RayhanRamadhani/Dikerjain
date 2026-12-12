<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'demo@dikerjain.test'],
            ['name' => 'Demo User', 'password' => 'password'],
        );

        User::updateOrCreate(
            ['email' => 'gugun@dikerjain.test'],
            ['name' => 'Gugun', 'password' => 'password'],
        );
    }
}
