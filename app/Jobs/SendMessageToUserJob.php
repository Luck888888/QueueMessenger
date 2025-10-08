<?php

namespace App\Jobs;

use App\Services\MessageService;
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
        public string $channel
    ) {}

    /**
     * Execute the job.
     */
    public function handle(MessageService $message_service): void
    {
        $message_service->sendMessageToUser(
            $this->message_id,
            $this->user_id,
            $this->channel
        );
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Failed to send message {$this->message_id} to user {$this->user_id} via {$this->channel}: " . $exception->getMessage());
    }
}
