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
                'name'     => 'Front Desk Staff',
                'email'    => 'fdesk@mail.com',
                'password' => Hash::make('123'),
                'role'     => 'front_desk',
            ],
            [
                'name'     => 'Housekeeping Staff',
                'email'    => 'hkeeping@mail.com',
                'password' => Hash::make('123'),
                'role'     => 'housekeeping',
            ],
            [
                'name'     => 'Management User',
                'email'    => 'manage@mail.com',
                'password' => Hash::make('123'),
                'role'     => 'management',
            ],
            [
                'name'     => 'Admin',
                'email'    => 'adhako@mail.com',
                'password' => Hash::make('123'),
                'role'     => 'admin',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
