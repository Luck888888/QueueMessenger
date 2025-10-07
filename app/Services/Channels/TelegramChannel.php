<?php

namespace App\Services\Channels;

use App\Interfaces\MessageChannelInterface;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramChannel implements MessageChannelInterface
{
    protected string $bot_token;
    protected string $api_url;

    public function __construct()
    {
        $this->bot_token = config('services.telegram.bot_token');
        $this->api_url = config('services.telegram.api_url');
    }

    /**
     * @param User $user
     * @param Message $message
     * @return bool
     */
    public function send(User $user, Message $message): bool
    {
        try {
            if (!$this->canSend($user)) {
                Log::warning("User {$user->id} does not have telegram_id");
                return false;
            }

            $text = $message->subject
                ? "*{$message->subject}*\n\n{$message->body}"
                : $message->body;

            $url = "{$this->api_url}{$this->bot_token}/sendMessage";

            $response = Http::post($url, [
                'chat_id' => $user->telegram_id,
                'text' => $text,
                'parse_mode' => 'Markdown',
            ]);

            if ($response->successful()) {
                Log::info("Telegram message sent successfully to user {$user->id} (telegram_id: {$user->telegram_id})");
                return true;
            }
            Log::warning("Telegram API returned non-success status for user {$user->id}: " . $response->body());
            return false;
        } catch (\Exception $exception) {
            Log::error("Failed to send Telegram message to user {$user->id}: " . $exception->getMessage());
            return false;
        }
    }

    /**
     * @param User $user
     * @return bool
     */
    public function canSend(User $user): bool
    {
        return !empty($user->telegram_id);
    }
}
