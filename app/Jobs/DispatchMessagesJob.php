<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DispatchMessagesJob implements ShouldQueue
{
    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;

    public int $timeout = 300;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $message_id,
        public array $user_ids,
        public string $channel
    ) {}


    /**
     * @return void
     */
    public function handle(): void
    {
        Log::info("Starting dispatch of message {$this->message_id} to " . count($this->user_ids) . " users via {$this->channel}");

        foreach ($this->user_ids as $user_id) {
            SendMessageToUserJob::dispatch(
                $this->message_id,
                $user_id,
                $this->channel
            );
        }

        Log::info("Dispatched " . count($this->user_ids) . " jobs for message {$this->message_id}");
    }
}
