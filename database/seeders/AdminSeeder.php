<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Администратор',
            'surname' => 'Системы',
            'login' => 'admin',
            'email' => 'admin@copy-star.ru',
            'password' => Hash::make('admin11'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Создаем тестового пользователя
        User::create([
            'name' => 'Иван',
            'surname' => 'Петров',
            'patronymic' => 'Сергеевич',
            'login' => 'ivan_petrov',
            'email' => 'ivan@example.ru',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
