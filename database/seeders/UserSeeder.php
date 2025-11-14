<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('123456'),
                'role' => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'User Demo',
                'email' => 'user@gmail.com',
                'password' => Hash::make('123456'),
                'role' => 'user',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        $faker = \Faker\Factory::create('vi_VN');

        for ($i = 1; $i <= 8; $i++) {
            $users[] = [
                'name' => $faker->name(),
                'email' => "user{$i}@example.com",
                'password' => Hash::make('123456'),
                'role' => $i <= 2 ? 'admin' : 'user',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('users')->insert($users);
    }
}
