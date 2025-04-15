<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert predefined users
        User::insert([
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'phone' => '0123456789',
                'address' => null,
                'password' => Hash::make('123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'SuperAdmin',
                'email' => 'superadmin@gmail.com',
                'phone' => '0123456789',
                'address' => null,
                'password' => Hash::make('123'),
                'role' => 'superadmin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ben',
                'email' => 'ben@gmail.com',
                'phone' => '0123456789',
                'address' => 'Kota Kinabalu, Sabah', 
                'password' => Hash::make('123'),
                'role' => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ali',
                'email' => 'ali@gmail.com',
                'phone' => '0123456789',
                'address' => 'Kota Kinabalu, Sabah',
                'password' => Hash::make('123'),
                'role' => 'staff',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $adminUsers = [];
        for ($i = 1; $i <= 10; $i++) {
            $adminUsers[] = [
                'name' => 'Admin' . $i,
                'email' => 'admin' . $i . '@gmail.com',
                'phone' => '012345678' . $i,
                'address' => 'Admin Address ' . $i, // Added address
                'password' => Hash::make('123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        User::insert($adminUsers);

        $staffUsers = [];
        for ($i = 1; $i <= 10; $i++) {
            $staffUsers[] = [
                'name' => 'Staff' . $i,
                'email' => 'staff' . $i . '@gmail.com',
                'phone' => '012345678' . $i,
                'address' => 'Staff Address ' . $i,
                'password' => Hash::make('123'),
                'role' => 'staff',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        User::insert($staffUsers);

        $customerUsers = [];
        for ($i = 1; $i <= 50; $i++) {
            $customerUsers[] = [
                'name' => 'Customer' . $i,
                'email' => 'customer' . $i . '@gmail.com',
                'phone' => '011345678' . $i,
                'address' => 'Address ' . $i,
                'password' => Hash::make('123'),
                'role' => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        User::insert($customerUsers);
    }
}