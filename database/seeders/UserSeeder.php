<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Sample staff accounts. Every password is "password123"; the User model's
 * 'hashed' cast stores it with bcrypt.
 */
class UserSeeder extends Seeder
{
    public const DEMO_PASSWORD = 'password123';

    public function run(): void
    {
        $users = [
            ['name' => 'System Administrator', 'email' => 'admin@pos.test'],
            ['name' => 'Bea Lopez', 'email' => 'cashier1@pos.test'],
            ['name' => 'Mark Villanueva', 'email' => 'cashier2@pos.test'],
            ['name' => 'Grace Tan', 'email' => 'manager@pos.test'],
            ['name' => 'Paulo Mendoza', 'email' => 'inventory@pos.test'],
            ['name' => 'Nina Ramos', 'email' => 'support@pos.test'],
        ];

        foreach ($users as $user) {
            User::create($user + [
                'password' => self::DEMO_PASSWORD,
                'email_verified_at' => now(),
            ]);
        }
    }
}
