<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'admin', 'email' => 'admin@gmail.com', 'password' => bcrypt('123456'), 'role' => 'admin'],
            ['name' => 'staff', 'email' => 'staff@gmail.com', 'password' => bcrypt('123456'), 'role' => 'staff'],
            ['name' => 'user', 'email' => 'user@gmail.com', 'password' => bcrypt('123456'), 'role' => 'user'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}
