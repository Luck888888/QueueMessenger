<?php

namespace App\Services;

use App\Enums\MessageChannel;
use App\Interfaces\MessageChannelInterface;
use App\Interfaces\MessageServiceInterface;
use App\Jobs\DispatchMessagesJob;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class MessageService implements MessageServiceInterface
{

    /**
     * @param int $per_page
     * @return LengthAwarePaginator
     */
    public function getMessages(int $per_page): LengthAwarePaginator
    {
        return Message::latest()->paginate($per_page);
    }

    /**
     * @param int $id
     * @return Message
     */
    public function getMessage(int $id): Message
    {
        $message = Message::find($id);

        if (!$message) {
            throw new ModelNotFoundException('Message not found');
        }
        return $message;
    }

    /**
     *
     * @param array $data
     * @return Message
     */
    public function createMessage(array $data): Message
    {
        return Message::create($data);
    }

    /**
     *
     * @param int $message_id
     * @param array|null $user_ids Если null - отправить всем пользователям
     * @param string $channel
     * @return array
     */
    public function dispatchMessage(int $message_id, ?array $user_ids, string $channel): array
    {
        $channel_enum = MessageChannel::from($channel);

        $message = Message::find($message_id);

        if (!$message) {
            return [
                'success' => false,
                'message' => 'Message not found',
            ];
        }

        $user_ids = $user_ids ?? $this->getUserIdsForChannel($channel_enum);

        if (empty($user_ids)) {
            return [
                'success' => false,
                'message' => 'No users found for the specified channel',
            ];
        }

        DispatchMessagesJob::dispatch($message_id, $user_ids, $channel);

        return [
            'success' => true,
            'message' => 'Message dispatch queued successfully',
            'users_count' => count($user_ids),
            'channel' => $channel_enum->value,
        ];
    }

    /**
     * @param MessageChannel $channel
     * @return array
     */
    protected function getUserIdsForChannel(MessageChannel $channel): array
    {
        return match($channel) {
            MessageChannel::EMAIL => User::whereNotNull('email')->pluck('id')->toArray(),
            MessageChannel::TELEGRAM => User::whereNotNull('telegram_id')->pluck('id')->toArray(),
        };
    }

    /**
     *
     * @param int $message_id
     * @param int $user_id
     * @param string $channel
     * @return void
     */
    public function sendMessageToUser(int $message_id, int $user_id, string $channel): void
    {
        $message = Message::find($message_id);
        $user = User::find($user_id);

        if (!$message || !$user) {
            Log::warning("Message {$message_id} or User {$user_id} not found");
            return;
        }
        $channel_service = $this->getChannelService($channel);

        if (!$channel_service->canSend($user)) {
            Log::warning("User {$user->id} cannot receive messages via {$channel}");
            return;
        }
        $channel_service->send($user, $message);
    }

    /**
     *
     * @param string $channel
     * @return MessageChannelInterface
     */
    protected function getChannelService(string $channel): MessageChannelInterface
    {
        $channel_enum = MessageChannel::from($channel);

        return app(MessageChannelInterface::class, ['channel' => $channel_enum]);
    }
}
