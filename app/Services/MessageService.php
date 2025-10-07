<?php

namespace App\Services;

use App\Enums\MessageChannel;
use App\Jobs\DispatchMessagesJob;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

class MessageService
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
     * @param MessageChannel $channel
     * @return array
     */
    public function dispatchMessage(int $message_id, ?array $user_ids, MessageChannel $channel): array
    {
        $message = Message::find($message_id);

        if (!$message) {
            return [
                'success' => false,
                'message' => 'Message not found',
            ];
        }
        $user_ids = $user_ids ?? $this->getUserIdsForChannel($channel);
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
            'channel' => $channel->value,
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
}
