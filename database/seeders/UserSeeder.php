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
        // Создаём администратора
        User::create([
            'name' => 'Администратор',
            'email' => 'admin@servicedesk.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Создаём обычного пользователя
        User::create([
            'name' => 'Иван Иванов',
            'email' => 'user@servicedesk.local',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        // Можно добавить ещё одного пользователя для разнообразия
        User::create([
            'name' => 'Мария Петрова',
            'email' => 'maria@servicedesk.local',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);
    }
}