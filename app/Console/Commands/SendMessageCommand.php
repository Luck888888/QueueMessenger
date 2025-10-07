<?php

namespace App\Console\Commands;

use App\Enums\MessageChannel;
use App\Services\MessageService;
use Illuminate\Console\Command;

class SendMessageCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'message:send
                            {message_id : ID сообщения для отправки}
                            {channel : Канал отправки (email или telegram)}
                            {--user_ids=* : ID пользователей для отправки (необязательно)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Отправить сообщение пользователям через указанный канал';

    public function __construct(
        protected MessageService $message_service
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $message_id = (int) $this->argument('message_id');
        $channel_value = $this->argument('channel');
        $user_ids = $this->option('user_ids');

        if (!in_array($channel_value, MessageChannel::values())) {
            $this->error('Неверный канал. Используйте: email или telegram');
            return Command::FAILURE;
        }
        $channel = MessageChannel::from($channel_value);

        $user_ids = $user_ids ? array_map('intval', $user_ids) : null;

        $this->info('Запуск рассылки сообщения...');

        $result = $this->message_service->dispatchMessage(
            $message_id,
            $user_ids,
            $channel
        );

        if ($result['success']) {
            $this->info($result['message']);
            $this->info("Канал: {$result['channel']}");
            $this->info("Количество получателей: {$result['users_count']}");
            return Command::SUCCESS;
        }

        $this->error($result['message']);
        return Command::FAILURE;
    }
}
