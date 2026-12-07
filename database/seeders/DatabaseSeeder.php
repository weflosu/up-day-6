<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'fullname' => 'Администратор',
            'login' => 'Admin26',
            'email' => 'admin@admin',
            'phone' => '88005553535',
            'password' => Hash::make('Demo20'),
            'isAdmin' => true,
        ]);
    }
}
