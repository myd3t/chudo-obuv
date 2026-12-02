<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{

    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@example.com',
                'login' => 'admin',
                'last_name' => 'Иванов',
                'first_name' => 'Иван',
                'patronymic' => 'Иванович',
                'phone' => '+79000000001',
                'role' => 'admin',
                'password' => 'admin123',
            ],
            [
                'email' => 'manager@example.com',
                'login' => 'manager',
                'last_name' => 'Петрова',
                'first_name' => 'Мария',
                'patronymic' => 'Сергеевна',
                'phone' => '+79000000002',
                'role' => 'manager',
                'password' => 'manager123',
            ],
            [
                'email' => 'user@example.com',
                'login' => 'user',
                'last_name' => 'Сидоров',
                'first_name' => 'Алексей',
                'patronymic' => 'Павлович',
                'phone' => '+79000000003',
                'role' => 'user',
                'password' => 'user123',
            ],
        ];

        foreach ($users as $userData) {

            User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'login' => $userData['login'],
                    'last_name' => $userData['last_name'],
                    'first_name' => $userData['first_name'],
                    'patronymic' => $userData['patronymic'],
                    'phone' => $userData['phone'],
                    'role' => $userData['role'],

                    'password' => Hash::make($userData['password']),
                ]
            );
        }
    }
}
