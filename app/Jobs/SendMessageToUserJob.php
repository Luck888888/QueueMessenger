<?php

namespace App\Jobs;

use App\Interfaces\MessageChannelInterface;
use App\Enums\MessageChannel;
use App\Models\Message;
use App\Models\User;
use App\Services\Channels\EmailChannel;
use App\Services\Channels\TelegramChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendMessageToUserJob implements ShouldQueue
{
    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;

    public int $tries = 3;
    public int $timeout = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $message_id,
        public int $user_id,
        public MessageChannel $channel
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $message = Message::find($this->message_id);
        $user = User::find($this->user_id);

        if (!$message || !$user) {
            Log::warning("Message {$this->message_id} or User {$this->user_id} not found");
            return;
        }

        $channel_service = $this->getChannelService();

        if (!$channel_service->canSend($user)) {
            Log::warning("User {$user->id} cannot receive messages via {$this->channel->value}");
            return;
        }
        $channel_service->send($user, $message);
    }


    /**
     * @return MessageChannelInterface
     */
    protected function getChannelService(): MessageChannelInterface
    {
        return match($this->channel) {
            MessageChannel::EMAIL => new EmailChannel(),
            MessageChannel::TELEGRAM => new TelegramChannel(),
        };
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Failed to send message {$this->message_id} to user {$this->user_id} via {$this->channel->value}: " . $exception->getMessage());
    }
}
