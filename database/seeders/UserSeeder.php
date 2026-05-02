<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'System Admin',
                'email' => 'admin@admin.com',
                'password' => Hash::make('12345678'),
                'role' => 'Admin',
                'phone' => '01700000001',
            ],
            [
                'name' => 'Monthly Manager',
                'email' => 'manager@manager.com',
                'password' => Hash::make('12345678'),
                'role' => 'Manager',
                'phone' => '01700000002',
            ],
            [
                'name' => 'General Member 1',
                'email' => 'member1@member.com',
                'password' => Hash::make('12345678'),
                'role' => 'Member',
                'phone' => '01700000003',
            ],
            [
                'name' => 'General Member 2',
                'email' => 'member2@member.com',
                'password' => Hash::make('12345678'),
                'role' => 'Member',
                'phone' => '01700000004',
            ]
        ];

        foreach ($data as $item) {
            User::create($item);
        }
    }
}
