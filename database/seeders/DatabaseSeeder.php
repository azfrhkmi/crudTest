<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'username' => 'testdeveloper',
            'email' => 'azfrhkmi+developer@gmail.com',
            'password' => '123test',
            'role' => 'developer',
            'phone_number' => '1234567890',
            'address' => 'Developer HQ'
        ]);

        User::create([
            'username' => 'testsuperadmin',
            'email' => 'azfrhkmi+superadmin@gmail.com',
            'password' => '123test',
            'role' => 'superadmin',
            'phone_number' => '1234567891',
            'address' => 'Superadmin HQ'
        ]);

        User::create([
            'username' => 'testadmin',
            'email' => 'azfrhkmi+admin@gmail.com',
            'password' => '123test',
            'role' => 'admin',
            'phone_number' => '1234567892',
            'address' => 'Admin HQ'
        ]);

        $client = User::create([
            'username' => 'testclient',
            'email' => 'azfrhkmi+client@gmail.com',
            'password' => '123test',
            'role' => 'client',
            'phone_number' => '1234567893',
            'address' => 'Client Location'
        ]);

        User::create([
            'username' => 'testcustomer',
            'email' => 'azfrhkmi+customer@gmail.com',
            'password' => '123test',
            'role' => 'customer',
            'phone_number' => '0987654321',
            'address' => 'Customer Street'
        ]);

        $client->products()->createMany([
            ['name' => 'Nike Air Force 1', 'sold_quantity' => 150],
            ['name' => 'Nike Air Max 90', 'sold_quantity' => 85],
            ['name' => 'Nike Dunk Low', 'sold_quantity' => 320],
        ]);
    }
}
