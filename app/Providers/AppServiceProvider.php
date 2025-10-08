<?php

namespace App\Providers;

use App\Enums\MessageChannel;
use App\Interfaces\MessageChannelInterface;
use App\Interfaces\MessageServiceInterface;
use App\Services\Channels\EmailChannel;
use App\Services\Channels\TelegramChannel;
use App\Services\MessageService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(MessageServiceInterface::class, MessageService::class);

        $this->app->bind(MessageChannelInterface::class, function ($app, $params) {
            $channel = $params['channel'] ?? null;

            if (!$channel instanceof MessageChannel) {
                throw new \InvalidArgumentException('Channel parameter is required and must be a MessageChannel enum');
            }

            return match($channel) {
                MessageChannel::EMAIL => $app->make(EmailChannel::class),
                MessageChannel::TELEGRAM => $app->make(TelegramChannel::class),
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
