<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'John Smith',
                'email' => 'john@example.com',
                'telegram_id' => null,
            ],
            [
                'name' => 'Emma Wilson',
                'email' => null,
                'telegram_id' => '123456789',
            ],
            [
                'name' => 'Alex Brown',
                'email' => 'alex@example.com',
                'telegram_id' => '987654321',
            ],
            [
                'name' => 'Sarah Davis',
                'email' => 'sarah@example.com',
                'telegram_id' => null,
            ],
            [
                'name' => 'Mike Johnson',
                'email' => null,
                'telegram_id' => '555666777',
            ],
            [
                'name' => 'Lisa Taylor',
                'email' => 'lisa@example.com',
                'telegram_id' => '111222333',
            ],
            [
                'name' => 'Tom Anderson',
                'email' => 'tom@example.com',
                'telegram_id' => null,
            ],
            [
                'name' => 'Kate Moore',
                'email' => null,
                'telegram_id' => '444555666',
            ],
        ];

        foreach ($users as $user_data) {
            User::create($user_data);
        }
    }
}
