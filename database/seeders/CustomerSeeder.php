<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

/**
 * Sample customer accounts (the same customers used since TFA1).
 */
class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['full_name' => 'Maria Santos', 'email' => 'maria.santos@email.com', 'phone' => '09171234567'],
            ['full_name' => 'Jose Reyes', 'email' => 'jose.reyes@email.com', 'phone' => '09182345678'],
            ['full_name' => 'Ana Cruz', 'email' => 'ana.cruz@email.com', 'phone' => '09193456789'],
            ['full_name' => 'Carlo Dizon', 'email' => 'carlo.dizon@email.com', 'phone' => '09204567890'],
            ['full_name' => 'Liza Garcia', 'email' => 'liza.garcia@email.com', 'phone' => null],
            ['full_name' => 'Ramon Bautista', 'email' => 'ramon.b@email.com', 'phone' => '09215678901'],
            ['full_name' => 'Kristine Villareal', 'email' => 'kristine.v@email.com', 'phone' => '09226789012'],
            ['full_name' => 'Daniel Ong', 'email' => 'daniel.ong@email.com', 'phone' => '09237890123'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
