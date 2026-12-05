<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Named admin/regular accounts
        $users = [
            ['email' => 'john.doe@example.com', 'name' => 'John Doe', 'admin' => true,  'password' => 'admin1234'],
            ['email' => 'jane.doe@example.com', 'name' => 'Jane Doe', 'admin' => false, 'password' => 'user1234'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }

        // Generate 40 additional regular users
        for ($i = 1; $i <= 40; $i++) {
            User::updateOrCreate(
                ['email' => "itf_user_$i@mailinator.com"],
                [
                    'name'     => "ITF User $i",
                    'password' => "itfuser$i",
                    'active'   => ($i % 6 !== 0), // every 6th user is set inactive
                ]
            );
        }
    }
}
