<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $messages = [
            [
                'subject' => 'Welcome Message',
                'body' => 'Welcome to our platform! We are glad to have you here.',
            ],
            [
                'subject' => 'System Update',
                'body' => 'Our system will be updated tonight. Please save your work.',
            ],
            [
                'subject' => null,
                'body' => 'This is a simple notification without subject.',
            ],
            [
                'subject' => 'Special Offer',
                'body' => 'Check out our new special offers available this week!',
            ],
        ];

        foreach ($messages as $message_data) {
            Message::create($message_data);
        }
    }
}
