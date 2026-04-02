<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert(
            [
                [
                    'name' => 'Ali Admin',
                    'email' => 'admin.ali@example.com',
                    'email_verified_at' => now(),
                    'password' => Hash::make('admin1234'),
                    'role' => 'admin',
                    'phone' => '0600000001',
                    'address' => 'Casablanca',
                    'birth_date' => '1990-01-01',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Hicham Admin',
                    'email' => 'admin.hicham@example.com',
                    'email_verified_at' => now(),
                    'password' => Hash::make('admin1234'),
                    'role' => 'admin',
                    'phone' => '0600000002',
                    'address' => 'Casablanca',
                    'birth_date' => '1999-03-10',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]
        );
    }
}
